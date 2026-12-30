<?php

namespace App\Data;

/**
 * Direktori lembaga nyata ekosistem ekonomi syariah Indonesia.
 *
 * Hanya fakta yang dapat diverifikasi dari sumber resmi/terpercaya yang
 * dicantumkan: nama resmi, peran, layanan/produk nyata, dan tautan resmi.
 * Statistik, angka penggalangan, dan progres program TIDAK ditampilkan
 * karena berubah-ubah dan harus dicek langsung di situs resmi lembaga.
 * Data diperiksa pada 30 Desember 2026 dan ditinjau manual berkala;
 * tanggal pemeriksaan terakhir tercantum per lembaga ('diperiksa').
 * Logo resmi tiap lembaga ada di LogoLembaga (URL dari domain resmi
 * lembaga, terverifikasi hidup); lembaga tanpa logo terverifikasi
 * ditampilkan dengan monogram. Harga emas dan tanggal yang berubah
 * setiap hari ada di Harian (diperbarui otomatis harian).
 */
class Lembaga
{
    public const TANGGAL_AKSES = '30 Desember 2026';

    public const KATEGORI = [
        'regulator' => 'Regulator & Fatwa',
        'perbankan' => 'Perbankan Syariah',
        'mikro' => 'BMT, Koperasi & Gadai Syariah',
        'ziswaf' => 'Zakat, Wakaf & Dana Sosial',
        'halal' => 'Jaminan Produk Halal',
        'pasar-modal' => 'Pasar Modal Syariah',
        'fintech' => 'Fintech Syariah',
        'asuransi' => 'Asuransi Syariah',
        'haji' => 'Keuangan Haji',
    ];

    public static function all(): array
    {
        $logo = LogoData::all();
        $gelap = ['mui', 'bank-indonesia', 'pegadaian-syariah'];
        return array_map(function (array $l) use ($logo, $gelap) {
            $l['logo'] = $logo[$l['slug']] ?? null;
            $l['logo_gelap'] = in_array($l['slug'], $gelap, true);
            $l['diperiksa'] = $l['diperiksa'] ?? self::TANGGAL_AKSES;
            return $l;
        }, self::daftar());
    }

