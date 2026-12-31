<?php
namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * ID anggota unik berurutan: 1, 2, 3, ... tanpa batas, ditampilkan
 * sebagai angka polos (mis. "ID Unique : 1").
 *
 * Nomor diberikan saat akun didaftarkan dan bersifat permanen: nomor
 * akun yang dihapus tidak dipakai ulang, agar ID tidak pernah berpindah
 * pemilik. Akun lama yang belum bernomor diisi berurutan dengan akun
 * terverifikasi paling awal lebih dulu, sehingga anggota terverifikasi
 * pertama memperoleh nomor 1.
 */
class MemberId
{
    /** Beri nomor berikutnya kepada pengguna yang belum memilikinya. */
    public static function assign(User $user): void
    {
        if (!empty($user->member_no)) {
            return;
        }
        try {
            if (!Schema::hasColumn('users', 'member_no')) {
                return;
            }
            DB::transaction(function () use ($user) {
                if (!self::lock()) {
                    throw new \RuntimeException('Kunci penomoran sedang dipakai.');
                }
                $row = DB::selectOne(
                    'UPDATE users SET member_no = (SELECT COALESCE(MAX(member_no), 0) + 1 FROM users) '
                    . 'WHERE id = ? AND member_no IS NULL RETURNING member_no',
                    [$user->id]
                );
                if ($row) {
                    $user->member_no = (int) $row->member_no;
                } else {
                    $user->member_no = (int) DB::table('users')->where('id', $user->id)->value('member_no');
                }
            });
        } catch (\Throwable $e) {
            Log::warning('MemberId assign gagal: ' . get_class($e) . ': ' . $e->getMessage());
            // Kegagalan penomoran tidak boleh menggagalkan pendaftaran;
            // backfill berikutnya akan mengisinya.
        }
    }

    /** Isi nomor untuk semua akun lama yang belum bernomor. Idempoten. */
    public static function backfill(): void
    {
        try {
            if (!Schema::hasColumn('users', 'member_no')) {
                return;
            }
            if (!DB::table('users')->whereNull('member_no')->exists()) {
                return;
            }
            DB::transaction(function () {
                if (!self::lock()) {
                    return;
                }
                // Satu UPDATE: terverifikasi paling awal lebih dulu,
                // lalu sisanya menurut urutan pendaftaran.
                DB::statement(
                    'UPDATE users u SET member_no = sub.nomor FROM ('
                    . 'SELECT id, (SELECT COALESCE(MAX(member_no), 0) FROM users) '
                    . '+ ROW_NUMBER() OVER (ORDER BY CASE WHEN email_verified_at IS NULL THEN 1 ELSE 0 END, '
                    . 'COALESCE(email_verified_at, created_at) ASC, id ASC) AS nomor '
                    . 'FROM users WHERE member_no IS NULL'
                    . ') sub WHERE u.id = sub.id'
                );
            });
        } catch (\Throwable $e) {
            Log::warning('MemberId backfill gagal: ' . get_class($e) . ': ' . $e->getMessage());
            // Sama seperti assign(): jangan gagalkan layanan akun.
        }
    }

    /**
     * Kunci penomoran agar dua pendaftaran bersamaan tidak berebut
     * nomor yang sama. Memakai pg_try_advisory_xact_lock: versi
     * blocking pg_advisory_xact_lock terbukti gagal (transaksi batal)
     * lewat pooler Neon, versi try berhasil. Dicoba beberapa kali;
     * bila tetap tidak dapat, penomoran dilewati permintaan ini dan
     * diisi permintaan berikutnya. Indeks unik member_no tetap
     * menjadi penjaga akhir dari nomor ganda.
     */
    private static function lock(): bool
    {
        try {
            if (DB::connection()->getDriverName() !== 'pgsql') {
                return true;
            }
            for ($i = 0; $i < 5; $i++) {
                $row = DB::selectOne('SELECT pg_try_advisory_xact_lock(CAST(? AS bigint)) AS kunci', [778899001]);
                if ($row && ($row->kunci === true || $row->kunci === 't' || $row->kunci === 1)) {
                    return true;
                }
                usleep(200000);
            }
            return false;
        } catch (\Throwable $e) {
            Log::warning('MemberId kunci gagal: ' . $e->getMessage());
            return false;
        }
    }
}
