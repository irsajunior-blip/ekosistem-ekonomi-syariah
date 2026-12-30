<?php
namespace App\Support;

/**
 * Menentukan apakah database persisten sudah dikonfigurasi lewat environment.
 * Di Vercel tidak ada database bawaan; login/daftar baru berfungsi penuh
 * setelah DATABASE_URL (Neon/Supabase) atau DB_* diisi di env Vercel.
 */
class DatabaseStatus
{
    public static function configured(): bool
    {
        if (env('DATABASE_URL') || env('DB_URL')) {
            return true;
        }
        // DB_HOST eksplisit dari env (bukan default config) menandakan DB eksternal.
        return (bool) env('DB_HOST');
    }
}
