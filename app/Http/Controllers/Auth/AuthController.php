<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DatabaseStatus;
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

        if (!DatabaseStatus::configured()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Login belum aktif: database belum terhubung. Hubungkan database gratis (Neon/Supabase) lewat Environment Variables Vercel, lalu coba lagi.']);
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

        if (!DatabaseStatus::configured()) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors(['email' => 'Pendaftaran belum aktif: database belum terhubung. Hubungkan database gratis (Neon/Supabase) lewat Environment Variables Vercel, lalu coba lagi.']);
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'Anda sudah keluar. Sampai jumpa lagi.');
    }
}
