<?php
namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ID anggota unik berurutan: 1, 2, 3, ... tanpa batas, ditampilkan
 * sebagai angka polos (mis. "ID Anggota 1").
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
                self::lock();
                $fresh = DB::table('users')->where('id', $user->id)->value('member_no');
                if (!empty($fresh)) {
                    $user->member_no = (int) $fresh;
                    return;
                }
                $next = (int) DB::table('users')->max('member_no') + 1;
                DB::table('users')->where('id', $user->id)->update(['member_no' => $next]);
                $user->member_no = $next;
            });
        } catch (\Throwable $e) {
            error_log('MemberId assign gagal: ' . get_class($e) . ': ' . $e->getMessage());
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
                self::lock();
                $next = (int) DB::table('users')->max('member_no') + 1;
                // Terverifikasi paling awal lebih dulu, lalu sisanya
                // menurut urutan pendaftaran.
                $ids = DB::table('users')
                    ->whereNull('member_no')
                    ->orderByRaw('CASE WHEN email_verified_at IS NULL THEN 1 ELSE 0 END')
                    ->orderByRaw('COALESCE(email_verified_at, created_at) ASC')
                    ->orderBy('id')
                    ->pluck('id');
                foreach ($ids as $id) {
                    DB::table('users')->where('id', $id)->update(['member_no' => $next]);
                    $next++;
                }
            });
        } catch (\Throwable $e) {
            error_log('MemberId backfill gagal: ' . get_class($e) . ': ' . $e->getMessage());
            // Sama seperti assign(): jangan gagalkan layanan akun.
        }
    }

    /**
     * Kunci penomoran agar dua pendaftaran bersamaan tidak berebut
     * nomor yang sama. Advisory lock khusus PostgreSQL (Neon);
     * di basis data lain indeks unik member_no menjadi penjaga akhir.
     */
    private static function lock(): void
    {
        try {
            if (DB::connection()->getDriverName() === 'pgsql') {
                DB::select('SELECT pg_advisory_xact_lock(CAST(? AS bigint)) AS kunci', [778899001]);
            }
        } catch (\Throwable $e) {
            // Abaikan: indeks unik tetap mencegah nomor ganda.
        }
    }
}
