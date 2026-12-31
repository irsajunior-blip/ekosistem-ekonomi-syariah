<?php
namespace App\Http\Controllers;

use App\Support\DatabaseSetup;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dbReady = DatabaseSetup::ensure();
        $riwayat = collect();
        $skor = null;
        $haul = null;
        if ($dbReady) {
            try {
                $user = $request->user();
                $riwayat = $user->zakatCalculations()->latest()->take(10)->get();
                $skorDb = $user->readinessScores()->latest()->take(2)->get();
                if ($skorDb->isNotEmpty()) {
                    $terakhir = $skorDb->first();
                    $skor = [
                        'skor' => (int) $terakhir->skor,
                        'kategori' => $terakhir->kategori,
                        'dihitung_pada' => $terakhir->created_at?->translatedFormat('j F Y, H:i') . ' WIB',
                        'selisih' => $skorDb->count() > 1 ? (int) $terakhir->skor - (int) $skorDb->get(1)->skor : null,
                    ];
                }
                $haulDb = $user->haulReminder()->first();
                if ($haulDb) {
                    $jatuhTempo = new DateTimeImmutable($haulDb->jatuh_tempo->format('Y-m-d'));
                    $haul = [
                        'tanggal_mulai' => $haulDb->tanggal_mulai->format('Y-m-d'),
                        'mulai_teks' => $haulDb->tanggal_mulai->translatedFormat('j F Y'),
                        'mulai_hijriah' => $haulDb->mulai_hijriah,
                        'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
                        'jatuh_tempo_teks' => $haulDb->jatuh_tempo->translatedFormat('j F Y'),
                        'jatuh_tempo_hijriah' => $haulDb->jatuh_tempo_hijriah,
                        'sisa_hari' => (int) (new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')))->diff($jatuhTempo)->format('%r%a'),
                        'harta' => (float) $haulDb->harta,
                        'zakat' => (float) $haulDb->zakat,
                        'nisab' => $haulDb->nisab !== null ? (float) $haulDb->nisab : null,
                        'wajib' => (bool) $haulDb->wajib,
                        'disimpan_pada' => $haulDb->updated_at?->translatedFormat('j F Y, H:i') . ' WIB',
                    ];
                }
            } catch (\Throwable $e) {
                $riwayat = collect();
            }
        }

        // Ringkasan akun simple (dulu halaman terpisah, kini di Dashboard).
        $user = $request->user();
        $ringkasan = [
            'kelengkapan' => method_exists($user, 'profileCompleteness') ? $user->profileCompleteness() : null,
            'anggota_sejak' => $user->created_at?->translatedFormat('j F Y'),
            'zakat_jumlah' => 0,
            'zakat_total' => 0.0,
            'password_sisa' => 3,
        ];
        if ($dbReady) {
            try {
                $ringkasan['zakat_jumlah'] = $user->zakatCalculations()->count();
                $ringkasan['zakat_total'] = (float) $user->zakatCalculations()->sum('zakat');
                $terpakai = $user->passwordChanges()->where('created_at', '>', now()->subDays(30))->count();
                $ringkasan['password_sisa'] = max(0, 3 - $terpakai);
            } catch (\Throwable $e) {
                // Ringkasan tetap tampil dengan data yang tersedia.
            }
        }

        $pengajuanKerjaSama = null;
        $ringkasanAnggota = null;
        if ($dbReady && (int) ($request->user()->member_no ?? 0) === 1) {
            try {
                if (Schema::hasTable('kerjasama_pengajuan')) {
                    $pengajuanKerjaSama = DB::table('kerjasama_pengajuan')->latest()->take(10)->get();
                }
            } catch (\Throwable $e) {
                $pengajuanKerjaSama = collect();
            }
            $ringkasanAnggota = self::statistikAnggota();
        }

        return view('dashboard.index', [
            'pengajuanKerjaSama' => $pengajuanKerjaSama,
            'ringkasanAnggota' => $ringkasanAnggota,
            'ringkasan' => $ringkasan,
            'user' => $request->user(),
            'riwayat' => $riwayat,
            'dbReady' => $dbReady,
            'skor' => $skor ?? self::skorDariSesi($request),
            'haul' => $haul ?? self::haulDariSesi($request),
        ]);
    }

    /**
     * Panel anggota khusus pemilik (ID Unique : 1): jumlah anggota yang
     * sudah daftar beserta daftarnya urut ID. Anggota lain ditolak,
     * tamu diarahkan masuk oleh middleware auth pada route-nya.
     */
    public function anggota(Request $request)
    {
        abort_unless((int) ($request->user()->member_no ?? 0) === 1, 403);

        $dbReady = DatabaseSetup::ensure();
        $statistik = null;
        $daftar = collect();
        if ($dbReady) {
            $statistik = self::statistikAnggota();
            try {
                $kolom = ['member_no', 'name', 'email', 'email_verified_at', 'created_at'];
                $adaGoogle = Schema::hasColumn('users', 'google_id');
                if ($adaGoogle) {
                    $kolom[] = 'google_id';
                }
                $daftar = DB::table('users')
                    ->select($kolom)
                    ->orderByRaw('member_no IS NULL, member_no ASC, created_at ASC')
                    ->get()
                    ->map(function ($a) use ($adaGoogle) {
                        return [
                            'member_no' => $a->member_no !== null ? (int) $a->member_no : null,
                            'name' => (string) $a->name,
                            'email' => (string) $a->email,
                            'terverifikasi' => ! empty($a->email_verified_at),
                            'daftar_pada' => $a->created_at
                                ? \Illuminate\Support\Carbon::parse((string) $a->created_at)
                                    ->setTimezone('Asia/Jakarta')
                                    ->translatedFormat('j F Y, H:i') . ' WIB'
                                : null,
                            'metode' => $adaGoogle && ! empty($a->google_id) ? 'Google' : 'Email',
                        ];
                    });
            } catch (\Throwable $e) {
                $daftar = collect();
            }
        }

        return view('dashboard.anggota', [
            'user' => $request->user(),
            'dbReady' => $dbReady,
            'statistik' => $statistik,
            'daftarAnggota' => $daftar,
        ]);
    }

    /**
     * Hitungan anggota untuk panel pemilik. Null bila database belum siap.
     * @return array{total:int,terverifikasi:int,belum_terverifikasi:int,google:int}|null
     */
    private static function statistikAnggota(): ?array
    {
        try {
            $total = (int) DB::table('users')->count();
            $terverifikasi = (int) DB::table('users')->whereNotNull('email_verified_at')->count();
            $google = Schema::hasColumn('users', 'google_id')
                ? (int) DB::table('users')->whereNotNull('google_id')->where('google_id', '!=', '')->count()
                : 0;
            return [
                'total' => $total,
                'terverifikasi' => $terverifikasi,
                'belum_terverifikasi' => max(0, $total - $terverifikasi),
                'google' => $google,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Skor kesiapan terakhir dari sesi (diisi SkorController):
     * ['skor' => int, 'kategori' => string, 'dihitung_pada' => string],
     * ditambah selisih terhadap perhitungan sebelumnya dari riwayat sesi
     * 'skor_kesiapan_riwayat' bila tersedia. Null bila belum pernah dihitung.
     */
    private static function skorDariSesi(Request $request): ?array
    {
        $skor = $request->session()->get('skor_kesiapan');
        if (! is_array($skor) || ! isset($skor['skor']) || ! is_numeric($skor['skor'])) {
            return null;
        }

        $nilai = max(0, min(100, (int) round((float) $skor['skor'])));

        $selisih = null;
        $riwayatSkor = $request->session()->get('skor_kesiapan_riwayat', []);
        if (is_array($riwayatSkor) && count($riwayatSkor) >= 2) {
            $entri = array_values($riwayatSkor);
            $terakhir = end($entri);
            $sebelumnya = $entri[count($entri) - 2] ?? null;
            if (is_array($terakhir) && is_array($sebelumnya)
                && isset($terakhir['skor'], $sebelumnya['skor'])
                && is_numeric($terakhir['skor']) && is_numeric($sebelumnya['skor'])) {
                $selisih = (int) $terakhir['skor'] - (int) $sebelumnya['skor'];
            }
        }

        return [
            'skor' => $nilai,
            'kategori' => isset($skor['kategori']) && is_string($skor['kategori']) && $skor['kategori'] !== ''
                ? $skor['kategori'] : null,
            'dihitung_pada' => isset($skor['dihitung_pada']) && is_string($skor['dihitung_pada']) && $skor['dihitung_pada'] !== ''
                ? $skor['dihitung_pada'] : null,
            'selisih' => $selisih,
        ];
    }

    /**
     * Pengingat haul dari sesi (diisi KalenderController::haul):
     * tanggal mulai, jatuh tempo, sisa hari, nilai harta, zakat, nisab.
     * Sisa hari dihitung ulang dari tanggal jatuh tempo agar selalu akurat.
     * Null bila pengguna belum mengatur pengingat haul.
     */
    private static function haulDariSesi(Request $request): ?array
    {
        $haul = $request->session()->get('pengingat_haul');
        if (! is_array($haul) || empty($haul['jatuh_tempo'])) {
            return null;
        }

        try {
            $jatuhTempo = new DateTimeImmutable((string) $haul['jatuh_tempo']);
        } catch (\Throwable $e) {
            return null;
        }

        $hariIni = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
        $sisaHari = (int) $hariIni->diff($jatuhTempo)->format('%r%a');

        $angka = static function ($nilai) {
            return isset($nilai) && is_numeric($nilai) ? (float) $nilai : null;
        };
        $teks = static function ($nilai) {
            return isset($nilai) && is_string($nilai) && $nilai !== '' ? $nilai : null;
        };

        return [
            'tanggal_mulai' => $teks($haul['tanggal_mulai'] ?? null),
            'mulai_teks' => $teks($haul['mulai_teks'] ?? null),
            'mulai_hijriah' => $teks($haul['mulai_hijriah'] ?? null),
            'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
            'jatuh_tempo_teks' => $teks($haul['jatuh_tempo_teks'] ?? null),
            'jatuh_tempo_hijriah' => $teks($haul['jatuh_tempo_hijriah'] ?? null),
            'sisa_hari' => $sisaHari,
            'harta' => $angka($haul['harta'] ?? null),
            'zakat' => $angka($haul['zakat'] ?? null),
            'nisab' => $angka($haul['nisab'] ?? null),
            'wajib' => isset($haul['wajib']) ? (bool) $haul['wajib'] : null,
            'disimpan_pada' => $teks($haul['disimpan_pada'] ?? null),
        ];
    }
}
