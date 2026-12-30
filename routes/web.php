<?php
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthController;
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
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kalkulator-zakat', [ZakatController::class, 'index'])->name('zakat.index');
Route::post('/kalkulator-zakat', [ZakatController::class, 'hitung'])->name('zakat.hitung');

Route::get('/ziswaf', [ZiswafController::class, 'index'])->name('ziswaf.index');

Route::get('/keuangan-syariah', [KeuanganController::class, 'index'])->name('keuangan.index');
Route::post('/keuangan-syariah/simulasi-murabahah', [KeuanganController::class, 'simulasiMurabahah'])->name('keuangan.murabahah');

Route::get('/pasar-halal-umkm', [PasarController::class, 'index'])->name('pasar.index');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/{slug}', [EdukasiController::class, 'show'])->name('edukasi.show');

Route::get('/lembaga', [LembagaController::class, 'index'])->name('lembaga.index');
Route::get('/lembaga/{slug}', [LembagaController::class, 'show'])->name('lembaga.show');

// Autentikasi & dashboard pengguna
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// Verifikasi email: akun belum terverifikasi hanya dapat membuka halaman
// ini, mengganti email, mengirim ulang tautan, keluar, atau menghapus akun.
Route::middleware('auth')->group(function () {
    Route::get('/verifikasi-email', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/verifikasi-email/{id}/{hash}', [AuthController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/verifikasi-email/kirim-ulang', [AuthController::class, 'resendVerification'])
        ->name('verification.resend');
    Route::post('/verifikasi-email/ganti-email', [AuthController::class, 'changeEmail'])
        ->name('verification.change-email');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/dashboard/hapus-akun', [AuthController::class, 'destroy'])->middleware('auth')->name('account.destroy');

// Akun modern simple: profil, insight, pengaturan. Dapat dibuka akun
// terdaftar; dashboard dan data personal tetap khusus terverifikasi.
Route::middleware('auth')->group(function () {
    Route::get('/akun/profil', [AccountController::class, 'profile'])->name('akun.profil');
    Route::post('/akun/profil', [AccountController::class, 'updateProfile'])->name('akun.profil.update');
    Route::post('/akun/profil/foto-hapus', [AccountController::class, 'removePhoto'])->name('akun.foto.hapus');
    Route::get('/akun/insight', [AccountController::class, 'insight'])->name('akun.insight');
    Route::get('/akun/pengaturan', [AccountController::class, 'settings'])->name('akun.pengaturan');
    Route::post('/akun/pengaturan/password', [AccountController::class, 'updatePassword'])->name('akun.password.update');
    Route::post('/akun/pengaturan/email', [AccountController::class, 'updateEmail'])->name('akun.email.update');
});

// Fitur pembeda ekosistem
Route::get('/skor-kesiapan', [SkorController::class, 'index'])->name('skor.index');
Route::post('/skor-kesiapan', [SkorController::class, 'hitung'])->name('skor.hitung');
Route::get('/radar-syariah', [RadarController::class, 'index'])->name('radar.index');
Route::get('/jejak-ponorogo-madiun', [JejakController::class, 'index'])->name('jejak.index');
Route::get('/jejak-ponorogo-madiun/{slug}', [JejakController::class, 'show'])->name('jejak.show');
Route::get('/simulasi-akad', [SimulasiController::class, 'index'])->name('simulasi.index');
Route::post('/simulasi-akad', [SimulasiController::class, 'hitung'])->name('simulasi.hitung');
Route::get('/tanya-syariah', [TanyaController::class, 'index'])->name('tanya.index');

// Fitur bernilai tambah: faraid, kalender syariah, halal UMKM
Route::get('/kalkulator-faraid', [FaraidController::class, 'index'])->name('faraid.index');
Route::post('/kalkulator-faraid', [FaraidController::class, 'hitung'])->name('faraid.hitung');
Route::get('/kalender-syariah', [KalenderController::class, 'index'])->name('kalender.index');
Route::post('/kalender-syariah/haul', [KalenderController::class, 'haul'])->name('kalender.haul');
Route::get('/panduan-sertifikasi-halal', [HalalUmkmController::class, 'panduan'])->name('halal.panduan');
Route::get('/umkm-halal-ponorogo-madiun', [HalalUmkmController::class, 'direktori'])->name('umkm-halal.index');

// Diagnostik sementara basis data (dihapus setelah penyebab timeout ketemu).
Route::get('/diag-db-778899', function () {
    $hasil = [];
    $langkah = function ($nama, $fn) use (&$hasil) {
        $t = microtime(true);
        try {
            $hasil[$nama] = ['ok' => true, 'detik' => round(microtime(true) - $t, 2), 'nilai' => $fn()];
            $hasil[$nama]['detik'] = round(microtime(true) - $t, 2);
        } catch (\Throwable $e) {
            $hasil[$nama] = ['ok' => false, 'detik' => round(microtime(true) - $t, 2), 'error' => get_class($e) . ': ' . $e->getMessage()];
        }
    };
    $langkah('ping', fn () => \Illuminate\Support\Facades\DB::selectOne('SELECT 1 AS satu')->satu);
    $langkah('users', fn () => \Illuminate\Support\Facades\DB::table('users')->count());
    $langkah('kolom', fn () => \Illuminate\Support\Facades\Schema::hasColumn('users', 'member_no'));
    $langkah('aktivitas', fn () => \Illuminate\Support\Facades\DB::select(
        "SELECT state, wait_event_type, count(*) AS jumlah, max(now() - xact_start)::text AS xact_terlama "
        . "FROM pg_stat_activity WHERE datname = current_database() GROUP BY state, wait_event_type"
    ));
    $langkah('detail', fn () => \Illuminate\Support\Facades\DB::selectOne(
        "SELECT (SELECT count(*) FROM information_schema.tables WHERE table_schema='public' AND table_name IN ('users','password_reset_tokens','sessions','zakat_calculations','readiness_scores','haul_reminders','auth_attempts','email_verification_sends','password_changes')) AS tabel, "
        . "(SELECT count(*) FROM information_schema.columns WHERE table_schema='public' AND table_name='users' AND column_name IN ('member_no','bio','city','avatar_data')) AS kolom, "
        . "(SELECT count(*) FROM users WHERE member_no IS NULL) AS tanpa_nomor, "
        . "(SELECT string_agg(COALESCE(member_no::text,'null'), ',' ORDER BY id) FROM users) AS nomor"
    ));
    $langkah('kunci_langsung', fn () => \Illuminate\Support\Facades\DB::selectOne('SELECT pg_try_advisory_xact_lock(CAST(? AS bigint)) AS kunci', [778899001]));
    $langkah('kunci_pasangan', fn () => \Illuminate\Support\Facades\DB::selectOne('SELECT pg_try_advisory_xact_lock(778899, 1) AS kunci'));
    $langkah('transaksi_tanpa_kunci', fn () => \Illuminate\Support\Facades\DB::transaction(
        fn () => \Illuminate\Support\Facades\DB::table('users')->count()
    ));
    $langkah('transaksi_kunci_saja', fn () => \Illuminate\Support\Facades\DB::transaction(
        fn () => \Illuminate\Support\Facades\DB::selectOne('SELECT pg_try_advisory_xact_lock(CAST(? AS bigint)) AS kunci', [778899001])
    ));
    $langkah('transaksi', function () {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            \Illuminate\Support\Facades\DB::select('SELECT pg_advisory_xact_lock(CAST(? AS bigint)) AS kunci', [778899001]);
            return \Illuminate\Support\Facades\DB::table('users')->whereNull('member_no')->count();
        });
    });
    $langkah('backfill', function () { \App\Support\MemberId::backfill(); return 'selesai'; });
    $langkah('nomor_setelah', fn () => \Illuminate\Support\Facades\DB::selectOne(
        "SELECT string_agg(COALESCE(member_no::text,'null'), ',' ORDER BY id) AS nomor FROM users"
    ));
    $langkah('ensure', fn () => \App\Support\DatabaseSetup::ensure());
    return response()->json($hasil);
});
