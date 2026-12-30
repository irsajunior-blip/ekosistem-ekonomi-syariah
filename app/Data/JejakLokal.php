<?php

namespace App\Data;

/**
 * Jejak lokal ekosistem ekonomi syariah Ponorogo dan Madiun.
 *
 * Hanya entri yang dapat diverifikasi dari sumber resmi/terpercaya
 * yang dicantumkan: nama resmi, kategori, wilayah, alamat atau
 * kecamatan persis seperti tertulis pada sumber, layanan singkat,
 * URL resmi bila ada, dan URL sumber verifikasi ('sumber_url').
 * Alamat kantor dapat berubah; sebelum berkunjung, cek kembali
 * melalui URL resmi lembaga. Data diperiksa pada 30 Desember 2026;
 * tanggal pemeriksaan terakhir tercantum per entri ('diperiksa').
 */
class JejakLokal
{
    public const TANGGAL_AKSES = '30 Desember 2026';

    public const KATEGORI = [
        'perbankan' => 'Perbankan Syariah',
        'mikro' => 'BMT, Koperasi & Gadai Syariah',
        'ziswaf' => 'Zakat, Wakaf & Dana Sosial',
        'umkm-halal' => 'UMKM & Kampung Halal',
        'pendidikan' => 'Pendidikan & Pesantren',
        'masjid' => 'Masjid',
    ];

    public const WILAYAH = [
        'ponorogo' => 'Kabupaten Ponorogo',
        'kota-madiun' => 'Kota Madiun',
        'kabupaten-madiun' => 'Kabupaten Madiun',
    ];

    public static function all(): array
    {
        return array_map(function (array $l) {
            $l['diperiksa'] = $l['diperiksa'] ?? self::TANGGAL_AKSES;
            return $l;
        }, self::daftar());
    }

    /** Alias berbahasa Indonesia untuk all(). */
    public static function semua(): array
    {
        return self::all();
    }

