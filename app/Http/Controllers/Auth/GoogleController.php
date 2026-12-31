<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DatabaseSetup;
use App\Support\GoogleAuth;
use App\Support\MemberId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Masuk dengan Google (OAuth 2.0 authorization code, dilindungi
 * state acak di sesi). Akun hanya dibuat/ditautkan bila Google menyatakan
 * email terverifikasi, sehingga jalur ini tidak membuka akun bodong.
 */
class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        if (!GoogleAuth::configured()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Masuk dengan Google sedang disiapkan. Untuk sementara, silakan masuk dengan email dan kata sandi.']);
        }
        $state = Str::random(48);
        $request->session()->put('google_oauth_state', $state);
        $query = http_build_query([
            'client_id' => GoogleAuth::clientId(),
            'redirect_uri' => GoogleAuth::redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function callback(Request $request)
    {
        $gagal = fn (string $pesan) => redirect()->route('login')->withErrors(['email' => $pesan]);

        if (!GoogleAuth::configured()) {
            return $gagal('Masuk dengan Google sedang disiapkan. Untuk sementara, silakan masuk dengan email dan kata sandi.');
        }
        if ($request->filled('error')) {
            // Kode error Google aman dicatat (bukan secret/code).
            Log::warning('Google OAuth callback error: ' . Str::limit((string) $request->query('error'), 64, ''));
            return $gagal('Masuk dengan Google dibatalkan. Anda tetap dapat masuk dengan email dan kata sandi.');
        }
        $stateSesi = (string) $request->session()->pull('google_oauth_state', '');
        $stateBalik = (string) $request->query('state', '');
        if ($stateSesi === '' || !hash_equals($stateSesi, $stateBalik) || !$request->filled('code')) {
            return $gagal('Tautan masuk Google tidak berlaku. Silakan coba lagi dari tombol Masuk dengan Google.');
        }
        $key = 'google:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return $gagal('Terlalu banyak percobaan masuk. Tunggu sebentar lalu coba lagi.');
        }
        RateLimiter::hit($key, 60);

        try {
            $token = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $request->query('code'),
                'client_id' => GoogleAuth::clientId(),
                'client_secret' => GoogleAuth::clientSecret(),
                'redirect_uri' => GoogleAuth::redirectUri(),
                'grant_type' => 'authorization_code',
            ]);
            if (!$token->successful() || !$token->json('access_token')) {
                // Catat kode error Google saja (invalid_client,
                // invalid_grant, redirect_uri_mismatch, ...), tanpa
                // secret, code, atau token.
                $kodeError = Str::limit((string) $token->json('error', ''), 64, '');
                Log::warning('Google OAuth token gagal: HTTP ' . $token->status()
                    . ($kodeError !== '' ? ' error=' . $kodeError : ''));
                if ($kodeError === 'invalid_client') {
                    return $gagal('Konfigurasi Masuk dengan Google belum tepat di sisi pengelola. Silakan masuk dengan email dan kata sandi untuk sementara.');
                }
                return $gagal('Masuk dengan Google belum berhasil. Silakan coba lagi, atau masuk dengan email dan kata sandi.');
            }
            $profil = Http::withToken($token->json('access_token'))->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');
            if (!$profil->successful()) {
                Log::warning('Google OAuth profil gagal: HTTP ' . $profil->status());
                return $gagal('Masuk dengan Google belum berhasil. Silakan coba lagi, atau masuk dengan email dan kata sandi.');
            }
            $data = $profil->json();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth gagal: ' . get_class($e));
            return $gagal('Masuk dengan Google belum berhasil. Silakan coba lagi, atau masuk dengan email dan kata sandi.');
        }

        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $googleId = (string) ($data['sub'] ?? '');
        $emailTerverifikasi = ($data['email_verified'] ?? false) === true
            || ($data['email_verified'] ?? null) === 'true';
        if ($email === '' || $googleId === '' || !$emailTerverifikasi || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $gagal('Email akun Google Anda belum terverifikasi, sehingga akun tidak dapat dibuat atau ditautkan. Verifikasi email di Google terlebih dahulu, atau daftar dengan email aktif Anda.');
        }
        if (!DatabaseSetup::ensure()) {
            return $gagal('Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.');
        }

        $pemilikGoogle = User::where('google_id', $googleId)->first();
        $user = $pemilikGoogle ?: User::where('email', $email)->first();
        if ($pemilikGoogle && strtolower($pemilikGoogle->email) !== $email) {
            return $gagal('Akun Google ini sudah tertaut ke alamat email lain. Masuk dengan email dan kata sandi akun tersebut.');
        }
        if ($user && !empty($user->google_id) && $user->google_id !== $googleId) {
            return $gagal('Alamat email ini sudah tertaut ke akun Google lain. Masuk dengan email dan kata sandi Anda.');
        }

        $baru = false;
        if (!$user) {
            $nama = trim((string) ($data['name'] ?? ''));
            $user = new User();
            $user->forceFill([
                'name' => $nama !== '' ? Str::limit($nama, 100, '') : Str::before($email, '@'),
                'email' => $email,
                // Kata sandi acak tidak diketahui siapa pun; pengguna
                // masuk lewat Google dan dapat mengatur kata sandi dari
                // halaman Pengaturan setelah masuk.
                'password' => Str::random(64),
                'email_verified_at' => now(),
                'google_id' => $googleId,
            ])->save();
            MemberId::assign($user);
            $baru = true;
        } else {
            $ubah = [];
            if (empty($user->google_id)) {
                $ubah['google_id'] = $googleId;
            }
            if (!$user->hasVerifiedEmail()) {
                // Google sudah memverifikasi kepemilikan email ini.
                $ubah['email_verified_at'] = now();
            }
            if ($ubah) {
                $user->forceFill($ubah)->save();
            }
            MemberId::assign($user);
        }

        RateLimiter::clear($key);
        Auth::login($user, true);
        $request->session()->regenerate();
        // Penanda sesi ini masuk lewat Google: dipakai halaman
        // Pengaturan agar pengguna Google dapat mengatur kata sandi
        // pertamanya tanpa kata sandi lama yang tidak ia ketahui.
        $request->session()->put('masuk_via_google', true);

        return redirect()->intended(route('dashboard'))
            ->with('status', $baru
                ? 'Selamat datang, ' . $user->name . '. Akun Anda sudah aktif dengan ' . ($user->memberIdLabel() ?? 'ID Anggota') . '.'
                : 'Selamat datang kembali, ' . $user->name . '.');
    }
}
