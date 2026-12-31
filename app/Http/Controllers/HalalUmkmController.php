<?php

namespace App\Http\Controllers;

use App\Data\UmkmHalal;
use Illuminate\Http\Request;

/**
 * Panduan Sertifikasi Halal UMKM dan Direktori UMKM Halal
 * Ponorogo dan Madiun.
 *
 * Panduan disusun dari publikasi resmi BPJPH yang dicek
 * 31 Desember 2026: Keputusan Kepala BPJPH Nomor 146 Tahun 2025
 * (kriteria self declare), Nomor 243 Tahun 2025 (standar
 * pelayanan), Nomor 1 Tahun 2026 (juknis SEHATI 2026), Peraturan
 * BPJPH Nomor 5 Tahun 2025, PMK Nomor 57/PMK.05/2021 (tarif
 * layanan BLU BPJPH), dan PP Nomor 40 Tahun 2026 (penahapan
 * kewajiban sertifikasi halal). Tarif, kuota, dan jadwal dapat
 * berubah; keputusan akhir mengikuti SIHALAL dan pengumuman BPJPH.
 */
class HalalUmkmController extends Controller
{
    public function panduan()
    {
        return view('halal-umkm.panduan');
    }

    public function direktori(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $wilayah = (string) $request->query('wilayah', '');
        $entri = UmkmHalal::all();
        if ($wilayah !== '') {
            $entri = array_values(array_filter($entri, fn ($e) => $e['wilayah'] === $wilayah));
        }
        if ($cari !== '') {
            $kata = mb_strtolower($cari);
            $entri = array_values(array_filter($entri, function ($e) use ($kata) {
                $teks = mb_strtolower($e['nama'] . ' ' . $e['produk'] . ' ' . $e['wilayah'] . ' ' . ($e['kecamatan'] ?? ''));
                return str_contains($teks, $kata);
            }));
        }
        return view('halal-umkm.direktori', [
            'entri' => $entri,
            'total' => count(UmkmHalal::all()),
            'cari' => $cari,
            'wilayah' => $wilayah,
            'wilayahList' => UmkmHalal::WILAYAH,
        ]);
    }
}
