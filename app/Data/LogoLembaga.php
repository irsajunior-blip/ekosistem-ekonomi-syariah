<?php

namespace App\Data;

/**
 * URL logo resmi lembaga, semuanya dari domain resmi lembaga itu sendiri
 * dan terverifikasi hidup pada riset 30 Desember 2026 (file muncul di
 * halaman resmi lembaga dan/atau berhasil di-fetch langsung).
 *
 * Lembaga yang logo/favicon resminya belum ditemukan terverifikasi tidak
 * dicantumkan di sini dan ditampilkan dengan monogram rapi sebagai
 * fallback (lihat partials/logo-lembaga). URL tidak pernah dikarang dan
 * tidak memakai situs pihak ketiga.
 *
 * 'gelap' => true berarti logo varian putih/terang sehingga ditampilkan
 * di atas latar hijau zamrud agar terlihat.
 *
 * Logo dan nama lembaga adalah milik lembaga masing-masing, ditampilkan
 * semata untuk identifikasi pada portal informasi independen ini.
 */
class LogoLembaga
{
    public static function all(): array
    {
        return [
            // Favicon resmi mui.or.id (ter-fetch hidup 30 Des 2026).
            'mui' => ['url' => 'https://mui.or.id/favicon.ico'],
            // Logo header resmi dsnmui.or.id. URL asli di situsnya http;
            // dipakai https agar tidak diblokir mixed-content, dan bila
            // gagal dimuat fallback monogram tampil otomatis.
            'dsn-mui' => ['url' => 'https://dsnmui.or.id/wp-content/uploads/2017/03/logo_2.png'],
            // Logo resmi kneks.go.id (muncul di halaman resmi KNEKS).
            'kneks' => ['url' => 'https://kneks.go.id/assets/image/logo1.png'],
            // Logo footer resmi ojk.go.id (muncul di homepage resmi OJK).
            'ojk' => ['url' => 'https://www.ojk.go.id/Style%20Library/ojk/img/footer-logo.png'],
            // Favicon resmi megasyariah.co.id (ter-fetch hidup).
            'bank-mega-syariah' => ['url' => 'https://www.megasyariah.co.id/favicon.ico'],
            // Favicon resmi pegadaian.co.id (ter-fetch hidup).
            'pegadaian-syariah' => ['url' => 'https://pegadaian.co.id/favicon.ico'],
            // Logo resmi baznas.go.id, varian putih untuk latar gelap.
            'baznas' => ['url' => 'https://baznas.go.id/assets/images/logo_baznas_mobile_white.png', 'gelap' => true],
            // Logo header resmi lazismu.org (ter-fetch hidup).
            'lazismu' => ['url' => 'https://lazismu.org/wp-content/uploads/2025/04/logo-lazismu.png'],
            // Logo resmi bwi.go.id dari halaman resmi "Logo Badan Wakaf Indonesia".
            'bwi' => ['url' => 'https://www.bwi.go.id/wp-content/uploads/2026/04/LOGO-BADAN-WAKAF-INDONESIA.png'],
            // Favicon resmi bpjph.halal.go.id (ter-fetch hidup).
            'bpjph' => ['url' => 'https://bpjph.halal.go.id/favicon.ico'],
            // Favicon resmi alamisharia.co.id (ter-fetch hidup).
            'alami' => ['url' => 'https://alamisharia.co.id/favicon.ico'],
            // Logo resmi ethis.co.id (muncul di footer homepage resmi ETHIS).
            'ethis' => ['url' => 'https://ethis.co.id/_next/image?url=%2Fimages%2Flogo%2Fethis-2-dark.png&w=256&q=75'],
        ];
    }

    /** Slug lembaga yang memakai monogram karena logo resmi belum terverifikasi. */
    public static function monogram(): array
    {
        return [
            'bank-indonesia', 'bsi', 'bank-muamalat', 'bca-syariah',
            'btpn-syariah', 'bank-aladin-syariah', 'bmt-hasanah-ponorogo',
            'dompet-dhuafa', 'lppom-mui', 'idx-islamic', 'ammana',
            'takaful-keluarga', 'bpkh',
        ];
    }
}
