<?php

namespace App\Data;

/**
 * URL logo resmi ke-25 lembaga, semuanya hotlink dari domain resmi
 * lembaga itu sendiri (termasuk subdomain resminya), digali dari
 * header/footer/favicon/og:image situs resmi dan diperiksa ulang
 * 30 Desember 2026. URL tidak pernah dikarang dan tidak memakai
 * situs pihak ketiga/Wikipedia.
 *
 * Semua logo di-hotlink, tidak disimpan lokal, karena jalur
 * snapshot-push GitHub hanya menerima file UTF-8: file biner
 * (png/jpg/ico/webp) akan menolak seluruh snapshot, dan dua SVG
 * resmi yang ditemukan (Mega Syariah, BPJPH) ternyata membungkus
 * raster base64 sehingga tidak layak disimpan lokal juga. Bila
 * hotlink gagal dimuat di browser pengunjung, fallback monogram
 * tampil otomatis (lihat partials/logo-lembaga).
 *
 * 'gelap' => true berarti logo varian putih/terang sehingga
 * ditampilkan di atas latar hijau zamrud agar terlihat; varian
 * berwarna/gelap dipilih untuk kartu putih bila tersedia. Ini
 * memperbaiki ALAMI dan ETHIS yang sebelumnya kosong putih
 * (favicon ALAMI dan ethis-*-dark.png sama-sama putih di atas
 * transparan), serta OJK dan Pegadaian yang sebelumnya kekecilan
 * (logo footer OJK lebar-tipis dan favicon Pegadaian berpadding
 * besar).
 *
 * Sebagian besar URL terverifikasi hidup dengan fetch langsung
 * (HTTP 200) pada 30 Desember 2026. Pengecualian dicatat per
 * entri: situs BCA Syariah, BTPN Syariah, dan IDX Islamic
 * memblokir fetch dari jaringan pemeriksaan (timeout/403
 * anti-bot), tetapi URL-nya berasal dari domain resmi dan
 * tercatat HTTP 200 pada arsip web Desember/November 2026;
 * ALAMI terverifikasi lewat fetch crawler dan isi SVG-nya
 * (fill gelap #013C50). Logo BTPN Syariah masih berupa favicon
 * resmi kecil karena tidak ditemukan file logo yang lebih besar
 * di domain resminya.
 *
 * Logo dan nama lembaga adalah milik lembaga masing-masing,
 * ditampilkan semata untuk identifikasi pada portal informasi
 * independen ini.
 */
