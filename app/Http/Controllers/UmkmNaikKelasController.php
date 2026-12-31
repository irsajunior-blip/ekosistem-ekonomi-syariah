<?php

namespace App\Http\Controllers;

use App\Data\UmkmHalal;

/**
 * UMKM Naik Kelas.
 *
 * Menampilkan UMKM halal Ponorogo dan Madiun yang sudah terverifikasi di
 * direktori (App\Data\UmkmHalal) beserta status sertifikasi persis
 * mengikuti sumbernya, lalu memetakan kebutuhan pendampingan yang umum
 * dihadapi UMKM pada tahap berikutnya. Kebutuhan yang ditulis bersifat
 * umum dan tidak mengklaim kondisi usaha tertentu; pengajuan
 * pendampingan diteruskan melalui halaman Kerja Sama dan dibicarakan
 * per pengajuan, tanpa paket harga.
 */
class UmkmNaikKelasController extends Controller
{
    public function index()
    {
        $semua = UmkmHalal::all();

        $kelompok = [];
        foreach (UmkmHalal::WILAYAH as $wilayah) {
            $entri = array_values(array_filter(
                $semua,
                fn ($e) => $e['wilayah'] === $wilayah
            ));
            if ($entri !== []) {
                $kelompok[] = ['wilayah' => $wilayah, 'entri' => $entri];
            }
        }

        $kebutuhan = [
            [
                'judul' => 'Konsistensi standar halal',
                'isi' => 'Menjaga Sistem Jaminan Produk Halal tetap berjalan setelah sertifikat terbit: bahan baku, proses produksi, dan pencatatan yang rapi agar perpanjangan sertifikat tidak terkendala.',
            ],
            [
                'judul' => 'Label dan kemasan',
                'isi' => 'Label yang memuat nama produk, komposisi, berat bersih, dan nomor sertifikat halal secara benar, dengan kemasan yang menjaga mutu dan daya simpan produk.',
            ],
            [
                'judul' => 'Pencatatan keuangan sederhana',
                'isi' => 'Memisahkan keuangan usaha dan pribadi, mencatat penjualan serta biaya bahan, dan menghitung harga pokok agar margin usaha terlihat jelas.',
            ],
            [
                'judul' => 'Pemasaran dan kanal penjualan',
                'isi' => 'Foto produk yang jujur, katalog yang rapi, dan kanal penjualan daring maupun luring yang sesuai dengan kapasitas produksi usaha.',
            ],
            [
                'judul' => 'Kesiapan pembiayaan syariah',
                'isi' => 'Memahami akad pembiayaan yang ditawarkan bank syariah, BMT, atau koperasi syariah, serta menyiapkan dokumen usaha sebelum mengajukan pembiayaan.',
            ],
            [
                'judul' => 'Perizinan dan legalitas usaha',
                'isi' => 'Melengkapi Nomor Induk Berusaha dan perizinan lain yang relevan dengan produk, agar usaha siap masuk pasar yang lebih luas.',
            ],
        ];

        return view('umkm-naik-kelas.index', [
            'kelompok' => $kelompok,
            'kebutuhan' => $kebutuhan,
            'total' => count($semua),
        ]);
    }
}
