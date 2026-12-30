<?php

namespace App\Data;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Data harian portal.
 *
 * Tanggal Masehi dan Hijriah dihitung langsung saat halaman dibuka
 * menurut zona waktu Asia/Jakarta, sehingga selalu mengikuti hari
 * berjalan — termasuk lewat tengah malam, sebelum pembaruan pagi.
 *
 * Harga emas Antam berasal dari app/Data/harian.json, diperbarui
 * otomatis setiap pagi oleh update harian terjadwal
 * (scripts/update-harian.py). Bila sumber sedang tidak terjangkau,
 * harga terakhir yang terverifikasi dipertahankan beserta tanggal
 * harganya — angka tidak pernah dikarang, dan label tanggal harga
 * selalu menunjukkan hari harga tersebut diterbitkan.
 */
class Harian
{
    private const ZONA_WAKTU = 'Asia/Jakarta';

    private const HARI_ID = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    private const BULAN_ID = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const BULAN_ID_SINGKAT = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    private const BULAN_HIJRIAH = [
        'Muharram', 'Safar', 'Rabiulawal', 'Rabiulakhir', 'Jumadilawal',
        'Jumadilakhir', 'Rajab', 'Syaban', 'Ramadan', 'Syawal',
        'Zulkaidah', 'Zulhijah',
    ];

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

    /** Hari ini menurut zona waktu Asia/Jakarta. */
    public static function hariIni(): DateTimeImmutable
    {
        return new DateTimeImmutable('today', new DateTimeZone(self::ZONA_WAKTU));
    }

    /** Tanggal Masehi hari ini, dihitung langsung saat halaman dibuka. */
    public static function tanggalMasehi(): string
    {
        return self::tanggalTeks(self::hariIni());
    }

    /** Tanggal Hijriah hari ini (hisab tabular), dihitung langsung. */
    public static function tanggalHijriah(): array
    {
        $h = self::keHijriah(self::hariIni());
        return [
            'hari' => $h['hari'],
            'bulan' => $h['bulan'],
            'nama_bulan' => self::BULAN_HIJRIAH[$h['bulan'] - 1],
            'tahun' => $h['tahun'],
            'teks' => $h['hari'] . ' ' . self::BULAN_HIJRIAH[$h['bulan'] - 1] . ' ' . $h['tahun'] . ' H',
        ];
    }

    public static function tanggalHijriahTeks(): string
    {
        return self::tanggalHijriah()['teks'];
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

    /** Tanggal terbit harga emas yang sedang ditampilkan. */
    public static function tanggalHarga(): ?DateTimeImmutable
    {
        $tanggal = self::all()['harga_emas']['tanggal_harga'] ?? null;
        if (!is_string($tanggal) || $tanggal === '') {
            return null;
        }
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal, new DateTimeZone(self::ZONA_WAKTU));
        return $dt === false ? null : $dt;
    }

    public static function tanggalHargaTeks(): ?string
    {
        $dt = self::tanggalHarga();
        return $dt === null
            ? (self::all()['harga_emas']['tanggal_harga_teks'] ?? null)
            : self::tanggalTeks($dt);
    }

    /** Tanggal harga ringkas, misalnya "30 Des 2026", untuk ruang sempit. */
    public static function tanggalHargaSingkat(): ?string
    {
        $dt = self::tanggalHarga();
        return $dt === null ? null
            : $dt->format('j') . ' ' . self::BULAN_ID_SINGKAT[(int) $dt->format('n') - 1] . ' ' . $dt->format('Y');
    }

    /** Benar bila harga emas yang tampil adalah harga terbitan hari ini. */
    public static function hargaEmasHariIni(): bool
    {
        $dt = self::tanggalHarga();
        return $dt !== null && $dt->format('Y-m-d') === self::hariIni()->format('Y-m-d');
    }

    public static function sumberEmas(): array
    {
        $emas = self::all()['harga_emas'] ?? [];
        return [
            'nama' => $emas['sumber'] ?? 'Logam Mulia — PT Aneka Tambang Tbk (Antam)',
            'url' => $emas['sumber_url'] ?? 'https://www.logammulia.com/id/harga-emas-hari-ini',
        ];
    }

    /** Stempel pembaruan harga emas terakhir. */
    public static function diperbaruiTeks(): ?string
    {
        return self::all()['diperbarui_teks'] ?? null;
    }

    private static function tanggalTeks(DateTimeImmutable $dt): string
    {
        return self::HARI_ID[(int) $dt->format('N') - 1] . ', ' . $dt->format('j')
            . ' ' . self::BULAN_ID[(int) $dt->format('n') - 1] . ' ' . $dt->format('Y');
    }

    /** Masehi -> Hijriah tabular (algoritme Kuwaiti, sama dengan kalender portal). */
    private static function keHijriah(DateTimeImmutable $dt): array
    {
        $y = (int) $dt->format('Y');
        $m = (int) $dt->format('n');
        $d = (int) $dt->format('j');
        if ($m < 3) {
            $y--;
            $m += 12;
        }
        $a = intdiv($y, 100);
        $b = 2 - $a + intdiv($a, 4);
        $jd = (int) (365.25 * ($y + 4716)) + (int) (30.6001 * ($m + 1)) + $d + $b - 1524;
        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = intdiv(10985 - $l, 5316) * intdiv(50 * $l, 17719)
            + intdiv($l, 5670) * intdiv(43 * $l, 15238);
        $l = $l - intdiv(30 - $j, 15) * intdiv(17719 * $j, 50)
            - intdiv($j, 16) * intdiv(15238 * $j, 43) + 29;
        $bulan = intdiv(24 * $l, 709);
        $hari = $l - intdiv(709 * $bulan, 24);
        $tahun = 30 * $n + $j - 30;
        return ['hari' => $hari, 'bulan' => $bulan, 'tahun' => $tahun];
    }
}
