<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DatabaseSetup;
use App\Support\DatabaseStatus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        if (!DatabaseSetup::ensure()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.']);
        }

        $key = 'login:' . strtolower($credentials['email']) . '|' . $request->ip();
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
        return redirect()->intended(route('dashboard'))
            ->with('status', 'Selamat datang kembali, ' . $request->user()->name . '.');
    }

    public function showRegister()
    {
        return view('auth.register', ['dbReady' => DatabaseStatus::configured()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!DatabaseSetup::ensure()) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => 'Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.']);
        }

        $request->validate(['email' => ['unique:users,email']]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => $data['password'], // di-hash otomatis oleh cast model
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')
            ->with('status', 'Akun berhasil dibuat. Selamat datang, ' . $user->name . '.');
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