    private static function daftar(): array
    {
        return [
            // ---------- Regulator & Fatwa ----------
            [
                'slug' => 'mui', 'nama' => 'Majelis Ulama Indonesia', 'singkatan' => 'MUI',
                'kategori' => 'regulator',
                'peran' => 'Wadah musyawarah ulama, zuama, dan cendekiawan muslim; menetapkan fatwa keagamaan termasuk fatwa halal produk.',
                'deskripsi' => 'MUI adalah lembaga yang berkompeten menjawab masalah sosial keagamaan umat Islam Indonesia. Dalam jaminan produk halal, Komisi Fatwa MUI menetapkan status hukum kehalalan produk berdasarkan pemeriksaan ilmiah LPPOM MUI, sesuai UU No. 33 Tahun 2014 tentang Jaminan Produk Halal.',
                'layanan' => ['Fatwa keagamaan (Komisi Fatwa)', 'Ketetapan halal produk', 'LPPOM MUI sebagai Lembaga Pemeriksa Halal (LPH)'],
                'url' => 'https://mui.or.id',
                'sumber' => 'Situs resmi MUI & LPPOM MUI (halalmui.org)',
            ],
            [
                'slug' => 'dsn-mui', 'nama' => 'Dewan Syariah Nasional MUI', 'singkatan' => 'DSN-MUI',
                'kategori' => 'regulator',
                'peran' => 'Menetapkan fatwa ekonomi dan keuangan syariah yang menjadi rujukan operasional lembaga keuangan syariah di Indonesia.',
                'deskripsi' => 'DSN-MUI dibentuk MUI pada 10 Februari 1999 untuk menjawab kebutuhan fatwa praktik lembaga keuangan dan bisnis syariah. Fatwanya menjadi dasar kesyariahan produk perbankan, asuransi, pasar modal, dan fintech syariah, serta diawasi pelaksanaannya oleh Dewan Pengawas Syariah (DPS) di tiap lembaga.',
                'layanan' => ['Fatwa akad: murabahah, mudharabah, musyarakah, ijarah', 'Fatwa pasar modal & asuransi syariah', 'Pengawasan kesyariahan melalui DPS'],
                'url' => 'https://dsnmui.or.id',
                'sumber' => 'Situs resmi DSN-MUI (dsnmui.or.id)',
            ],
            [
                'slug' => 'kneks', 'nama' => 'Komite Nasional Ekonomi dan Keuangan Syariah', 'singkatan' => 'KNEKS',
                'kategori' => 'regulator',
                'peran' => 'Lembaga nonstruktural koordinator nasional pengembangan ekonomi dan keuangan syariah, dibentuk melalui Perpres No. 28 Tahun 2020.',
                'deskripsi' => 'KNEKS bertugas mempercepat, memperluas, dan memajukan pengembangan ekonomi dan keuangan syariah untuk memperkuat ketahanan ekonomi nasional. Ruang lingkupnya meliputi industri produk halal, industri keuangan syariah, dana sosial syariah, dan perluasan kegiatan usaha syariah. KNEKS dipimpin Presiden sebagai Ketua dan Wakil Presiden sebagai Ketua Harian.',
                'layanan' => ['Rekomendasi arah kebijakan ekonomi syariah', 'Koordinasi lintas kementerian/lembaga', 'Pengembangan industri halal & dana sosial syariah'],
                'url' => 'https://kneks.go.id',
                'sumber' => 'Perpres No. 28 Tahun 2020 & situs resmi KNEKS',
            ],
            [
                'slug' => 'ojk', 'nama' => 'Otoritas Jasa Keuangan', 'singkatan' => 'OJK',
                'kategori' => 'regulator',
                'peran' => 'Regulator dan pengawas terintegrasi sektor jasa keuangan, termasuk perbankan syariah, pasar modal syariah, asuransi syariah, dan fintech syariah.',
                'deskripsi' => 'OJK mengawasi bank umum syariah dan unit usaha syariah, menerbitkan Daftar Efek Syariah (DES) sebagai dasar indeks saham syariah, serta memberi izin dan mengawasi penyelenggara fintech syariah. Legalitas lembaga keuangan dapat dicek melalui direktori resmi OJK.',
                'layanan' => ['Pengawasan bank & lembaga keuangan syariah', 'Daftar Efek Syariah (DES)', 'Perizinan fintech syariah', 'Statistik Perbankan Syariah'],
                'url' => 'https://www.ojk.go.id',
                'sumber' => 'Situs resmi OJK',
            ],
            [
                'slug' => 'bank-indonesia', 'nama' => 'Bank Indonesia', 'singkatan' => 'BI',
                'kategori' => 'regulator',
                'peran' => 'Bank sentral; mengembangkan ekonomi dan keuangan syariah melalui Cetak Biru Ekonomi dan Keuangan Syariah.',
                'deskripsi' => 'Bank Indonesia menjaga stabilitas moneter dan makroprudensial, mengembangkan instrumen moneter syariah, serta mendorong ekosistem halal melalui penguatan rantai nilai halal (halal value chain), pendalaman pasar keuangan syariah, dan riset-edukasi. Program IKRA membina usaha kreatif syariah di sektor halal food dan modest fashion.',
                'layanan' => ['Cetak Biru Ekonomi & Keuangan Syariah', 'Instrumen moneter syariah', 'Program IKRA untuk usaha kreatif syariah', 'Laporan Ekonomi dan Keuangan Syariah (LEKSI)'],
                'url' => 'https://www.bi.go.id',
                'sumber' => 'Situs resmi Bank Indonesia',
            ],

            // ---------- Perbankan Syariah ----------
            [
                'slug' => 'bsi', 'nama' => 'PT Bank Syariah Indonesia (Persero) Tbk', 'singkatan' => 'BSI',
                'kategori' => 'perbankan',
                'peran' => 'Bank syariah BUMN terbesar di Indonesia, hasil penggabungan Bank Syariah Mandiri, BNI Syariah, dan BRI Syariah pada 2021.',
                'deskripsi' => 'BSI melayani tabungan, pembiayaan, dan layanan haji-umrah berbasis akad syariah, dengan aplikasi mobile banking BYOND by BSI. Produk tabungan hajinya, BSI Tabungan Haji Indonesia, berakad mudharabah dan bebas biaya administrasi bulanan.',
                'layanan' => ['BYOND by BSI (mobile banking)', 'BSI Tabungan Haji Indonesia & Haji Muda', 'BSI Griya (pembiayaan rumah)', 'Tabungan & deposito syariah', 'Layanan zakat, infak, sedekah, wakaf'],
                'url' => 'https://www.bankbsi.co.id',
                'sumber' => 'Situs resmi BSI (bankbsi.co.id)',
            ],
            [
                'slug' => 'bank-muamalat', 'nama' => 'PT Bank Muamalat Indonesia Tbk', 'singkatan' => 'Muamalat',
                'kategori' => 'perbankan',
                'peran' => 'Pelopor perbankan syariah di Indonesia, berdiri tahun 1991 sebagai bank pertama yang beroperasi berdasarkan prinsip syariah.',
                'deskripsi' => 'Bank Muamalat menyediakan tabungan, pembiayaan kepemilikan rumah, dan layanan digital Muamalat DIN dengan akad syariah.',
                'layanan' => ['Tabungan iB Hijrah', 'KPR iB Muamalat', 'Muamalat DIN (digital banking)'],
                'url' => 'https://www.bankmuamalat.co.id',
                'sumber' => 'Situs resmi Bank Muamalat & publikasi OJK',
            ],
            [
                'slug' => 'bca-syariah', 'nama' => 'PT Bank BCA Syariah', 'singkatan' => 'BCA Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah bagian dari grup BCA.',
                'deskripsi' => 'BCA Syariah menyediakan tabungan, deposito, dan pembiayaan kendaraan serta rumah berakad syariah.',
                'layanan' => ['Tahapan iB', 'Deposito iB', 'KKB iB & KPR iB BCA Syariah', 'BSya by BCA Syariah (mobile banking)'],
                // Situs www.bcasyariah.co.id memblokir sebagian browser
                // dengan 403 Forbidden (terbukti di HP pengunjung,
                // 30 Des 2026), jadi tautan diarahkan ke kanal resmi
                // aplikasi BSya yang terbuka di browser biasa.
                'url' => 'https://play.google.com/store/apps/details?id=id.co.bcasyariah.bsya',
                'url_label' => 'Kanal resmi',
                'url_catatan' => 'Situs resmi BCA Syariah beralamat di www.bcasyariah.co.id. Sebagian browser terhalang perlindungan situs tersebut (403 Forbidden), sehingga tombol di atas membuka kanal resmi aplikasi BSya by BCA Syariah.',
                'sumber' => 'Situs resmi BCA Syariah & publikasi OJK',
            ],
            [
                'slug' => 'bank-mega-syariah', 'nama' => 'PT Bank Mega Syariah', 'singkatan' => 'Mega Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah bagian dari grup CT Corp.',
                'deskripsi' => 'Bank Mega Syariah menyediakan tabungan, pembiayaan, dan kartu syariah (syariah card) sesuai fatwa DSN-MUI.',
                'layanan' => ['Tabungan Berkah Utama iB', 'Syariah Card', 'Pembiayaan Flexi Mitra'],
                'url' => 'https://www.megasyariah.co.id',
                'sumber' => 'Situs resmi Bank Mega Syariah & publikasi OJK',
            ],
            [
                'slug' => 'btpn-syariah', 'nama' => 'PT Bank BTPN Syariah Tbk', 'singkatan' => 'BTPN Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah yang fokus pada pemberdayaan segmen prasejahtera produktif, khususnya perempuan pelaku usaha mikro.',
                'deskripsi' => 'BTPN Syariah menyalurkan pembiayaan tepat syariah disertai pendampingan usaha bagi nasabah perempuan prasejahtera produktif.',
                'layanan' => ['Pembiayaan Tepat Syariah', 'Pendampingan usaha mikro perempuan', 'Tabungan & deposito syariah'],
                'url' => 'https://www.btpnsyariah.com',
                'sumber' => 'Situs resmi BTPN Syariah & publikasi OJK',
            ],
            [
                'slug' => 'bank-aladin-syariah', 'nama' => 'PT Bank Aladin Syariah Tbk', 'singkatan' => 'Aladin',
                'kategori' => 'perbankan',
                'peran' => 'Bank digital syariah pertama di Indonesia.',
                'deskripsi' => 'Bank Aladin Syariah beroperasi secara digital melalui aplikasi, dengan produk tabungan berakad wadiah dan mudharabah.',
                'layanan' => ['Ala Dompet (wadiah)', 'Ala Impian (tabungan berjangka)', 'Layanan perbankan digital syariah'],
                'url' => 'https://aladinbank.id',
                'sumber' => 'Situs resmi Bank Aladin Syariah & publikasi OJK',
            ],

            // ---------- BMT, Koperasi & Gadai ----------
            [
                'slug' => 'bmt-hasanah-ponorogo', 'nama' => 'KSPPS BMT Hasanah Ponorogo', 'singkatan' => 'BMT Hasanah',
                'kategori' => 'mikro',
                'peran' => 'Lembaga keuangan mikro syariah di Kabupaten Ponorogo untuk UMKM dan masyarakat, berbadan hukum koperasi sejak 4 April 2011.',
                'deskripsi' => 'KSPPS BMT Hasanah berkantor utama di Jabung, Kecamatan Mlarak, Kabupaten Ponorogo, dengan kantor cabang antara lain di Sambit, Sawoo, dan Bungkal. BMT Hasanah melayani simpanan dan pembiayaan berakad syariah serta berkolaborasi dengan Lazismu Jawa Timur dalam program BankZiska untuk melepaskan masyarakat kecil dari jerat riba.',
                'layanan' => ['Simpanan syariah', 'Pembiayaan murabahah, mudharabah, musyarakah', 'Pembiayaan modal kerja UMKM', 'Kolaborasi BankZiska bersama Lazismu Jatim'],
                'url' => 'https://bmthasanah.com',
                'sumber' => 'Dokumen kelembagaan & penelitian UIN Ponorogo tentang BMT Hasanah',
            ],
            [
                'slug' => 'pegadaian-syariah', 'nama' => 'Pegadaian Syariah', 'singkatan' => 'Pegadaian Syariah',
                'kategori' => 'mikro',
                'peran' => 'Unit bisnis syariah PT Pegadaian (Persero) untuk gadai dan pembiayaan berakad rahn, beroperasi sejak 2003.',
                'deskripsi' => 'Pegadaian Syariah memberikan solusi keuangan berbasis gadai (rahn) sesuai Fatwa DSN-MUI No. 25/DSN-MUI/III/2002 tentang Rahn, berizin dan diawasi OJK. Nasabah membayar biaya pemeliharaan (mu\'nah), bukan bunga.',
                'layanan' => ['Rahn (gadai emas & barang bergerak)', 'Arrum BPKB untuk UMKM', 'Arrum Haji (pembiayaan porsi haji)', 'Amanah (pembiayaan kendaraan)', 'Cicil Emas & Tabungan Emas'],
                'url' => 'https://pegadaian.co.id',
                'sumber' => 'Situs resmi Pegadaian (pegadaian.co.id)',
            ],

            // ---------- ZISWAF ----------
            [
                'slug' => 'baznas', 'nama' => 'Badan Amil Zakat Nasional', 'singkatan' => 'BAZNAS',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga pemerintah nonstruktural pengelola zakat nasional berdasarkan UU No. 23 Tahun 2011 tentang Pengelolaan Zakat.',
                'deskripsi' => 'BAZNAS dibentuk berdasarkan Keputusan Presiden RI No. 8 Tahun 2001, bertugas menghimpun dan menyalurkan zakat, infak, dan sedekah (ZIS) tingkat nasional serta mengoordinasikan BAZNAS provinsi/kabupaten-kota dan Lembaga Amil Zakat se-Indonesia. Penyaluran diarahkan ke delapan golongan mustahik melalui program pendidikan, kesehatan, ekonomi, kemanusiaan, dan dakwah.',
                'layanan' => ['Bayar zakat online (zakat mal, fitrah, penghasilan)', 'Kalkulator zakat resmi', 'Infak & sedekah', 'Program pemberdayaan mustahik'],
                'url' => 'https://baznas.go.id',
                'sumber' => 'Situs resmi BAZNAS (baznas.go.id)',
            ],
            [
                'slug' => 'dompet-dhuafa', 'nama' => 'Dompet Dhuafa', 'singkatan' => 'DD',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga filantropi Islam dan Lembaga Amil Zakat Nasional (LAZNAS) yang berdiri 2 Juli 1993.',
                'deskripsi' => 'Dompet Dhuafa mengelola dana zakat, infak, sedekah, dan wakaf (Ziswaf) untuk pemberdayaan umat melalui lima pilar program: kesehatan, pendidikan, ekonomi, sosial, serta dakwah dan budaya. Izin LAZNAS-nya dikukuhkan melalui SK Menteri Agama, terakhir KMA No. 527 Tahun 2021.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Program kesehatan (Layanan Kesehatan Cuma-Cuma, RST)', 'Program pendidikan & beasiswa', 'Pemberdayaan ekonomi & UMKM'],
                'url' => 'https://www.dompetdhuafa.org',
                'sumber' => 'Situs resmi Dompet Dhuafa',
            ],
            [
                'slug' => 'lazismu', 'nama' => 'Lembaga Amil Zakat, Infak, dan Sedekah Muhammadiyah', 'singkatan' => 'Lazismu',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga zakat tingkat nasional milik Persyarikatan Muhammadiyah, didirikan 2002 dan dikukuhkan sebagai LAZNAS.',
                'deskripsi' => 'Lazismu mengelola dana zakat, infak, sedekah, dan dana sosial keagamaan lainnya secara produktif untuk pemberdayaan masyarakat. Legalitasnya diperpanjang melalui SK Menteri Agama No. 90 Tahun 2022. Programnya mencakup enam pilar: pendidikan, kesehatan, ekonomi, sosial dakwah, kemanusiaan, dan lingkungan, termasuk BankZiska di Ponorogo bersama BMT Hasanah.',
                'layanan' => ['Zakat, infak, sedekah (ZISKA)', 'Beasiswa Mentari & Sang Surya', 'Pemberdayaan UMKM & BankZiska', 'Tanggap bencana bersama MDMC'],
                'url' => 'https://lazismu.org',
                'sumber' => 'Situs resmi Lazismu & SK Menteri Agama',
            ],
            [
                'slug' => 'bwi', 'nama' => 'Badan Wakaf Indonesia', 'singkatan' => 'BWI',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga negara independen pengembang perwakafan Indonesia berdasarkan UU No. 41 Tahun 2004 tentang Wakaf.',
                'deskripsi' => 'BWI membina nazhir agar aset wakaf dikelola produktif dan memberi manfaat sosial, pemberdayaan ekonomi, dan pembangunan infrastruktur publik. BWI menggerakkan Gerakan Indonesia Berwakaf dan wakaf uang melalui Lembaga Keuangan Syariah Penerima Wakaf Uang (LKS-PWU).',
                'layanan' => ['Gerakan Indonesia Berwakaf', 'Wakaf uang & wakaf produktif', 'Pembinaan & sertifikasi nazhir', 'E-Service kenazhiran'],
                'url' => 'https://www.bwi.go.id',
                'sumber' => 'Situs resmi BWI (bwi.go.id)',
            ],

            // ---------- Halal ----------
            [
                'slug' => 'bpjph', 'nama' => 'Badan Penyelenggara Jaminan Produk Halal', 'singkatan' => 'BPJPH',
                'kategori' => 'halal',
                'peran' => 'Badan pemerintah penyelenggara jaminan produk halal: menerbitkan sertifikat halal dan menetapkan label Halal Indonesia.',
                'deskripsi' => 'BPJPH menerbitkan dan meregistrasi sertifikat halal berdasarkan fatwa halal MUI, serta menyediakan layanan Cek Produk Halal untuk masyarakat berdasarkan nama produk, pelaku usaha, atau nomor sertifikat. Pendaftaran sertifikasi halal pelaku usaha dilakukan melalui ptsp.halal.go.id, termasuk jalur pernyataan mandiri (self declare) untuk usaha mikro dan kecil.',
                'layanan' => ['Cek Produk Halal', 'Pendaftaran sertifikasi halal (PTSP Halal)', 'Sertifikasi halal gratis (SEHATI) untuk UMK', 'Pengaduan jaminan produk halal'],
                'url' => 'https://bpjph.halal.go.id',
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'slug' => 'lppom-mui', 'nama' => 'LPPOM MUI', 'singkatan' => 'LPPOM',
                'kategori' => 'halal',
                'peran' => 'Lembaga Pemeriksa Halal (LPH) yang memeriksa kehalalan produk dari sisi ilmiah sebagai dasar fatwa halal MUI.',
                'deskripsi' => 'LPPOM MUI adalah lembaga semi otonom MUI yang mengkaji kehalalan pangan, obat, kosmetika, dan barang gunaan dari perspektif sains dan teknologi. Hasil pemeriksaannya dilaporkan ke sidang Komisi Fatwa MUI untuk penetapan status hukum produk, sesuai UU No. 33 Tahun 2014 dan KMA No. 982 Tahun 2019.',
                'layanan' => ['Pemeriksaan/audit halal produk', 'Pelatihan auditor halal & penyelia halal', 'Konsultasi sertifikasi halal'],
                'url' => 'https://halalmui.org',
                'sumber' => 'Situs resmi LPPOM MUI (halalmui.org)',
            ],

            // ---------- Pasar Modal ----------
            [
                'slug' => 'idx-islamic', 'nama' => 'Bursa Efek Indonesia — IDX Islamic', 'singkatan' => 'IDX Islamic',
                'kategori' => 'pasar-modal',
                'peran' => 'Penyelenggara pasar modal syariah: indeks saham syariah, sukuk, dan reksa dana syariah.',
                'deskripsi' => 'BEI menerbitkan Indeks Saham Syariah Indonesia (ISSI, diluncurkan 12 Mei 2011) berisi seluruh saham syariah dalam Daftar Efek Syariah OJK, Jakarta Islamic Index (JII, 3 Juli 2000) berisi 30 saham syariah paling likuid, dan JII70 berisi 70 saham syariah. Konstituen ditinjau dua kali setahun mengikuti jadwal review DES OJK.',
                'layanan' => ['Indeks ISSI, JII, JII70', 'Saham syariah (Daftar Efek Syariah)', 'Sukuk & reksa dana syariah', 'Edukasi pasar modal syariah'],
                'url' => 'https://idxislamic.idx.co.id',
                'sumber' => 'Situs resmi BEI / IDX Islamic',
            ],

            // ---------- Fintech ----------
            [
                'slug' => 'ammana', 'nama' => 'PT Ammana Fintek Syariah', 'singkatan' => 'Ammana',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 13 Desember 2019, fokus pendanaan UMKM melalui mitra BMT/koperasi syariah.',
                'deskripsi' => 'Ammana adalah pelopor fintech syariah terdaftar di OJK untuk pendanaan UMKM dengan prinsip syariah, bekerja sama dengan mitra BMT dan koperasi syariah di berbagai daerah.',
                'layanan' => ['Pendanaan UMKM syariah', 'Kemitraan BMT/koperasi syariah'],
                'url' => 'https://ammana.id',
                'sumber' => 'Direktori penyelenggara fintech OJK',
            ],
            [
                'slug' => 'alami', 'nama' => 'PT Alami Fintek Sharia', 'singkatan' => 'ALAMI',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 27 Mei 2020.',
                'deskripsi' => 'ALAMI menyediakan layanan pendanaan berbasis teknologi informasi dengan prinsip syariah, diawasi OJK dan mengacu pada fatwa DSN-MUI.',
                'layanan' => ['Pendanaan usaha syariah (P2P)', 'Layanan pendanaan digital syariah'],
                'url' => 'https://alamisharia.co.id',
                'sumber' => 'Direktori penyelenggara fintech OJK',
            ],
            [
                'slug' => 'ethis', 'nama' => 'PT Ethis Fintek Indonesia', 'singkatan' => 'ETHIS',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 17 September 2021.',
                'deskripsi' => 'ETHIS menghadirkan alternatif pendanaan proyek dan usaha dengan skema syariah melalui platform digital.',
                'layanan' => ['Pendanaan proyek syariah', 'Investasi pendanaan syariah'],
                'url' => 'https://ethis.co.id',
                'sumber' => 'Direktori penyelenggara fintech OJK',
            ],

            // ---------- Asuransi ----------
            [
                'slug' => 'takaful-keluarga', 'nama' => 'PT Asuransi Takaful Keluarga', 'singkatan' => 'Takaful Keluarga',
                'kategori' => 'asuransi',
                'peran' => 'Pelopor asuransi jiwa syariah di Indonesia, beroperasi sejak 1994, berizin dan diawasi OJK.',
                'deskripsi' => 'Takaful Keluarga mengelola risiko dengan prinsip tolong-menolong (tabarru\') dan berbagi risiko antar peserta, di bawah pengawasan Dewan Pengawas Syariah sesuai fatwa DSN-MUI. Produknya meliputi perlindungan jiwa, kesehatan, perencanaan pendidikan, dan hari tua.',
                'layanan' => ['Takaful Al-Khairat (jiwa berjangka)', 'Takaful Dana Pendidikan', 'Takaful Falah Saving & Proteksi', 'Asuransi kumpulan/korporat'],
                'url' => 'https://takaful.co.id',
                'sumber' => 'Situs resmi Takaful Keluarga',
            ],

            // ---------- Haji ----------
            [
                'slug' => 'bpkh', 'nama' => 'Badan Pengelola Keuangan Haji', 'singkatan' => 'BPKH',
                'kategori' => 'haji',
                'peran' => 'Badan hukum publik pengelola keuangan haji berdasarkan UU No. 34 Tahun 2014 tentang Pengelolaan Keuangan Haji.',
                'deskripsi' => 'BPKH mengelola penerimaan, pengembangan, pengeluaran, dan pertanggungjawaban keuangan haji, termasuk dana setoran awal jemaah, dengan prinsip syariah, kehati-hatian, keamanan, dan nilai manfaat. Hasil pengelolaannya mendukung penyelenggaraan ibadah haji dan program kemaslahatan umat.',
                'layanan' => ['Pengelolaan dana haji & nilai manfaat', 'Program kemaslahatan umat (Dana Abadi Umat)', 'Transparansi laporan keuangan haji'],
                'url' => 'https://www.bpkh.go.id',
                'sumber' => 'Situs resmi BPKH (bpkh.go.id)',
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $lembaga) {
            if ($lembaga['slug'] === $slug) {
                return $lembaga;
            }
        }
        return null;
    }

