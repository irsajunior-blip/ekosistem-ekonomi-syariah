<?php
namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // DATA CONTOH (dummy) untuk tampilan awal, bukan data lembaga nyata.
        $pilar = [
            ['judul' => 'Keuangan Syariah', 'ikon' => '🏦', 'deskripsi' => 'Bank syariah, BMT, dan koperasi syariah dengan akad bebas riba.', 'route' => 'keuangan.index', 'statistik' => '128 produk contoh'],
            ['judul' => 'ZISWAF', 'ikon' => '🤲', 'deskripsi' => 'Zakat, infaq, sedekah, dan wakaf untuk pemerataan kesejahteraan.', 'route' => 'ziswaf.index', 'statistik' => '24 program contoh'],
            ['judul' => 'Pasar Halal & UMKM', 'ikon' => '🛍️', 'deskripsi' => 'Produk halal dan UMKM syariah yang tumbuh bersama ekosistem.', 'route' => 'pasar.index', 'statistik' => '350 UMKM contoh'],
            ['judul' => 'Edukasi & Literasi', 'ikon' => '📚', 'deskripsi' => 'Materi dasar, akad-akad syariah, dan glosarium untuk semua kalangan.', 'route' => 'edukasi.index', 'statistik' => '40+ materi'],
            ['judul' => 'Kalkulator Zakat', 'ikon' => '🧮', 'deskripsi' => 'Hitung zakat mal, penghasilan, dan perdagangan sesuai nisab.', 'route' => 'zakat.index', 'statistik' => 'Nisab 85 gram emas'],
        ];

        $statistik = [
            ['label' => 'Mitra lembaga (contoh)', 'nilai' => '56'],
            ['label' => 'UMKM binaan (contoh)', 'nilai' => '350'],
            ['label' => 'Penerima manfaat (contoh)', 'nilai' => '12.480'],
            ['label' => 'Dana ZISWAF tersalur (contoh)', 'nilai' => 'Rp 4,2 M'],
        ];

        return view('home', compact('pilar', 'statistik'));
    }
}
