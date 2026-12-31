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
 * melalui URL resmi lembaga. Data diperiksa pada 31 Desember 2026;
 * tanggal pemeriksaan terakhir tercantum per entri ('diperiksa').
 */
class JejakLokal
{
    public const TANGGAL_AKSES = '31 Desember 2026';

    /** Tanggal penambahan/pembaruan entri terakhir. */
    public const TANGGAL_PEMBARUAN = '31 Desember 2026';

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

            [
                'slug' => 'kspps-bmt-beringharjo-ponorogo', 'nama' => 'KSPPS BMT Beringharjo Cabang Ponorogo', 'singkatan' => 'BMT Beringharjo Ponorogo',
                'kategori' => 'mikro', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Gatotkaca No. 10, Kepatihan, Ponorogo',
                'peran' => 'Kantor cabang KSPPS BMT Beringharjo di Ponorogo, lembaga keuangan mikro syariah berbadan hukum koperasi untuk simpanan dan pembiayaan usaha kecil dan menengah.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan mudharabah dan musyarakah', 'Pemberdayaan usaha kecil dan menengah'],
                'url' => 'https://bmtberingharjo.com/',
                'sumber' => 'Buku Saku Anggota KSPPS BMT Beringharjo, daftar kantor cabang',
                'sumber_url' => 'https://anyflip.com/mnnom/ghom/basic',
                'diperiksa' => '31 Desember 2026',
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