    public static function byKategori(array $kategori): array
    {
        return array_values(array_filter(self::all(), fn ($l) => in_array($l['kategori'], $kategori, true)));
    }

    /** Fatwa DSN-MUI nyata yang menjadi rujukan akad. */
    public static function fatwa(): array
    {
        return [
            ['nomor' => '01/DSN-MUI/IV/2000', 'tentang' => 'Giro'],
            ['nomor' => '02/DSN-MUI/IV/2000', 'tentang' => 'Tabungan'],
            ['nomor' => '03/DSN-MUI/IV/2000', 'tentang' => 'Deposito'],
            ['nomor' => '04/DSN-MUI/IV/2000', 'tentang' => 'Murabahah'],
            ['nomor' => '05/DSN-MUI/IV/2000', 'tentang' => 'Jual Beli Salam'],
            ['nomor' => '06/DSN-MUI/IV/2000', 'tentang' => 'Jual Beli Istishna'],
            ['nomor' => '07/DSN-MUI/IV/2000', 'tentang' => 'Pembiayaan Mudharabah (Qiradh)'],
            ['nomor' => '08/DSN-MUI/IV/2000', 'tentang' => 'Pembiayaan Musyarakah'],
            ['nomor' => '09/DSN-MUI/IV/2000', 'tentang' => 'Pembiayaan Ijarah'],
            ['nomor' => '10/DSN-MUI/IV/2000', 'tentang' => 'Wakalah'],
            ['nomor' => '19/DSN-MUI/IV/2001', 'tentang' => 'Al-Qardh'],
            ['nomor' => '20/DSN-MUI/IV/2001', 'tentang' => 'Pedoman Pelaksanaan Investasi untuk Reksadana Syariah'],
            ['nomor' => '25/DSN-MUI/III/2002', 'tentang' => 'Rahn (Gadai Syariah)'],
            ['nomor' => '40/DSN-MUI/X/2003', 'tentang' => 'Pasar Modal dan Pedoman Umum Penerapan Prinsip Syariah di Bidang Pasar Modal'],
        ];
    }
}