    private static function daftar(): array
    {
        return [
            // ---------- Kabupaten Ponorogo: Perbankan Syariah ----------
            [
                'slug' => 'bsi-kcp-ponorogo-soetta', 'nama' => 'Bank Syariah Indonesia Kantor Cabang Pembantu Ponorogo Soetta', 'singkatan' => 'BSI KCP Ponorogo Soetta',
                'kategori' => 'perbankan', 'wilayah' => 'ponorogo',
                'alamat' => 'Jalan Soekarno Hatta No. 2B, Bangunsari, Kecamatan Ponorogo, Kabupaten Ponorogo, Jawa Timur',
                'peran' => 'Kantor cabang pembantu BSI yang melayani nasabah di wilayah Ponorogo.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Gadai emas', 'Layanan haji dan umrah'],
                'url' => 'https://www.bankbsi.co.id',
                'sumber' => 'Jurnal Falahiya UIN Ponorogo (2026), lokasi penelitian BSI KCP Ponorogo',
                'sumber_url' => 'https://ejournal.uinponorogo.ac.id/index.php/falahiya/article/download/6032/1966/18249',
            ],
            [
                'slug' => 'bank-muamalat-kcp-ponorogo', 'nama' => 'Bank Muamalat Kantor Cabang Pembantu Ponorogo', 'singkatan' => 'Muamalat KCP Ponorogo',
                'kategori' => 'perbankan', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Soekarno Hatta Kav 35 dan 37, Banyudono, Kec. Ponorogo, Kabupaten Ponorogo, Jawa Timur',
                'peran' => 'Kantor cabang pembantu Bank Muamalat di Kabupaten Ponorogo.',
                'layanan' => ['Tabungan iB Hijrah', 'Pembiayaan & KPR iB Muamalat', 'Setor tunai dan simpanan'],
                'url' => 'https://www.bankmuamalat.co.id',
                'sumber' => 'Skripsi IAIN Ponorogo (2024) tentang pelayanan customer service Bank Muamalat KCP Ponorogo',
                'sumber_url' => 'https://etheses.iainponorogo.ac.id/28310/1/DOC-20240611-WA0028._copy.pdf',
            ],

            // ---------- Kabupaten Ponorogo: BMT & Koperasi Syariah ----------
            [
                'slug' => 'kspps-bmt-hasanah-ponorogo', 'nama' => 'KSPPS BMT Hasanah Ponorogo', 'singkatan' => 'BMT Hasanah',
                'kategori' => 'mikro', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Laksamana Yos Sudarso, Jabung, Mlarak, Ponorogo',
                'peran' => 'Lembaga keuangan mikro syariah untuk UMKM dan masyarakat Ponorogo, berkolaborasi dengan Lazismu Jawa Timur dalam program BankZiska.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan murabahah, mudharabah, musyarakah', 'Pembiayaan modal kerja UMKM', 'Kolaborasi BankZiska bersama Lazismu Jatim'],
                'url' => 'https://bmthasanah.com',
                'sumber' => 'Daftar Kantor Layanan Lazismu se-Jawa Timur (KLL BMT Hasanah/PCM Sambit)',
                'sumber_url' => 'https://info.lazismujatim.org/daftar-kantor-layanan-se-jatim/',
            ],
            [
                'slug' => 'ksp-bmt-surya-abadi-jenangan', 'nama' => 'KSP BMT Surya Abadi Jenangan', 'singkatan' => 'BMT Surya Abadi',
                'kategori' => 'mikro', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Raya Ngebel No. 77, Jenangan, Kab. Ponorogo, Jawa Timur',
                'peran' => 'Koperasi syariah/BMT di Kecamatan Jenangan, Kabupaten Ponorogo.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan mudharabah', 'Pembiayaan murabahah'],
                'url' => null,
                'sumber' => 'Penelitian Universitas Muhammadiyah Ponorogo tentang KSP BMT Surya Abadi Jenangan',
                'sumber_url' => 'http://eprints.umpo.ac.id/6945/3/BAB_I_TA_NAILIN_NIKMAH%5B1%5D.pdf',
            ],

            // ---------- Kabupaten Ponorogo: ZISWAF ----------
            [
                'slug' => 'baznas-kabupaten-ponorogo', 'nama' => 'Badan Amil Zakat Nasional Kabupaten Ponorogo', 'singkatan' => 'BAZNAS Kab. Ponorogo',
                'kategori' => 'ziswaf', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Trunojoyo No. 143, Tambakbayan, Kecamatan Ponorogo, Kabupaten Ponorogo, Jawa Timur',
                'peran' => 'Lembaga pemerintah nonstruktural pengelola zakat, infak, dan sedekah tingkat Kabupaten Ponorogo.',
                'layanan' => ['Penghimpunan zakat, infak, sedekah', 'Program Ponorogo Makmur', 'Penyaluran bantuan mustahik'],
                'url' => 'https://kabponorogo.baznas.go.id',
                'sumber' => 'Skripsi UIN Ponorogo tentang program Ponorogo Makmur di BAZNAS Kabupaten Ponorogo',
                'sumber_url' => 'https://etheses.uinponorogo.ac.id/38335/1/Skripsi%20Windy%20Upload%20E-Thesis.pdf',
            ],
            [
                'slug' => 'lazismu-kabupaten-ponorogo', 'nama' => 'Lazismu Kabupaten Ponorogo', 'singkatan' => 'Lazismu Ponorogo',
                'kategori' => 'ziswaf', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Jawa 38, Ponorogo',
                'peran' => 'Kantor Lazismu wilayah pembantu daerah Kabupaten Ponorogo, jaringan Lembaga Amil Zakat Muhammadiyah.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Pemberdayaan UMKM & BankZiska', 'Program pendidikan dan kesehatan'],
                'url' => 'https://lazismu.org',
                'sumber' => 'Profil Lembaga Lazismu Jawa Timur, daftar alamat kantor wilayah pembantu daerah',
                'sumber_url' => 'https://info.lazismujatim.org/company-profil/',
            ],
            [
                'slug' => 'nu-care-lazisnu-ponorogo', 'nama' => 'NU Care-LAZISNU Ponorogo', 'singkatan' => 'LAZISNU Ponorogo',
                'kategori' => 'ziswaf', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. KH. Ahmad Dahlan, No. 60, Bangunsari, Kec. Ponorogo, Kab. Ponorogo',
                'peran' => 'Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama cabang Ponorogo.',
                'layanan' => ['Penghimpunan zakat, infak, sedekah', 'Penyaluran bantuan mustahik', 'Program kemanusiaan NU Care'],
                'url' => 'https://nucare.id',
                'sumber' => 'Buletin Wasatha Edisi 24 Tahun 2025, PCNU Ponorogo (nuponorogo.or.id)',
                'sumber_url' => 'https://nuponorogo.or.id/wp-content/uploads/2025/05/Buletin-Wasatha_Edisi-24_2025.pdf',
            ],
            [
                'slug' => 'yatim-mandiri-ponorogo', 'nama' => 'LAZNAS Yatim Mandiri Ponorogo', 'singkatan' => 'Yatim Mandiri Ponorogo',
                'kategori' => 'ziswaf', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Letjend Soeprapto No. 1C, Tonatan, Ponorogo',
                'peran' => 'Kantor cabang Lembaga Amil Zakat Nasional Yatim Mandiri di Ponorogo.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Pemberdayaan anak yatim dan dhuafa', 'Program pendidikan dan ekonomi umat'],
                'url' => 'https://yatimmandiri.org',
                'sumber' => 'Majalah resmi Yatim Mandiri, daftar alamat kantor cabang (yatimmandiri.org)',
                'sumber_url' => 'https://yatimmandiri.org/media/majalah/menjadi-ibu-berdaya-kreatif-dan-mandiri',
            ],

            // ---------- Kabupaten Ponorogo: Pendidikan, Masjid & Halal ----------
            [
                'slug' => 'pondok-modern-darussalam-gontor', 'nama' => 'Pondok Modern Darussalam Gontor', 'singkatan' => 'PMDG',
                'kategori' => 'pendidikan', 'wilayah' => 'ponorogo',
                'alamat' => 'Desa Gontor, Kec. Mlarak, Kab. Ponorogo, Jawa Timur 63472, Indonesia',
                'peran' => 'Pondok pesantren modern di Desa Gontor, Kecamatan Mlarak, Kabupaten Ponorogo.',
                'layanan' => ['Pendidikan pesantren (Kulliyyatul Mu\'allimin Al-Islamiyyah)', 'Pembinaan santri dan kader umat'],
                'url' => 'https://www.gontor.ac.id',
                'sumber' => 'Kebijakan privasi resmi TEHDIR KMI Pondok Modern Darussalam Gontor (gontor.ac.id)',
                'sumber_url' => 'https://tehdir.gontor.ac.id/privacy-policy',
            ],
            [
                'slug' => 'universitas-darussalam-gontor', 'nama' => 'Universitas Darussalam Gontor', 'singkatan' => 'UNIDA Gontor',
                'kategori' => 'pendidikan', 'wilayah' => 'ponorogo',
                'alamat' => 'Integrated Building, UNIDA Main Campus, Jl. Raya Siman, Demangan, Siman, Ponorogo, East Java, Indonesia 63471',
                'peran' => 'Perguruan tinggi di bawah naungan Pondok Modern Darussalam Gontor, kampus utama di Siman, Ponorogo.',
                'layanan' => ['Pendidikan tinggi Islam', 'Program studi keislaman dan ekonomi Islam'],
                'url' => 'https://unida.gontor.ac.id',
                'sumber' => 'Situs resmi Universitas Darussalam Gontor (unida.gontor.ac.id)',
                'sumber_url' => 'https://unida.gontor.ac.id/en/ushuluddin/al-quran-and-tafsir-studies/',
            ],
            [
                'slug' => 'uin-kiai-ageng-muhammad-besari-ponorogo', 'nama' => 'Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo', 'singkatan' => 'UIN Ponorogo',
                'kategori' => 'pendidikan', 'wilayah' => 'ponorogo',
                'alamat' => 'Kampus 1: Jalan Pramuka No 156, Kel. Ronowijayan, Kec. Siman, Kab. Ponorogo 63471; Kampus 2: Jalan Puspita Jaya, Dukuh Krajan, Desa Pintu, Kec. Jenangan, Kab. Ponorogo 63492',
                'peran' => 'Perguruan tinggi Islam negeri di Kabupaten Ponorogo, termasuk Fakultas Ekonomi dan Bisnis Islam dan Fakultas Syariah.',
                'layanan' => ['Pendidikan tinggi Islam', 'Program studi Ekonomi Syariah dan Perbankan Syariah', 'Riset ekonomi dan keuangan syariah'],
                'url' => 'https://uinponorogo.ac.id',
                'sumber' => 'Dokumen resmi UIN Kiai Ageng Muhammad Besari Ponorogo (my.uinponorogo.ac.id)',
                'sumber_url' => 'https://my.uinponorogo.ac.id/cdn/uploads/pengumuman/pengumuman-file_261009085032.pdf',
            ],
            [
                'slug' => 'masjid-agung-rmaa-tjokronegoro', 'nama' => 'Masjid Agung R.M.A.A. Tjokronegoro', 'singkatan' => 'Masjid Agung Ponorogo',
                'kategori' => 'masjid', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Alun-Alun Timur, Ponorogo, Mangkujayan, Kec. Ponorogo, Kabupaten Ponorogo, Jawa Timur 63413',
                'peran' => 'Masjid agung Kabupaten Ponorogo di kawasan alun-alun Ponorogo.',
                'layanan' => ['Ibadah dan kegiatan keagamaan', 'Pembinaan umat'],
                'url' => null,
                'sumber' => 'Dinas Kebudayaan, Pariwisata, Pemuda dan Olahraga Kabupaten Ponorogo (ponorogo.go.id)',
                'sumber_url' => 'https://disbudparpora.ponorogo.go.id/destinasi/masjid-agung-rmaa-tjokronegoro',
            ],
            [
                'slug' => 'kampung-halal-sate-dawet-ponorogo', 'nama' => 'Kampung Halal Sate Ayam Ponorogo dan Dawet Jabung', 'singkatan' => 'Kampung Halal Ponorogo',
                'kategori' => 'umkm-halal', 'wilayah' => 'ponorogo',
                'alamat' => 'Kelurahan Nologaten, Kelurahan Purbosuman, dan Kelurahan Setono (sentra sate ayam) serta Desa Jabung (dawet), Kabupaten Ponorogo',
                'peran' => 'Empat kawasan kuliner yang ditetapkan menjadi Kampung Halal setelah pelaku UMKM-nya memperoleh sertifikat halal dari BPJPH.',
                'layanan' => ['UMKM sate ayam bersertifikat halal', 'UMKM dawet Jabung bersertifikat halal', 'Pendampingan jaminan produk halal'],
                'url' => 'https://ponorogo.go.id/2026/08/26/sah-tiga-kelurahan-sentra-sate-ayam-ponorogo-dan-desa-dawet-jabung-jadi-kampung-halal/',
                'sumber' => 'Pemerintah Kabupaten Ponorogo (ponorogo.go.id), 26 Agustus 2026',
                'sumber_url' => 'https://ponorogo.go.id/2026/08/26/sah-tiga-kelurahan-sentra-sate-ayam-ponorogo-dan-desa-dawet-jabung-jadi-kampung-halal/',
            ],

            // ---------- Kota Madiun: Perbankan & Gadai Syariah ----------
            [
                'slug' => 'bsi-kcp-madiun', 'nama' => 'Bank Syariah Indonesia Kantor Cabang Pembantu Madiun', 'singkatan' => 'BSI KCP Madiun',
                'kategori' => 'perbankan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Letjen S. Suparman No. 46, Kota Madiun',
                'peran' => 'Kantor cabang pembantu BSI di Kota Madiun.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Layanan haji dan umrah'],
                'url' => 'https://www.bankbsi.co.id',
                'sumber' => 'Jadwal Operasional Terbatas BSI Region VIII Surabaya, periode Agustus 2024',
                'sumber_url' => 'https://fliphtml5.com/bctut/lzru/JADWAL_OPERASIONAL_TERBATAS_RO_VIII_SURABAYA/',
            ],
            [
                'slug' => 'bank-muamalat-kcp-madiun', 'nama' => 'Bank Muamalat Kantor Cabang Pembantu Madiun', 'singkatan' => 'Muamalat KCP Madiun',
                'kategori' => 'perbankan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jalan Kolonel Marhadi No. 28, Pangongangan, Kecamatan Manguharjo, Kota Madiun',
                'peran' => 'Kantor cabang pembantu Bank Muamalat di Kota Madiun.',
                'layanan' => ['Tabungan iB Hijrah', 'Pembiayaan & KPR iB Muamalat', 'Muamalat DIN (digital banking)'],
                'url' => 'https://www.bankmuamalat.co.id',
                'sumber' => 'Penelitian IAIN Kediri, tabel perbandingan layanan digital bank syariah di Madiun',
                'sumber_url' => 'https://etheses.iainkediri.ac.id/12346/2/934203119_bab1.pdf',
            ],
            [
                'slug' => 'bank-jatim-syariah-cabang-madiun', 'nama' => 'Bank Jatim Syariah Cabang Madiun', 'singkatan' => 'Bank Jatim Syariah Madiun',
                'kategori' => 'perbankan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Hos Cokroaminoto No. 128, Kota Madiun',
                'peran' => 'Kantor cabang syariah Bank Jatim (Unit Usaha Syariah) di Kota Madiun.',
                'layanan' => ['Tabungan dan deposito syariah', 'Pembiayaan syariah', 'Layanan syariah Bank Jatim'],
                'url' => 'https://bankjatim.id/id/informasi/jaringan-kantor',
                'sumber' => 'Jaringan Kantor resmi Bank Jatim (bankjatim.id)',
                'sumber_url' => 'https://bankjatim.id/id/informasi/jaringan-kantor',
            ],
            [
                'slug' => 'btn-syariah-kcps-madiun', 'nama' => 'BTN Syariah Kantor Cabang Pembantu Syariah Madiun', 'singkatan' => 'BTN Syariah KCPS Madiun',
                'kategori' => 'perbankan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Cokroaminoto No. 93, Kec. Taman, Kota Madiun, Jawa Timur',
                'peran' => 'Kantor cabang pembantu syariah BTN di Kota Madiun, antara lain melayani pembiayaan perumahan syariah.',
                'layanan' => ['Pembiayaan KPR syariah', 'Tabungan dan deposito syariah'],
                'url' => 'https://www.btn.co.id/syariah/business/jasa-layanan/layanan-transaksi/virtual-account-btn-syariah',
                'sumber' => 'Skripsi UIN Ponorogo tentang BTN Syariah Kantor Cabang Pembantu Madiun',
                'sumber_url' => 'https://etheses.uinponorogo.ac.id/id/eprint/9607/contents',
            ],
            [
                'slug' => 'pegadaian-syariah-kota-madiun', 'nama' => 'Pegadaian Syariah Unit Madiun', 'singkatan' => 'Pegadaian Syariah Madiun',
                'kategori' => 'mikro', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Panglima Sudirman No. 185, Madiun, Jawa Timur',
                'peran' => 'Unit Pegadaian Syariah di Kota Madiun untuk gadai dan pembiayaan berakad rahn.',
                'layanan' => ['Rahn (gadai syariah)', 'Arrum dan pembiayaan syariah', 'Tabungan dan cicil emas'],
                'url' => 'https://pegadaian.co.id',
                'sumber' => 'Laporan Kuliah Kerja Magang Pegadaian Syariah Cabang Pasar Legi, daftar unit termasuk Unit Madiun',
                'sumber_url' => 'http://repository.itebisdewantara.ac.id/4350/1/Zuyina%20Rohma-2061044.pdf',
            ],

            // ---------- Kota Madiun: ZISWAF ----------
            [
                'slug' => 'baznas-kota-madiun', 'nama' => 'Badan Amil Zakat Nasional Kota Madiun', 'singkatan' => 'BAZNAS Kota Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jalan Pajajaran nomor 32, Kelurahan Winongo, Manguharjo, Kota Madiun',
                'peran' => 'Lembaga pemerintah nonstruktural pengelola zakat, infak, dan sedekah tingkat Kota Madiun.',
                'layanan' => ['Penghimpunan zakat, infak, sedekah', 'Penyaluran bantuan mustahik'],
                'url' => 'https://baznas.madiunkota.go.id/index.php/info-kami/',
                'sumber' => 'Pemerintah Kota Madiun (madiunkota.go.id), ajakan donasi melalui BAZNAS Kota Madiun',
                'sumber_url' => 'https://www.madiunkota.go.id/berita/terkini/b43f2b194e85c52cab9af2aef3370f3e/detail',
            ],
            [
                'slug' => 'lazismu-kota-madiun', 'nama' => 'Lazismu Kota Madiun', 'singkatan' => 'Lazismu Kota Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kota-madiun',
                'alamat' => 'Islamic Center Madiun, Jl. Sumatera 6, Madiun',
                'peran' => 'Kantor Lazismu wilayah pembantu daerah Kota Madiun, jaringan Lembaga Amil Zakat Muhammadiyah.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Program pendidikan, kesehatan, dan pemberdayaan ekonomi'],
                'url' => 'https://lazismu.org',
                'sumber' => 'Profil Lembaga Lazismu Jawa Timur, daftar alamat kantor wilayah pembantu daerah',
                'sumber_url' => 'https://info.lazismujatim.org/company-profil/',
            ],
            [
                'slug' => 'yatim-mandiri-madiun', 'nama' => 'LAZNAS Yatim Mandiri Madiun', 'singkatan' => 'Yatim Mandiri Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Sambi Jajar No. 10A RT. 022/RW. 007, Kel. Taman, Kec. Taman, Kota Madiun',
                'peran' => 'Kantor cabang Lembaga Amil Zakat Nasional Yatim Mandiri di Kota Madiun.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Pemberdayaan anak yatim dan dhuafa'],
                'url' => 'https://yatimmandiri.org',
                'sumber' => 'Majalah resmi Yatim Mandiri edisi Juni 2025, daftar alamat kantor cabang (yatimmandiri.org)',
                'sumber_url' => 'https://yatimmandiri.org/storage/uploads/pdf/Z6Wteh5zksSMUYEEJssnVB04DG6qEFI54ZFN9g8c.pdf',
            ],

            // ---------- Kabupaten Madiun ----------
            [
                'slug' => 'bsi-kcp-madiun-caruban', 'nama' => 'Bank Syariah Indonesia Kantor Cabang Pembantu Madiun Caruban', 'singkatan' => 'BSI KCP Madiun Caruban',
                'kategori' => 'perbankan', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Jl. A. Yani No. 13 RT/RW 011/003, Kelurahan Krajan, Kecamatan Mejayan, Kabupaten Madiun',
                'peran' => 'Kantor cabang pembantu BSI di Caruban, Kecamatan Mejayan, Kabupaten Madiun.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Layanan haji dan umrah'],
                'url' => 'https://www.bankbsi.co.id',
                'sumber' => 'Skripsi UIN Ponorogo tentang BSI KCP Madiun Caruban (penelitian Oktober-November 2025)',
                'sumber_url' => 'http://etheses.uinponorogo.ac.id/id/eprint/42132/contents',
            ],
            [
                'slug' => 'baznas-kabupaten-madiun', 'nama' => 'Badan Amil Zakat Nasional Kabupaten Madiun', 'singkatan' => 'BAZNAS Kab. Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Kompleks Masjid Agung Quba, Jalan Alun-Alun Barat, Caruban, Kabupaten Madiun',
                'peran' => 'Lembaga pemerintah nonstruktural pengelola zakat, infak, dan sedekah tingkat Kabupaten Madiun.',
                'layanan' => ['Penghimpunan zakat, infak, sedekah', 'Program pemberdayaan UMKM mustahik', 'Penyaluran bantuan mustahik'],
                'url' => 'https://kabmadiun.baznas.go.id/',
                'sumber' => 'Berita penyerahan bantuan booth UMKM di halaman Kantor BAZNAS Kabupaten Madiun, Kompleks Masjid Agung Quba, Caruban',
                'sumber_url' => 'https://madiun.awni.or.id/pdf-post/baznas-kabupaten-madiun-salurkan-empat-booth-untuk-dorong-umkm-mustahik-naik-kelas',
            ],
            [
                'slug' => 'lazismu-kabupaten-madiun', 'nama' => 'Lazismu Kabupaten Madiun', 'singkatan' => 'Lazismu Kab. Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Masjid al-Amin SMA Muhammadiyah 2 Geger, Jl. Lapangan Uteran, Geger, Madiun',
                'peran' => 'Kantor Lazismu wilayah pembantu daerah Kabupaten Madiun, jaringan Lembaga Amil Zakat Muhammadiyah.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Program pendidikan, kesehatan, dan pemberdayaan ekonomi'],
                'url' => 'https://lazismu.org',
                'sumber' => 'Profil Lembaga Lazismu Jawa Timur, daftar alamat kantor wilayah pembantu daerah',
                'sumber_url' => 'https://info.lazismujatim.org/company-profil/',
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $entri) {
            if ($entri['slug'] === $slug) {
                return $entri;
            }
        }
        return null;
    }

    public static function byKategori(array $kategori): array
    {
        return array_values(array_filter(self::all(), fn ($l) => in_array($l['kategori'], $kategori, true)));
    }

    public static function byWilayah(array $wilayah): array
    {
        return array_values(array_filter(self::all(), fn ($l) => in_array($l['wilayah'], $wilayah, true)));
    }
}