            [
                'slug' => 'pondok-pesantren-darul-huda-mayak', 'nama' => 'Pondok Pesantren Darul Huda Mayak', 'singkatan' => 'Darul Huda Mayak',
                'kategori' => 'pendidikan', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Ir. H. Juanda VI No. 38 Mayak, Tonatan, Ponorogo',
                'peran' => 'Pondok pesantren di Dusun Mayak, Kelurahan Tonatan, Kecamatan Ponorogo, didirikan oleh K.H. Hasyim Sholeh pada 1968 dengan pembelajaran kitab kuning dan madrasah formal.',
                'layanan' => ['Pendidikan pesantren putra dan putri', 'Madrasah Tsanawiyah dan Madrasah Aliyah Darul Huda', 'Pembelajaran kitab kuning'],
                'url' => 'https://darulhudamayak.net/',
                'sumber' => 'Jurnal Al-Muraqabah UIN Kediri (2024), lokasi penelitian Pondok Pesantren Darul Huda',
                'sumber_url' => 'https://jurnalfebi.uinkediri.ac.id/index.php/muraqobah/article/download/1813/677',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'universitas-muhammadiyah-ponorogo', 'nama' => 'Universitas Muhammadiyah Ponorogo', 'singkatan' => 'UMPO',
                'kategori' => 'pendidikan', 'wilayah' => 'ponorogo',
                'alamat' => 'Jl. Budi Utomo No. 10 Ronowijayan, Siman, Ponorogo, 63471',
                'peran' => 'Perguruan tinggi Muhammadiyah di Kecamatan Siman, Kabupaten Ponorogo, dengan Fakultas Agama Islam dan Fakultas Ekonomi.',
                'layanan' => ['Pendidikan tinggi Muhammadiyah', 'Fakultas Agama Islam', 'Fakultas Ekonomi'],
                'url' => 'https://www.umpo.ac.id',
                'sumber' => 'Dokumen kerja sama resmi Universitas Muhammadiyah Ponorogo (sikerma.umpo.ac.id)',
                'sumber_url' => 'https://sikerma.umpo.ac.id/file/1787802412.docx',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'masjid-jami-tegalsari', 'nama' => 'Masjid Jami\' Tegalsari', 'singkatan' => 'Masjid Tegalsari',
                'kategori' => 'masjid', 'wilayah' => 'ponorogo',
                'alamat' => 'Desa Tegalsari, Kecamatan Jetis, Kabupaten Ponorogo',
                'peran' => 'Masjid abad ke-18 peninggalan Kiai Ageng Muhammad Besari, tercatat sebagai bangunan cagar budaya dan bagian kompleks Pesantren Tegalsari (Gebang Tinatar).',
                'layanan' => ['Ibadah dan kegiatan keagamaan', 'Wisata religi dan ziarah makam Kiai Ageng Muhammad Besari', 'Haul tahunan pada bulan Dzulkaidah'],
                'url' => null,
                'sumber' => 'Pemerintah Kabupaten Ponorogo (ponorogo.go.id), 4 April 2023',
                'sumber_url' => 'https://ponorogo.go.id/2023/04/04/masjid-jami-tegalsari-ponorogo-perpaduan-nuansa-spritual-dan-kultural-bangunan-abad-ke-18/',
                'diperiksa' => '31 Desember 2026',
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
                'alamat' => 'Jl. Kolonel Marhadi No. 20, Pangongangan, Kecamatan Manguharjo, Kota Madiun, Jawa Timur 63129',
                'peran' => 'Kantor cabang pembantu Bank Muamalat di Kota Madiun.',
                'layanan' => ['Tabungan iB Hijrah', 'Pembiayaan & KPR iB Muamalat', 'Muamalat DIN (digital banking)'],
                'url' => 'https://www.bankmuamalat.co.id',
                'sumber' => 'Skripsi UIN Ponorogo (2026), lokasi penelitian Bank Muamalat Madiun di Jl. Kolonel Marhadi No. 20 Pangongangan',
                'sumber_url' => 'https://etheses.uinponorogo.ac.id/40936/1/402220025_Arlinda%20Estiningrum_Perbankan%20Syariah.pdf',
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
                'slug' => 'btn-syariah-kcps-madiun', 'nama' => 'Bank Syariah Nasional (BSN) Kantor Madiun, eks BTN Syariah KCPS Madiun', 'singkatan' => 'BSN Madiun',
                'kategori' => 'perbankan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Cokroaminoto No. 93, Kec. Taman, Kota Madiun, Jawa Timur',
                'peran' => 'Kantor BSN di Kota Madiun yang sebelumnya beroperasi sebagai BTN Syariah KCPS Madiun; sejak 22 Desember 2025 seluruh jaringan kantor BTN Syariah beralih kepada PT Bank Syariah Nasional (BSN), antara lain melayani pembiayaan perumahan syariah.',
                'layanan' => ['Pembiayaan KPR syariah', 'Tabungan dan deposito syariah'],
                'url' => 'https://bankbsn.co.id',
                'sumber' => 'Pengumuman resmi BTN tentang pemisahan BTN Syariah menjadi Bank Syariah Nasional efektif 22 Desember 2025; alamat kantor dari skripsi UIN Ponorogo tentang BTN Syariah KCP Madiun',
                'sumber_url' => 'https://www.btn.co.id/id/About/Gallery/News/News/Listing/2025/12/12/Informasi-Proses-Pemisahan-BTN-Syariah-menjadi-Bank-Syariah-Nasional',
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

            [
                'slug' => 'kspps-bmt-beringharjo-madiun', 'nama' => 'KSPPS BMT Beringharjo Cabang Madiun', 'singkatan' => 'BMT Beringharjo Madiun',
                'kategori' => 'mikro', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Asahan 2B, Taman, Kota Madiun',
                'peran' => 'Kantor cabang KSPPS BMT Beringharjo di Kota Madiun, lembaga keuangan mikro syariah berbadan hukum koperasi.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan syariah untuk usaha kecil', 'Pemberdayaan UMKM'],
                'url' => 'https://bmtberingharjo.com/',
                'sumber' => 'Buku Saku Anggota KSPPS BMT Beringharjo, daftar kantor cabang',
                'sumber_url' => 'https://anyflip.com/mnnom/ghom/basic',
                'diperiksa' => '31 Desember 2026',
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

            [
                'slug' => 'nu-care-lazisnu-kota-madiun', 'nama' => 'NU Care-LAZISNU Kota Madiun', 'singkatan' => 'LAZISNU Kota Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jln. Tuntang 21A, Kel. Pandean, Kec. Taman, Kota Madiun',
                'peran' => 'Lembaga Amil Zakat, Infak, dan Sedekah Nahdlatul Ulama cabang Kota Madiun.',
                'layanan' => ['Penghimpunan zakat, infak, sedekah', 'Layanan jemput zakat, infak, dan sedekah', 'Penyaluran bantuan mustahik'],
                'url' => 'https://www.instagram.com/lazisnu_kotamadiun',
                'sumber' => 'Skripsi IAIN Kediri, tabel data lembaga zakat di Kota Madiun',
                'sumber_url' => 'https://etheses.iainkediri.ac.id/14979/2/934206619_bab1.pdf',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'stainu-madiun', 'nama' => 'Sekolah Tinggi Agama Islam Nahdlatul Ulama Madiun', 'singkatan' => 'STAINU Madiun',
                'kategori' => 'pendidikan', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Panglima Sudirman No. 8, Kartoharjo, Kec. Kartoharjo, Kota Madiun, Jawa Timur 63117',
                'peran' => 'Perguruan tinggi agama Islam Nahdlatul Ulama di Kota Madiun, dikelola Badan Pengelola Pendidikan Tinggi Nahdlatul Ulama Madiun.',
                'layanan' => ['Pendidikan tinggi agama Islam', 'Riset dan pengabdian masyarakat (LPPM)', 'Jurnal ilmiah keislaman'],
                'url' => 'https://stainumadiun.ac.id',
                'sumber' => 'Jurnal resmi STAINU Madiun (ejournal.stainumadiun.ac.id), alamat LPPM',
                'sumber_url' => 'https://ejournal.stainumadiun.ac.id/index.php/opinia/publication-ethics',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'masjid-agung-baitul-hakim-kota-madiun', 'nama' => 'Masjid Agung Baitul Hakim Kota Madiun', 'singkatan' => 'Masjid Agung Madiun',
                'kategori' => 'masjid', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jl. Aloon-Aloon Barat No. 12, Kel. Pangongangan, Kec. Manguharjo, Kota Madiun, Jawa Timur',
                'peran' => 'Masjid terbesar di Kota Madiun, terletak di sebelah barat alun-alun Kota Madiun.',
                'layanan' => ['Ibadah dan kegiatan keagamaan', 'Pembinaan umat'],
                'url' => null,
                'sumber' => 'Direktori masjid DKM.or.id, profil Masjid Agung Baitul Hakim',
                'sumber_url' => 'https://dkm.or.id/dkm/169321/baitul-hakim-a90e9a32f0f6c058aae704e8ee268995',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'kawasan-ekosistem-halal-prc-psc-kota-madiun', 'nama' => 'Kawasan Ekosistem Halal Pahlawan Religi Center dan Pahlawan Street Center', 'singkatan' => 'Ekosistem Halal PRC dan PSC',
                'kategori' => 'umkm-halal', 'wilayah' => 'kota-madiun',
                'alamat' => 'Jalan Pahlawan, Kecamatan Manguharjo, Kota Madiun',
                'peran' => 'Kawasan wisata religi dan pengembangan UMKM halal yang disiapkan Pemerintah Kota Madiun di PRC dan PSC dengan pendampingan pemerintah provinsi dan BPJPH.',
                'layanan' => ['Lapak dan promosi UMKM halal', 'Wisata religi miniatur Kakbah Pahlawan Religi Center', 'Pendampingan sertifikasi halal UMKM'],
                'url' => 'https://madiunkota.go.id/berita/2026/05/08/perkuat-ekonomi-daerah-plt-wali-kota-kembangkan-ekosistem-halal',
                'sumber' => 'Pemerintah Kota Madiun (madiunkota.go.id), 8 Mei 2026',
                'sumber_url' => 'https://madiunkota.go.id/berita/2026/05/08/perkuat-ekonomi-daerah-plt-wali-kota-kembangkan-ekosistem-halal',
                'diperiksa' => '31 Desember 2026',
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
            [
                'slug' => 'kspps-bmt-beringharjo-caruban', 'nama' => 'KSPPS BMT Beringharjo Cabang Caruban', 'singkatan' => 'BMT Beringharjo Caruban',
                'kategori' => 'mikro', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Jl. Letjend Sutoyo, Ruko Caruban Kota Baru No. 13A, Karanglo, Buduran, Kec. Wonoasri, Kabupaten Madiun',
                'peran' => 'Kantor cabang KSPPS BMT Beringharjo di kawasan Caruban, dekat Pasar Baru Caruban, melayani simpanan dan pembiayaan syariah anggota.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan musyarakah', 'Pembiayaan usaha pedagang dan UMKM'],
                'url' => 'https://bmtberingharjo.com/',
                'sumber' => 'Skripsi UIN Sunan Ampel Surabaya (2022) tentang praktik musyarakah di BMT Beringharjo Cabang Caruban',
                'sumber_url' => 'https://digilib.uinsa.ac.id/id/eprint/54448/2/Della%20Elvidya%20Lista_C02218012%20ok.pdf',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'laznas-nurul-hayat-madiun', 'nama' => 'LAZNAS Nurul Hayat Madiun', 'singkatan' => 'Nurul Hayat Madiun',
                'kategori' => 'ziswaf', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Jl. Kapten Tendean No. 28 A, Sogaten, Sidorejo, Kec. Wungu, Kabupaten Madiun, Jawa Timur 63181',
                'peran' => 'Kantor cabang Lembaga Amil Zakat Nasional Nurul Hayat untuk wilayah Madiun Raya, dibuka pada 2010.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Zakat produktif Ternak Desa Sejahtera', 'Layanan kesehatan dan ambulan gratis'],
                'url' => 'https://nurulhayat.org',
                'sumber' => 'Aqiqah Nurul Hayat (aqiqahnurulhayat.com), alamat Kantor Cabang Madiun',
                'sumber_url' => 'https://aqiqahnurulhayat.com/aqiqah-madiun/',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'mahad-umar-bin-khattab-madiun', 'nama' => 'Ma\'had Umar bin Khattab Madiun', 'singkatan' => 'Ma\'had UBK Madiun',
                'kategori' => 'pendidikan', 'wilayah' => 'kabupaten-madiun',
                'alamat' => 'Jl. Raya Solo, City Garden Asri B. No. 28, Kec. Jiwan, Kab. Madiun, Jawa Timur',
                'peran' => 'Pesantren tahfidz bersanad di Kecamatan Jiwan, Kabupaten Madiun, dengan pendidikan setara Madrasah Tsanawiyah.',
                'layanan' => ['Tahfidzul Quran bersanad 30 juz', 'Tahsin, talaqi, dan tajwid bersanad', 'Pendidikan setara Madrasah Tsanawiyah'],
                'url' => 'https://sites.google.com/view/ubkmadiun',
                'sumber' => 'Situs resmi Ma\'had Umar bin Khattab Madiun',
                'sumber_url' => 'https://sites.google.com/view/ubkmadiun',
                'diperiksa' => '31 Desember 2026',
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

    /**
     * Entri terkait: sewilayah dan/atau sekategori dengan entri acuan,
     * yang cocok keduanya didahulukan.
     */
    public static function terkait(array $acuan, int $batas = 6): array
    {
        $kandidat = array_filter(self::all(), fn ($l) => $l['slug'] !== $acuan['slug']
            && ($l['wilayah'] === $acuan['wilayah'] || $l['kategori'] === $acuan['kategori']));
        usort($kandidat, function ($a, $b) use ($acuan) {
            $skor = fn ($l) => ($l['wilayah'] === $acuan['wilayah'] ? 1 : 0)
                + ($l['kategori'] === $acuan['kategori'] ? 1 : 0);
            return $skor($b) <=> $skor($a);
        });
        return array_slice(array_values($kandidat), 0, $batas);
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
