<?php

namespace App\Http\Controllers;

use App\Data\Lembaga;

/**
 * Direktori Peluang Syariah.
 *
 * Halaman ini menunjuk kanal resmi lembaga yang sudah terverifikasi di
 * direktori lembaga (kategori regulator, perbankan, ziswaf, dan pasar
 * modal), tempat pengumuman lowongan kerja, magang, beasiswa, dan
 * pelatihan diterbitkan oleh lembaganya sendiri. Situs ini tidak memuat
 * daftar lowongan tertentu karena pengumuman semacam itu berubah cepat
 * dan hanya sah menurut pengumuman resmi lembaga yang bersangkutan.
 */
class PeluangController extends Controller
{
    public function index()
    {
        $panduan = [
            'regulator' => [
                'judul' => 'Regulator & Fatwa',
                'cari' => 'Rekrutmen pegawai, program magang, beasiswa, dan pelatihan atau sertifikasi yang diumumkan melalui situs resmi masing-masing lembaga.',
            ],
            'perbankan' => [
                'judul' => 'Perbankan Syariah',
                'cari' => 'Lowongan kerja dan program pengembangan pegawai atau magang yang diumumkan melalui kanal resmi bank yang bersangkutan.',
            ],
            'ziswaf' => [
                'judul' => 'Zakat, Wakaf & Dana Sosial',
                'cari' => 'Lowongan amil dan staf program, kesempatan magang atau kerelawanan, serta beasiswa atau pelatihan yang diumumkan lembaga pengelola zakat dan wakaf.',
            ],
            'pasar-modal' => [
                'judul' => 'Pasar Modal Syariah',
                'cari' => 'Lowongan kerja, magang, dan pelatihan atau edukasi investor syariah yang diumumkan melalui kanal resmi bursa dan perusahaan sekuritas.',
            ],
        ];

        $kelompok = [];
        foreach ($panduan as $kategori => $info) {
            $kelompok[] = [
                'kategori' => $kategori,
                'judul' => $info['judul'],
                'cari' => $info['cari'],
                'lembaga' => Lembaga::byKategori([$kategori]),
            ];
        }

        return view('peluang.index', [
            'kelompok' => $kelompok,
            'kategoriList' => Lembaga::KATEGORI,
            'tanggalAkses' => Lembaga::TANGGAL_AKSES,
        ]);
    }
}
