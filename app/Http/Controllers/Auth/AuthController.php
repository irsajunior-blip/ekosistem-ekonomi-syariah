<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DatabaseSetup;
use App\Support\DatabaseStatus;
use App\Support\EmailVerification;
use App\Support\MemberId;
use App\Support\RegistrationGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['dbReady' => DatabaseStatus::configured()]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (!DatabaseSetup::ensure()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.']);
        }

        $key = 'login:' . $credentials['email'] . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak percobaan masuk. Tunggu sebentar lalu coba lagi.']);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // Akun belum terverifikasi belum boleh memakai dashboard personal.
        if (!$request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('status', 'Email Anda belum terverifikasi. Selesaikan verifikasi untuk mengaktifkan dashboard pribadi.');
        }

        return redirect()->intended(route('dashboard'))
            ->with('status', 'Selamat datang kembali, ' . $request->user()->name . '.');
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', [
            'dbReady' => DatabaseStatus::configured(),
            'mailReady' => EmailVerification::configured(),
            'captchaQuestion' => RegistrationGuard::newCaptcha($request),
        ]);
    }

    public function register(Request $request)
    {
        // Honeypot + waktu isi minimum + captcha, sebelum validasi lain.
        if ($guardError = RegistrationGuard::checkForm($request)) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['captcha' => $guardError]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ], [
            'password.min' => 'Kata sandi minimal 10 karakter.',
            'password.mixed' => 'Kata sandi harus memadukan huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi harus memuat angka.',
        ]);
        $email = strtolower(trim($data['email']));

        if (RegistrationGuard::isDisposableEmail($email)) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => 'Alamat email sekali pakai tidak dapat digunakan. Gunakan email aktif yang benar-benar Anda miliki, karena tautan verifikasi dikirim ke alamat tersebut.']);
        }

        if (!DatabaseSetup::ensure()) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => 'Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.']);
        }

        if ($rateError = RegistrationGuard::registerRateLimitError($request, $email)) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => $rateError]);
        }
        RegistrationGuard::recordRegisterAttempt($request, $email);

        $existing = User::where('email', $email)->first();
        if ($existing) {
            $message = $existing->hasVerifiedEmail()
                ? 'Alamat email ini sudah terdaftar. Silakan masuk dengan akun tersebut.'
                : 'Alamat email ini sudah terdaftar tetapi belum terverifikasi. Silakan masuk, lalu kirim ulang tautan verifikasi atau ganti alamat email dari halaman verifikasi.';
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => $message]);
        }

        $user = User::create([
            'name' => trim($data['name']),
            'email' => $email,
            'password' => $data['password'], // di-hash otomatis oleh cast model
            // email_verified_at sengaja kosong: akun belum aktif sampai
            // pemilik email menekan tautan verifikasi.
        ]);

        // ID anggota unik berurutan sejak pendaftaran: 1, 2, 3, ...
        MemberId::assign($user);

        RegistrationGuard::clearCaptcha($request);
        $sent = EmailVerification::send($user);
        if ($sent) {
            RegistrationGuard::recordVerificationSend($user->id);
        }

        // Masuk dalam keadaan terbatas: hanya halaman verifikasi yang
        // dapat diakses, dashboard personal tetap terkunci (middleware
        // "verified" pada route dashboard).
        Auth::login($user);
        $request->session()->regenerate();

        $status = $sent
            ? 'Akun berhasil dibuat. Kami mengirim tautan verifikasi ke ' . $email . '; tekan tautan itu dalam ' . EmailVerification::LINK_MINUTES . ' menit untuk mengaktifkan dashboard pribadi Anda.'
            : 'Akun berhasil dibuat, tetapi verifikasi email sedang disiapkan sehingga tautan belum dapat dikirim. Dashboard pribadi akan aktif setelah email Anda terverifikasi; gunakan email aktif dan kembali ke halaman ini untuk mengirim ulang tautan begitu layanan email aktif.';

        return redirect()->route('verification.notice')->with('status', $status);
    }

    public function verificationNotice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email', [
            'user' => $request->user(),
            'mailReady' => EmailVerification::configured(),
            'captchaQuestion' => RegistrationGuard::newCaptcha($request, 'change_email'),
        ]);
    }

    public function verify(Request $request, $id, $hash)
    {
        $user = $request->user();

        if ((string) $user->getKey() !== (string) $id
            || !hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
            abort(403, 'Tautan verifikasi tidak berlaku untuk akun ini.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
        MemberId::assign($user);

        return redirect()->route('dashboard')
            ->with('status', 'Email berhasil terverifikasi. Selamat datang, ' . $user->name . '; dashboard pribadi Anda sudah aktif.');
    }

    public function resendVerification(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if (!EmailVerification::configured()) {
            return back()->withErrors(['email' => 'Verifikasi email sedang disiapkan sehingga tautan belum dapat dikirim. Akun Anda tersimpan sebagai belum terverifikasi; kembali ke halaman ini untuk mengirim ulang tautan begitu layanan email aktif.']);
        }

        if ($rateError = RegistrationGuard::resendRateLimitError($user->id)) {
            return back()->withErrors(['email' => $rateError]);
        }

        if (!EmailVerification::send($user)) {
            return back()->withErrors(['email' => 'Email verifikasi belum berhasil dikirim. Periksa kembali alamat email Anda, atau coba lagi beberapa saat.']);
        }

        RegistrationGuard::recordVerificationSend($user->id);

        return back()->with('status', 'Tautan verifikasi baru sudah dikirim ke ' . $user->email . '. Tautan berlaku ' . EmailVerification::LINK_MINUTES . ' menit; periksa juga folder spam/promosi.');
    }

    public function changeEmail(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if ($guardError = RegistrationGuard::checkForm($request, 'change_email', false)) {
            return back()->withErrors(['captcha' => $guardError]);
        }

        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        $email = strtolower(trim($data['email']));

        if (!Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi tidak cocok. Alamat email tidak diganti.']);
        }

        if (RegistrationGuard::isDisposableEmail($email)) {
            return back()->withErrors(['email' => 'Alamat email sekali pakai tidak dapat digunakan. Gunakan email aktif yang benar-benar Anda miliki.']);
        }

        if (User::where('email', $email)->whereKeyNot($user->id)->exists()) {
            return back()->withErrors(['email' => 'Alamat email ini sudah dipakai akun lain. Gunakan alamat email aktif milik Anda sendiri.']);
        }

        $user->forceFill(['email' => $email, 'email_verified_at' => null])->save();
        RegistrationGuard::clearCaptcha($request, 'change_email');

        $sent = EmailVerification::send($user);
        if ($sent) {
            RegistrationGuard::recordVerificationSend($user->id);
        }

        $status = $sent
            ? 'Alamat email diganti menjadi ' . $email . ' dan tautan verifikasi sudah dikirim ke alamat baru tersebut.'
            : 'Alamat email diganti menjadi ' . $email . '. Verifikasi email sedang disiapkan sehingga tautan belum dapat dikirim; kirim ulang dari halaman ini begitu layanan email aktif.';

        return redirect()->route('verification.notice')->with('status', $status);
    }

    public function destroy(Request $request)
    {
        $request->validate(['password' => ['required', 'string']]);
        $user = $request->user();
        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi tidak cocok. Akun tidak dihapus.']);
        }
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'Akun Anda beserta data pribadi di dalamnya telah dihapus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'Anda sudah keluar. Sampai jumpa lagi.');
    }
}