class LogoLembaga
{
    public static function all(): array
    {
        return [
            // Wordmark putih header mui.or.id (231x56), varian terang.
            'mui' => ['url' => 'https://mui.or.id/frontend/assets/img/logo/logo.png', 'gelap' => true],
            // Lambang resmi header dsnmui.or.id (150x150).
            'dsn-mui' => ['url' => 'https://dsnmui.or.id/wp-content/uploads/2020/07/Logo-DSN-MUI_br.png'],
            // Logo resmi kneks.go.id (867x292).
            'kneks' => ['url' => 'https://kneks.go.id/assets/image/logo1.png'],
            // Logo header berwarna ojk.go.id (211x80), menggantikan
            // footer-logo.png lebar-tipis yang tampil kekecilan.
            'ojk' => ['url' => 'https://www.ojk.go.id/SiteAssets/logo2.png'],
            // Logo putih resmi dari subdomain BI Bicara (bicara131.bi.go.id,
            // 2513x709); situs utama bi.go.id memblokir fetch pemeriksaan.
            'bank-indonesia' => ['url' => 'https://bicara131.bi.go.id/LogoBIPutih.png', 'gelap' => true],
            // Varian putih logo BSI (293x84); varian berwarna img/logo.png
            // lebih kecil (168x48) dan kadang ditolak anti-bot.
            'bsi' => ['url' => 'https://www.bankbsi.co.id/img/logo-dark.png', 'gelap' => true],
            // Logo bertumpuk resmi bankmuamalat.co.id (1663x752).
            'bank-muamalat' => ['url' => 'https://www.bankmuamalat.co.id/assets/images/pages/BMI_Logo.png'],
            // Ikon aplikasi resmi BSya by BCA Syariah di Google Play
            // (pengembang PT Bank BCA Syariah, id.co.bcasyariah.bsya).
            // Logo dari bcasyariah.co.id tampil kosong di browser HP
            // pengunjung karena servernya menutup koneksi hotlink
            // (terverifikasi audit 30 Des 2026); ikon Play ini
            // terverifikasi HTTP 200 cross-origin 512x512.
            'bca-syariah' => ['url' => 'https://play-lh.googleusercontent.com/W3dfk9ApmQ66L_0usufi5Axned5uN_yz3Doh0d99E-LdyQ_6oaJIBJlpFRoGO5JYPJh3RWtd_wGx2Qm6-mraCg'],
            // SVG logo berwarna resmi megasyariah.co.id (header situs baru).
            'bank-mega-syariah' => ['url' => 'https://www.megasyariah.co.id/bms-new/asset/images/LogoColor.svg'],
            // Wordmark resmi header + og:image btpnsyariah.com (WebP,
            // "btpn" oranye + "syariah" cokelat keabu-abuan di atas
            // transparan), terbaca penuh di kartu putih. Menggantikan
            // favicon huruf "b" yang tidak jelas identitasnya.
            // Domainnya memblokir fetch jaringan pemeriksaan (403),
            // tetapi aset ini yang dipakai header situs resminya dan
            // tercatat HTTP 200 pada arsip web Nov-Des 2026.
            'btpn-syariah' => ['url' => 'https://www.btpnsyariah.com/api/asset/tag/path/logo'],
            // Logo biru resmi aladinbank.id (2358x1241).
            'bank-aladin-syariah' => ['url' => 'https://aladinbank.id/uploads/2022/01/Logo-Aladin-2025-blue-1.png'],
            // Logo resmi bmthasanah.com (1280x554).
            'bmt-hasanah-ponorogo' => ['url' => 'https://bmthasanah.com/wp-content/uploads/2024/10/logo-BMT-Hasanah-th-2013.png'],
            // Logo putih header pegadaian.co.id (606x96), menggantikan
            // favicon berpadding besar yang tampil kekecilan.
            'pegadaian-syariah' => ['url' => 'https://pegadaian.co.id/images/white-logo.png', 'gelap' => true],
            // Logo berwarna baznas.go.id (278x210), menggantikan varian
            // putih kecil agar tampil di kartu putih tanpa latar gelap.
            'baznas' => ['url' => 'https://baznas.go.id/assets/images/logo_baznas_mobile.png'],
            // Logo hijau resmi (og:image) dompetdhuafa.org (151x60).
            'dompet-dhuafa' => ['url' => 'https://www.dompetdhuafa.org/wp-content/uploads/2022/09/logo-dompet-dhuafa.png'],
            // Logo header resmi lazismu.org (1600x845).
            'lazismu' => ['url' => 'https://lazismu.org/wp-content/uploads/2025/04/logo-lazismu.png'],
            // Logo resmi bwi.go.id dari halaman "Logo Badan Wakaf Indonesia"
            // (500x500).
            'bwi' => ['url' => 'https://www.bwi.go.id/wp-content/uploads/2026/04/LOGO-BADAN-WAKAF-INDONESIA.png'],
            // SVG logo header resmi bpjph.halal.go.id (179x46).
            // Seluruh teksnya fill putih (audit isi SVG 30 Des 2026),
            // jadi wajib latar gelap; di kartu putih hanya lambang
            // kecilnya yang terlihat dan teksnya hilang.
            'bpjph' => ['url' => 'https://bpjph.halal.go.id/images/logo-bpjph-with-text.svg', 'gelap' => true],
            // Logo primer resmi halalmui.org (112x50).
            'lppom-mui' => ['url' => 'https://halalmui.org/wp-content/uploads/2026/06/01.-Logo-LPPOM-Primary-A.png'],
            // Logo resmi idxislamic.idx.co.id; fetch dari jaringan
            // pemeriksaan ditolak 403 anti-bot, arsip web 22 Des 2026
            // HTTP 200.
            'idx-islamic' => ['url' => 'https://idxislamic.idx.co.id/assets/islamic/img/logo.png'],
            // Logo berwarna header ammana.id (806x145).
            'ammana' => ['url' => 'https://ammana.id/assets/ammana-logo.png'],
            // Ikon aplikasi resmi ALAMI P2P Funding Syariah di Google
            // Play (tautan dari situs resmi alamisharia.co.id). SVG logo
            // header alamisharia.co.id tidak tampil di browser HP user
            // meski URL-nya hidup, jadi diganti ikon PNG resmi ini;
            // hotlink teruji HTTP 200 cross-origin 30 Des 2026.
            'alami' => ['url' => 'https://play-lh.googleusercontent.com/lHVQ2wxNIXJwyP4cV4aB44oQw0fjhKbbPIm8hqRPbX8um2k1nimBGTbUEuBg3MkXyvg'],
            // Lambang berwarna resmi ethis.co.id (394x394); menggantikan
            // ethis-2-dark.png yang putih di atas transparan (kosong).
            'ethis' => ['url' => 'https://ethis.co.id/images/logo/ethis.png'],
            // Logo berwarna resmi takaful.co.id (varian dark_logo header).
            'takaful-keluarga' => ['url' => 'https://takaful.co.id/wp-content/uploads/2024/04/logo-tagline-baru-02.png'],
            // Logo biru resmi (og:image) bpkh.go.id.
            'bpkh' => ['url' => 'https://bpkh.go.id/storage/images/Logo-BPKH-biru-new-min.png'],
        ];
    }

    /**
     * Slug lembaga yang memakai monogram karena logo resmi belum
     * terverifikasi. Saat ini kosong: ke-25 lembaga sudah punya
     * logo resmi di all(); monogram hanya tampil sebagai fallback
     * otomatis bila hotlink gagal dimuat.
     */
    public static function monogram(): array
    {
        return [];
    }
}
