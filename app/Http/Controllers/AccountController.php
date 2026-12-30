<?php
namespace App\Http\Controllers;

use App\Models\PasswordChange;
use App\Models\User;
use App\Support\DatabaseSetup;
use App\Support\EmailVerification;
use App\Support\MemberId;
use App\Support\RegistrationGuard;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Akun modern tapi simple: profil, insight, dan pengaturan.
 *
 * Halaman akun dapat dibuka akun terdaftar agar pemiliknya dapat
 * melengkapi profil dan mengelola keamanan akunnya; dashboard dan
 * penyimpanan data personal tetap khusus email terverifikasi.
 */
class AccountController extends Controller
{
    /** Maksimal ubah kata sandi dalam 30 hari bergulir. */
    public const PASSWORD_MAX = 3;
    public const PASSWORD_WINDOW_DAYS = 30;

    public function profile(Request $request)
    {
        $user = $this->user($request);
        return view('akun.profil', [
            'user' => $user,
            'kelengkapan' => $user->profileCompleteness(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $this->user($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:160'],
            'city' => ['nullable', 'string', 'max:80'],
            // Bila peramban sudah memperkecil foto (avatar_data), berkas
            // aslinya tidak perlu divalidasi ulang.
            'foto' => $request->filled('avatar_data') ? ['nullable'] : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'avatar_data' => ['nullable', 'string', 'max:400000'],
        ], [
            'foto.image' => 'Berkas foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'bio.max' => 'Bio singkat maksimal 160 karakter.',
        ]);

        $user->name = trim($data['name']);
        $user->bio = isset($data['bio']) && trim($data['bio']) !== '' ? trim($data['bio']) : null;
        $user->city = isset($data['city']) && trim($data['city']) !== '' ? trim($data['city']) : null;

        // Foto: hasil perkecilan di peramban (avatar_data) didahulukan,
        // berkas unggahan langsung diproses di server sebagai cadangan.
        $binary = null;
        if (!empty($data['avatar_data'])) {
            $binary = self::decodeDataUri($data['avatar_data']);
            if ($binary === null) {
                return back()->withInput()->withErrors(['foto' => 'Foto tidak dapat dibaca. Pilih gambar JPG, PNG, atau WebP lain.']);
            }
        } elseif ($request->hasFile('foto')) {
            $binary = @file_get_contents($request->file('foto')->getRealPath());
            if ($binary === false || $binary === '') {
                return back()->withInput()->withErrors(['foto' => 'Foto tidak dapat dibaca. Pilih gambar lain.']);
            }
        }
        if ($binary !== null) {
            $processed = self::processAvatar($binary);
            if ($processed === null) {
                return back()->withInput()->withErrors(['foto' => 'Foto terlalu besar atau formatnya tidak didukung. Gunakan gambar JPG, PNG, atau WebP di bawah 2 MB.']);
            }
            $user->avatar_data = $processed;
        }

        $user->save();
        return redirect()->route('akun.profil')
            ->with('status', 'Profil Anda sudah diperbarui.');
    }

    public function removePhoto(Request $request)
    {
        $user = $this->user($request);
        $user->avatar_data = null;
        $user->save();
        return redirect()->route('akun.profil')
            ->with('status', 'Foto profil sudah dihapus.');
    }

    public function insight(Request $request)
    {
        $user = $this->user($request);
        $skorTerakhir = null;
        $skorRiwayat = collect();
        $zakatJumlah = 0;
        $zakatTotal = 0.0;
        $zakatTerakhir = null;
        $haul = null;
        try {
            $skorRiwayat = $user->readinessScores()->latest()->take(5)->get();
            $skorTerakhir = $skorRiwayat->first();
            $zakatJumlah = $user->zakatCalculations()->count();
            $zakatTotal = (float) $user->zakatCalculations()->sum('zakat');
            $zakatTerakhir = $user->zakatCalculations()->latest()->first();
            $haulDb = $user->haulReminder()->first();
            if ($haulDb) {
                $jatuhTempo = new DateTimeImmutable($haulDb->jatuh_tempo->format('Y-m-d'));
                $haul = [
                    'jatuh_tempo_teks' => $haulDb->jatuh_tempo->translatedFormat('j F Y'),
                    'jatuh_tempo_hijriah' => $haulDb->jatuh_tempo_hijriah,
                    'sisa_hari' => (int) (new DateTimeImmutable('today'))->diff($jatuhTempo)->format('%r%a'),
                    'zakat' => (float) $haulDb->zakat,
                    'wajib' => (bool) $haulDb->wajib,
                ];
            }
        } catch (\Throwable $e) {
            // Insight tetap tampil dengan data yang tersedia.
        }

        $selisih = null;
        if ($skorRiwayat->count() > 1) {
            $selisih = (int) $skorRiwayat->first()->skor - (int) $skorRiwayat->get(1)->skor;
        }
        $hariAnggota = $user->created_at
            ? max(1, (int) $user->created_at->copy()->startOfDay()->diffInDays(now()->startOfDay()) + 1)
            : null;

        return view('akun.insight', [
            'user' => $user,
            'kelengkapan' => $user->profileCompleteness(),
            'skorTerakhir' => $skorTerakhir,
            'skorRiwayat' => $skorRiwayat->reverse()->values(),
            'selisih' => $selisih,
            'zakatJumlah' => $zakatJumlah,
            'zakatTotal' => $zakatTotal,
            'zakatTerakhir' => $zakatTerakhir,
            'haul' => $haul,
            'hariAnggota' => $hariAnggota,
            'passwordInfo' => $this->passwordInfo($user),
        ]);
    }

    public function settings(Request $request)
    {
        $user = $this->user($request);
        return view('akun.pengaturan', [
            'user' => $user,
            'passwordInfo' => $this->passwordInfo($user),
            'mailReady' => EmailVerification::configured(),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $user = $this->user($request);
        $info = $this->passwordInfo($user);
        if ($info['sisa'] <= 0) {
            return back()->withErrors(['password' => 'Batas ubah kata sandi tercapai: maksimal '
                . self::PASSWORD_MAX . ' kali dalam ' . self::PASSWORD_WINDOW_DAYS
                . ' hari. Anda dapat mengubahnya lagi mulai ' . $info['boleh_lagi_teks'] . '.']);
        }

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ], [
            'password.min' => 'Kata sandi baru minimal 10 karakter.',
            'password.mixed' => 'Kata sandi baru harus memadukan huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi baru harus memuat angka.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok. Kata sandi tidak diubah.']);
        }
        if (Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.']);
        }

        $user->password = $data['password']; // di-hash otomatis oleh cast model
        $user->save();
        PasswordChange::create(['user_id' => $user->id, 'created_at' => now()]);
        $request->session()->regenerate();

        $sisa = $this->passwordInfo($user)['sisa'];
        return redirect()->route('akun.pengaturan')
            ->with('status', 'Kata sandi berhasil diubah. Sisa kesempatan ubah kata sandi dalam '
                . self::PASSWORD_WINDOW_DAYS . ' hari ini: ' . $sisa . ' kali.');
    }

    public function updateEmail(Request $request)
    {
        $user = $this->user($request);
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        $email = strtolower(trim($data['email']));

        if (!Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi tidak cocok. Alamat email tidak diganti.']);
        }
        if ($email === strtolower((string) $user->email)) {
            return back()->withErrors(['email' => 'Alamat email baru sama dengan alamat saat ini.']);
        }
        if (RegistrationGuard::isDisposableEmail($email)) {
            return back()->withErrors(['email' => 'Alamat email sekali pakai tidak dapat digunakan. Gunakan email aktif yang benar-benar Anda miliki.']);
        }
        if (User::where('email', $email)->whereKeyNot($user->id)->exists()) {
            return back()->withErrors(['email' => 'Alamat email ini sudah dipakai akun lain. Gunakan alamat email aktif milik Anda sendiri.']);
        }

        // Ganti email selalu lewat verifikasi: status terverifikasi
        // dicabut sampai pemilik alamat baru menekan tautan verifikasi.
        $user->forceFill(['email' => $email, 'email_verified_at' => null])->save();
        $sent = EmailVerification::send($user);
        if ($sent) {
            RegistrationGuard::recordVerificationSend($user->id);
        }

        return redirect()->route('verification.notice')->with('status', $sent
            ? 'Alamat email diganti menjadi ' . $email . '. Tautan verifikasi sudah dikirim ke alamat baru tersebut; dashboard aktif kembali setelah terverifikasi.'
            : 'Alamat email diganti menjadi ' . $email . '. Verifikasi email sedang disiapkan sehingga tautan belum dapat dikirim; kirim ulang dari halaman verifikasi begitu layanan email aktif.');
    }

    /**
     * Info batas ubah kata sandi: terpakai, sisa, dan tanggal boleh
     * lagi (perubahan tertua dalam jendela + 30 hari) bila habis.
     */
    private function passwordInfo(User $user): array
    {
        $sejak = now()->subDays(self::PASSWORD_WINDOW_DAYS);
        $changes = collect();
        try {
            $changes = $user->passwordChanges()
                ->where('created_at', '>', $sejak)
                ->orderBy('created_at')
                ->get();
        } catch (\Throwable $e) {
            $changes = collect();
        }
        $terpakai = $changes->count();
        $sisa = max(0, self::PASSWORD_MAX - $terpakai);
        $bolehLagi = null;
        if ($sisa <= 0 && $changes->isNotEmpty()) {
            $bolehLagi = $changes->first()->created_at->copy()->addDays(self::PASSWORD_WINDOW_DAYS);
        }
        $terakhir = null;
        try {
            $terakhir = $user->passwordChanges()->latest('created_at')->first();
        } catch (\Throwable $e) {
            $terakhir = null;
        }
        return [
            'maks' => self::PASSWORD_MAX,
            'jendela_hari' => self::PASSWORD_WINDOW_DAYS,
            'terpakai' => $terpakai,
            'sisa' => $sisa,
            'boleh_lagi_teks' => $bolehLagi?->translatedFormat('j F Y'),
            'terakhir_teks' => $terakhir?->created_at?->translatedFormat('j F Y, H:i') . ($terakhir ? ' WIB' : ''),
            'riwayat' => $changes->reverse()->values(),
        ];
    }

    private function user(Request $request): User
    {
        DatabaseSetup::ensure();
        $user = $request->user();
        MemberId::assign($user);
        return $user;
    }

    private static function decodeDataUri(string $dataUri): ?string
    {
        if (!preg_match('#^data:image/(jpeg|png|webp);base64,([A-Za-z0-9+/=]+)$#', trim($dataUri), $m)) {
            return null;
        }
        $binary = base64_decode($m[2], true);
        return ($binary === false || $binary === '') ? null : $binary;
    }

    /**
     * Kecilkan foto menjadi JPEG persegi 256x256 terkompresi dan
     * kembalikan sebagai data URI untuk disimpan di basis data.
     * Mengembalikan null bila bukan gambar yang didukung/terlalu besar.
     */
    private static function processAvatar(string $binary): ?string
    {
        if (strlen($binary) > 2 * 1024 * 1024) {
            return null;
        }
        $info = @getimagesizefromstring($binary);
        if ($info === false || !in_array($info['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $src = @imagecreatefromstring($binary);
            if ($src !== false) {
                $w = imagesx($src);
                $h = imagesy($src);
                $sisi = min($w, $h);
                $x = (int) (($w - $sisi) / 2);
                $y = (int) (($h - $sisi) / 2);
                $dst = imagecreatetruecolor(256, 256);
                $putih = imagecolorallocate($dst, 255, 255, 255);
                imagefill($dst, 0, 0, $putih);
                imagecopyresampled($dst, $src, 0, 0, $x, $y, 256, 256, $sisi, $sisi);
                ob_start();
                imagejpeg($dst, null, 82);
                $jpeg = ob_get_clean();
                imagedestroy($src);
                imagedestroy($dst);
                if ($jpeg !== false && $jpeg !== '' && strlen($jpeg) <= 300 * 1024) {
                    return 'data:image/jpeg;base64,' . base64_encode($jpeg);
                }
                return null;
            }
        }
        // Tanpa GD: simpan apa adanya hanya bila sudah cukup kecil.
        if (strlen($binary) <= 250 * 1024) {
            return 'data:' . $info['mime'] . ';base64,' . base64_encode($binary);
        }
        return null;
    }
}
