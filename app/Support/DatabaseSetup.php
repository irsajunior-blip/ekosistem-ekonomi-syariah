<?php
namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Menyiapkan tabel basis data secara idempoten dari dalam aplikasi.
 *
 * Lingkungan produksi (Vercel + Neon) tidak menjalankan migrasi CLI,
 * jadi tabel dibuat saat pertama kali dibutuhkan dan hanya bila belum
 * ada. Aman dipanggil berulang: pemeriksaan keberadaan tabel mendahului
 * setiap pembuatan, dan kegagalan tidak menggagalkan halaman publik.
 */
class DatabaseSetup
{
    private static bool $sudah = false;

    public static function ensure(): bool
    {
        if (self::$sudah) {
            return true;
        }
        if (!DatabaseStatus::configured()) {
            return false;
        }
        try {
            // Jalur cepat: satu query memastikan seluruh tabel/kolom
            // sudah ada dan semua akun sudah bernomor, tanpa belasan
            // query skema ke Neon pada setiap permintaan akun.
            $detail = self::detailKelengkapan();
            if ($detail && $detail['tabel'] >= 10 && $detail['kolom'] >= 5) {
                // Skema lengkap; hanya penomoran yang mungkin kurang.
                if ($detail['tanpa_nomor'] > 0) {
                    MemberId::backfill();
                }
                self::$sudah = true;
                return true;
            }
            self::bersihkanTransaksiMenggantung();
            if (!Schema::hasTable('users')) {
                Schema::create('users', function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('email')->unique();
                    $table->timestamp('email_verified_at')->nullable();
                    $table->string('password');
                    $table->rememberToken();
                    $table->timestamps();
                });
            }
            if (!Schema::hasTable('password_reset_tokens')) {
                Schema::create('password_reset_tokens', function (Blueprint $table) {
                    $table->string('email')->primary();
                    $table->string('token');
                    $table->timestamp('created_at')->nullable();
                });
            }
            if (!Schema::hasTable('sessions')) {
                Schema::create('sessions', function (Blueprint $table) {
                    $table->string('id')->primary();
                    $table->foreignId('user_id')->nullable()->index();
                    $table->string('ip_address', 45)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->longText('payload');
                    $table->integer('last_activity')->index();
                });
            }
            if (!Schema::hasTable('zakat_calculations')) {
                Schema::create('zakat_calculations', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->string('jenis');
                    $table->decimal('harga_emas', 18, 2);
                    $table->decimal('dasar', 20, 2);
                    $table->decimal('nisab', 20, 2);
                    $table->boolean('wajib')->default(false);
                    $table->decimal('zakat', 20, 2)->default(0);
                    $table->timestamps();
                });
            }
            if (!Schema::hasTable('readiness_scores')) {
                Schema::create('readiness_scores', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->unsignedSmallInteger('skor');
                    $table->string('kategori');
                    $table->json('jawaban')->nullable();
                    $table->timestamps();
                });
            }
            if (!Schema::hasTable('haul_reminders')) {
                Schema::create('haul_reminders', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                    $table->date('tanggal_mulai');
                    $table->date('jatuh_tempo');
                    $table->string('mulai_hijriah')->nullable();
                    $table->string('jatuh_tempo_hijriah')->nullable();
                    $table->decimal('harta', 20, 2)->default(0);
                    $table->decimal('nisab', 20, 2)->nullable();
                    $table->decimal('zakat', 20, 2)->default(0);
                    $table->boolean('wajib')->default(false);
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('auth_attempts')) {
                Schema::create('auth_attempts', function (Blueprint $table) {
                    $table->id();
                    $table->string('key_hash', 64)->index();
                    $table->timestamp('created_at')->index();
                });
            }
            if (!Schema::hasTable('email_verification_sends')) {
                Schema::create('email_verification_sends', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->timestamp('created_at')->index();
                });
            }
            // Kolom profil & ID anggota unik berurutan (1, 2, 3, ...).
            if (!Schema::hasColumn('users', 'member_no')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->unsignedBigInteger('member_no')->nullable()->unique();
                });
            }
            if (!Schema::hasColumn('users', 'bio')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('bio', 160)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'city')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('city', 80)->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'avatar_data')) {
                Schema::table('users', function (Blueprint $table) {
                    // Foto profil terkompresi (data URI JPEG kecil) disimpan
                    // di basis data karena penyimpanan berkas Vercel tidak
                    // persisten. Ukuran dibatasi ketat saat unggah.
                    $table->longText('avatar_data')->nullable();
                });
            }
            if (!Schema::hasColumn('users', 'google_id')) {
                Schema::table('users', function (Blueprint $table) {
                    // Penanda akun Google tertaut (sub), unik per akun.
                    $table->string('google_id')->nullable()->unique();
                });
            }
            if (!Schema::hasTable('password_changes')) {
                Schema::create('password_changes', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                    $table->timestamp('created_at')->index();
                });
            }
            if (!Schema::hasTable('kerjasama_pengajuan')) {
                Schema::create('kerjasama_pengajuan', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama', 100);
                    $table->string('usaha', 150);
                    $table->string('kontak', 150);
                    $table->string('paket', 50);
                    $table->text('pesan')->nullable();
                    $table->timestamps();
                });
            }
            if (!Schema::hasTable('kerjasama_pengajuan')) {
                Schema::create('kerjasama_pengajuan', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama', 100);
                    $table->string('usaha', 150);
                    $table->string('kontak', 150);
                    $table->string('paket', 50);
                    $table->text('pesan')->nullable();
                    $table->timestamps();
                });
            }
            MemberId::backfill();
            self::cleanup();
            self::$sudah = true;
            return true;
        } catch (\Throwable $e) {
            Log::warning('DatabaseSetup gagal: ' . get_class($e) . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Akhiri transaksi menggantung dari permintaan serverless yang
     * terputus di tengah DDL/penomoran: sesi idle-in-transaction atau
     * menunggu lock lebih dari 2 menit di basis data ini. Tanpa ini,
     * lock tabel users membuat seluruh layanan akun timeout.
     * Aplikasi ini tidak memiliki transaksi sah selama itu.
     */
    private static function bersihkanTransaksiMenggantung(): void
    {
        try {
            if (DB::connection()->getDriverName() !== 'pgsql') {
                return;
            }
            DB::select(
                "SELECT pg_terminate_backend(pid) AS terminated FROM pg_stat_activity "
                . "WHERE datname = current_database() AND pid <> pg_backend_pid() "
                . "AND ((state = 'idle in transaction' AND xact_start < now() - interval '120 seconds') "
                . "OR (state = 'active' AND wait_event_type = 'Lock' AND query_start < now() - interval '120 seconds'))"
            );
        } catch (\Throwable $e) {
            Log::warning('DatabaseSetup bersihkan transaksi gagal: ' . $e->getMessage());
        }
    }

    /**
     * Kelengkapan skema akun dalam satu query.
     * @return array{tabel:int, kolom:int, tanpa_nomor:int}|null
     */
    private static function detailKelengkapan(): ?array
    {
        try {
            $row = DB::selectOne(
                "SELECT "
                . "(SELECT count(*) FROM information_schema.tables WHERE table_schema = 'public' "
                . "AND table_name IN ('users','password_reset_tokens','sessions','zakat_calculations',"
                . "'readiness_scores','haul_reminders','auth_attempts','email_verification_sends','password_changes','kerjasama_pengajuan')) AS tabel, "
                . "(SELECT count(*) FROM information_schema.columns WHERE table_schema = 'public' "
                . "AND table_name = 'users' AND column_name IN ('member_no','bio','city','avatar_data','google_id')) AS kolom, "
                . "(SELECT count(*) FROM users WHERE member_no IS NULL) AS tanpa_nomor"
            );
            if (!$row) {
                return null;
            }
            return [
                'tabel' => (int) $row->tabel,
                'kolom' => (int) $row->kolom,
                'tanpa_nomor' => (int) $row->tanpa_nomor,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Pembersihan idempoten: catatan batas laju lama dibuang, dan akun
     * yang belum terverifikasi lebih dari 14 hari dihapus beserta data
     * pribadinya (cascade). Penghapusan akun hanya berjalan bila layanan
     * email sudah aktif, agar pengguna yang mendaftar sebelum email dapat
     * dikirim tidak kehilangan akun sebelum sempat memverifikasi.
     */
    private static function cleanup(): void
    {
        try {
            DB::table('auth_attempts')
                ->where('created_at', '<', now()->subDays(2))
                ->delete();
            DB::table('email_verification_sends')
                ->where('created_at', '<', now()->subDays(30))
                ->delete();
            if (EmailVerification::configured()) {
                DB::table('users')
                    ->whereNull('email_verified_at')
                    ->where('created_at', '<', now()->subDays(14))
                    ->delete();
            }
        } catch (\Throwable $e) {
            // Pembersihan gagal tidak boleh menggagalkan layanan akun.
        }
    }
}
