<?php

namespace App\Data;

/**
 * Data yang diperbarui setiap hari oleh GitHub Actions
 * (.github/workflows/update-harian.yml menjalankan scripts/update-harian.py,
 * hasilnya di-commit ke app/Data/harian.json dan memicu auto-deploy Vercel).
 *
 * Isi: harga dasar emas Antam 1 gram dari Logam Mulia, tanggal Masehi dan
 * Hijriah hari berjalan, serta stempel pembaruan terakhir. Bila sumber
 * sedang tidak terjangkau, harga terakhir yang terverifikasi dipertahankan
 * beserta tanggalnya — angka tidak pernah dikarang.
 */
class Harian
{
    private static ?array $data = null;

    public static function all(): array
    {
        if (self::$data === null) {
            $path = __DIR__ . '/harian.json';
            $isi = is_file($path) ? file_get_contents($path) : false;
            $terdecode = $isi !== false ? json_decode($isi, true) : null;
            self::$data = is_array($terdecode) ? $terdecode : [];
        }
        return self::$data;
    }

    public static function hargaEmas(): ?int
    {
        $harga = self::all()['harga_emas']['harga_per_gram'] ?? null;
        return is_numeric($harga) ? (int) $harga : null;
    }

    public static function hargaEmasTeks(): ?string
    {
        $harga = self::hargaEmas();
        return $harga === null ? null : 'Rp' . number_format($harga, 0, ',', '.');
    }

    public static function tanggalHargaTeks(): ?string
    {
        return self::all()['harga_emas']['tanggal_harga_teks'] ?? null;
    }

    public static function sumberEmas(): array
    {
        $emas = self::all()['harga_emas'] ?? [];
        return [
            'nama' => $emas['sumber'] ?? 'Logam Mulia — PT Aneka Tambang Tbk (Antam)',
            'url' => $emas['sumber_url'] ?? 'https://www.logammulia.com/id/harga-emas-hari-ini',
        ];
    }

    public static function tanggalMasehi(): ?string
    {
        return self::all()['tanggal_masehi'] ?? null;
    }

    public static function tanggalHijriahTeks(): ?string
    {
        return self::all()['tanggal_hijriah']['teks'] ?? null;
    }

    public static function diperbaruiTeks(): ?string
    {
        return self::all()['diperbarui_teks'] ?? null;
    }
}
