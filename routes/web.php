<?php
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JejakController;
use App\Http\Controllers\RadarController;
use App\Http\Controllers\SimulasiController;
use App\Http\Controllers\SkorController;
use App\Http\Controllers\TanyaController;
use App\Http\Controllers\FaraidController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\HalalUmkmController;
use App\Http\Controllers\LembagaController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PasarController;
use App\Http\Controllers\ZakatController;
use App\Http\Controllers\ZiswafController;
use App\Http\Controllers\KerjasamaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\KepercayaanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\CekHalalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PeluangController;
use App\Http\Controllers\UmkmNaikKelasController;
use App\Http\Controllers\DataTerbukaController;
use App\Http\Controllers\RevolusiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Kanal laporan keamanan resmi (RFC 9116). Laporan diarahkan ke
// halaman kerja sama sampai alamat email keamanan khusus aktif.
Route::get('/.well-known/security.txt', function () {
    $isi = implode("\n", [
        'Contact: https://ekosistem-syariah.my.id/kerja-sama',
        'Expires: 2027-12-31T23:59:59+07:00',
        'Preferred-Languages: id, en',
        'Canonical: https://ekosistem-syariah.my.id/.well-known/security.txt',
        'Policy: https://ekosistem-syariah.my.id/tentang-kami',
        '',
    ]);
    return response($isi, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('security.txt');

// Pengalih bahasa antarmuka: pilihan tersimpan satu tahun di cookie.
Route::get('/bahasa/{locale}', function (string $locale) {
    abort_unless(in_array($locale, \App\Support\Bahasa::DIDUKUNG, true), 404);
    return redirect()->back()->withCookie(cookie('bahasa', $locale, 60 * 24 * 365));
})->name('bahasa');

Route::get('/kalkulator-zakat', [ZakatController::class, 'index'])->name('zakat.index');
Route::post('/kalkulator-zakat', [ZakatController::class, 'hitung'])->middleware('throttle:60,1')->name('zakat.hitung');

Route::get('/ziswaf', [ZiswafController::class, 'index'])->name('ziswaf.index');

Route::get('/keuangan-syariah', [KeuanganController::class, 'index'])->name('keuangan.index');
Route::post('/keuangan-syariah/simulasi-murabahah', [KeuanganController::class, 'simulasiMurabahah'])->middleware('throttle:60,1')->name('keuangan.murabahah');

Route::get('/pasar-halal-umkm', [PasarController::class, 'index'])->name('pasar.index');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/{slug}', [EdukasiController::class, 'show'])->name('edukasi.show');

Route::get('/lembaga', [LembagaController::class, 'index'])->name('lembaga.index');
Route::get('/bandingkan-lembaga', [LembagaController::class, 'bandingkan'])->name('lembaga.bandingkan');
Route::get('/lembaga/{slug}', [LembagaController::class, 'show'])->name('lembaga.show');
Route::get('/logo-lembaga/{slug}', [LembagaController::class, 'logo'])->name('lembaga.logo');

// Autentikasi & dashboard pengguna
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,60');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->middleware('throttle:20,1')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// Membuka /keluar langsung tidak boleh error. Keluar tetap hanya lewat
// tombol Keluar (POST) demi keamanan, jadi alamat ini mengarahkan ke
// Dashboard bagi yang sudah masuk dan ke halaman Masuk bagi tamu.
Route::get('/keluar', function () {
    if (auth()->check()) {
        $tujuan = auth()->user()->hasVerifiedEmail() ? 'dashboard' : 'verification.notice';
        return redirect()->route($tujuan)
            ->with('status', 'Untuk keluar, gunakan tombol Keluar pada menu akun.');
    }
    return redirect()->route('login')
        ->with('status', 'Anda belum masuk. Silakan masuk terlebih dahulu.');
})->name('logout.get');
// Verifikasi email: akun belum terverifikasi hanya dapat membuka halaman
// ini, mengganti email, mengirim ulang tautan, keluar, atau menghapus akun.
Route::middleware('auth')->group(function () {
    Route::get('/verifikasi-email', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/verifikasi-email/{id}/{hash}', [AuthController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/verifikasi-email/kirim-ulang', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,60')->name('verification.resend');
    Route::post('/verifikasi-email/ganti-email', [AuthController::class, 'changeEmail'])
        ->middleware('throttle:5,60')->name('verification.change-email');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
// Panel anggota khusus pemilik (ID Unique : 1); penjagaan di controller.
Route::get('/dashboard/anggota', [DashboardController::class, 'anggota'])->middleware(['auth', 'verified'])->name('dashboard.anggota');
Route::post('/dashboard/hapus-akun', [AuthController::class, 'destroy'])->middleware(['auth', 'throttle:5,60'])->name('account.destroy');

// Akun simple: Dashboard, Profil, Pengaturan, Keluar. Ringkasan akun
// ada di Dashboard. Alamat lama /akun/insight dialihkan ke Dashboard.
Route::middleware('auth')->group(function () {
    Route::get('/akun/profil', [AccountController::class, 'profile'])->name('akun.profil');
    Route::post('/akun/profil', [AccountController::class, 'updateProfile'])->middleware('throttle:20,1')->name('akun.profil.update');
    Route::post('/akun/profil/foto-hapus', [AccountController::class, 'removePhoto'])->middleware('throttle:20,1')->name('akun.foto.hapus');
    Route::redirect('/akun/insight', '/dashboard')->name('akun.insight');
    Route::get('/akun/pengaturan', [AccountController::class, 'settings'])->name('akun.pengaturan');
    Route::post('/akun/pengaturan/password', [AccountController::class, 'updatePassword'])->middleware('throttle:10,60')->name('akun.password.update');
    Route::post('/akun/pengaturan/email', [AccountController::class, 'updateEmail'])->middleware('throttle:5,60')->name('akun.email.update');
});

// Fitur pembeda ekosistem
Route::get('/skor-kesiapan', [SkorController::class, 'index'])->name('skor.index');
Route::post('/skor-kesiapan', [SkorController::class, 'hitung'])->middleware('throttle:60,1')->name('skor.hitung');
Route::get('/radar-syariah', [RadarController::class, 'index'])->name('radar.index');
Route::get('/jejak-ponorogo-madiun', [JejakController::class, 'index'])->name('jejak.index');
Route::get('/jejak-ponorogo-madiun/{slug}', [JejakController::class, 'show'])->name('jejak.show');
Route::get('/simulasi-akad', [SimulasiController::class, 'index'])->name('simulasi.index');
Route::post('/simulasi-akad', [SimulasiController::class, 'hitung'])->middleware('throttle:60,1')->name('simulasi.hitung');
Route::get('/tanya-syariah', [TanyaController::class, 'index'])->name('tanya.index');

// Fitur bernilai tambah: faraid, kalender syariah, halal UMKM
Route::get('/kalkulator-faraid', [FaraidController::class, 'index'])->name('faraid.index');
Route::post('/kalkulator-faraid', [FaraidController::class, 'hitung'])->middleware('throttle:60,1')->name('faraid.hitung');
Route::get('/kalender-syariah', [KalenderController::class, 'index'])->name('kalender.index');
Route::post('/kalender-syariah/haul', [KalenderController::class, 'haul'])->middleware('throttle:60,1')->name('kalender.haul');
Route::get('/panduan-sertifikasi-halal', [HalalUmkmController::class, 'panduan'])->name('halal.panduan');
Route::get('/umkm-halal-ponorogo-madiun', [HalalUmkmController::class, 'direktori'])->name('umkm-halal.index');



// Tentang Kami: penjelasan ekosistem di halaman sendiri
Route::get('/tentang-kami', [TentangController::class, 'index'])->name('tentang.index');

// Kerja sama & sponsor halal
Route::get('/kerja-sama', [KerjasamaController::class, 'index'])->name('kerja-sama.index');
Route::post('/kerja-sama', [KerjasamaController::class, 'store'])->middleware('throttle:5,60')->name('kerja-sama.store');

// Sembilan ide revolusi ekosistem
Route::get('/revolusi', [RevolusiController::class, 'index'])->name('revolusi.index');
Route::get('/kepercayaan', [KepercayaanController::class, 'index'])->name('kepercayaan.index');
Route::get('/peta-ekosistem', [PetaController::class, 'index'])->name('peta.index');
Route::get('/cek-halal', [CekHalalController::class, 'index'])->name('cek-halal.index');
Route::get('/kelas-komunitas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/peluang-syariah', [PeluangController::class, 'index'])->name('peluang.index');
Route::get('/data-terbuka', [DataTerbukaController::class, 'index'])->name('data-terbuka.index');
Route::get('/data-terbuka.json', [DataTerbukaController::class, 'json'])->name('data-terbuka.json');
Route::get('/umkm-naik-kelas', [UmkmNaikKelasController::class, 'index'])->name('umkm-naik-kelas.index');
