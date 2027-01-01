<?php

namespace App\Data;

/**
 * Direktori lembaga nyata ekosistem ekonomi syariah Indonesia.
 *
 * Hanya fakta yang dapat diverifikasi dari sumber resmi/terpercaya yang
 * dicantumkan: nama resmi, peran, layanan/produk nyata, dan tautan resmi.
 * Statistik, angka penggalangan, dan progres program TIDAK ditampilkan
 * karena berubah-ubah dan harus dicek langsung di situs resmi lembaga.
 * Data diperiksa pada 1 Januari 2027 dan ditinjau manual berkala;
 * tanggal pemeriksaan terakhir tercantum per lembaga ('diperiksa').
 * Logo resmi tiap lembaga ada di LogoLembaga (URL dari domain resmi
 * lembaga, terverifikasi hidup); lembaga tanpa logo terverifikasi
 * ditampilkan dengan monogram. Harga emas dan tanggal yang berubah
 * setiap hari ada di Harian (diperbarui otomatis harian).
 */
class Lembaga
{
    public const TANGGAL_AKSES = '1 Januari 2027';

    public const KATEGORI = [
        'regulator' => 'Regulator & Fatwa',
        'perbankan' => 'Perbankan Syariah',
        'mikro' => 'BMT, BPRS, Koperasi & Gadai Syariah',
        'ziswaf' => 'Zakat, Wakaf & Dana Sosial',
        'halal' => 'Jaminan Produk Halal',
        'pasar-modal' => 'Pasar Modal Syariah',
        'fintech' => 'Fintech Syariah',
        'asuransi' => 'Asuransi Syariah',
        'pembiayaan' => 'Pembiayaan Syariah',
        'haji' => 'Keuangan Haji',
    ];

    public static function all(): array
    {
        $logo = LogoData::all();
        $gelap = ['bank-indonesia', 'pegadaian-syariah'];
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
                'slug' => 'idx-islamic', 'nama' => 'Bursa Efek Indonesia, IDX Islamic', 'singkatan' => 'IDX Islamic',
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
            // ---------- Perbankan Syariah (tambahan 31 Des 2026) ----------
            [
                'slug' => 'bank-aceh-syariah', 'nama' => 'PT Bank Aceh Syariah', 'singkatan' => 'Bank Aceh Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank pembangunan daerah Aceh yang berkonversi penuh menjadi bank umum syariah pada 2016.',
                'deskripsi' => 'Bank Aceh Syariah adalah bank milik pemerintah daerah Aceh yang seluruh kegiatan usahanya berdasarkan prinsip syariah, sejalan dengan Qanun Aceh tentang Lembaga Keuangan Syariah. Layanannya meliputi tabungan, giro, deposito, dan pembiayaan syariah bagi masyarakat dan pemerintah daerah Aceh.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Layanan kas daerah Aceh'],
                'url' => 'https://bankaceh.co.id',
                'sumber' => 'Situs resmi Bank Aceh Syariah & direktori perbankan OJK',
            ],
            [
                'slug' => 'bank-ntb-syariah', 'nama' => 'PT Bank NTB Syariah', 'singkatan' => 'Bank NTB Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank pembangunan daerah Nusa Tenggara Barat yang berkonversi menjadi bank umum syariah pada 2018.',
                'deskripsi' => 'Bank NTB Syariah melayani tabungan, pembiayaan, dan layanan digital berakad syariah bagi masyarakat Nusa Tenggara Barat, termasuk aplikasi mobile banking Rimo by Bank NTB Syariah.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Rimo by Bank NTB Syariah (mobile banking)'],
                'url' => 'https://bankntbsyariah.co.id',
                'sumber' => 'Situs resmi Bank NTB Syariah & direktori perbankan OJK',
            ],
            [
                'slug' => 'bank-riau-kepri-syariah', 'nama' => 'PT Bank Riau Kepri Syariah (Perseroda)', 'singkatan' => 'BRK Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank pembangunan daerah Riau dan Kepulauan Riau yang berkonversi menjadi bank umum syariah pada 2022.',
                'deskripsi' => 'BRK Syariah adalah bank milik pemerintah Provinsi Riau dan Kepulauan Riau yang beroperasi penuh dengan prinsip syariah, melayani tabungan, pembiayaan, dan layanan pemerintah daerah.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan syariah', 'Layanan kas daerah Riau & Kepri'],
                'url' => 'https://www.brksyariah.co.id',
                'sumber' => 'Situs resmi BRK Syariah & direktori perbankan OJK',
            ],
            [
                'slug' => 'bjb-syariah', 'nama' => 'PT Bank Jabar Banten Syariah', 'singkatan' => 'BJB Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah anak usaha Bank BJB, melayani Jawa Barat dan Banten.',
                'deskripsi' => 'BJB Syariah berawal dari unit usaha syariah Bank BJB dan menjadi bank umum syariah tersendiri. Produknya meliputi tabungan, deposito, dan pembiayaan kepemilikan rumah serta kendaraan berakad syariah.',
                'layanan' => ['Tabungan & deposito syariah', 'KPR & pembiayaan kendaraan syariah', 'Pembiayaan UMKM syariah'],
                'url' => 'https://www.bjbsyariah.co.id',
                'sumber' => 'Situs resmi BJB Syariah & direktori perbankan OJK',
            ],
            [
                'slug' => 'bank-panin-dubai-syariah', 'nama' => 'PT Bank Panin Dubai Syariah Tbk', 'singkatan' => 'Panin Dubai Syariah',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah bagian dari Panin Group dengan pemegang saham Dubai Islamic Bank, beroperasi sejak 2009.',
                'deskripsi' => 'Bank Panin Dubai Syariah menyediakan produk simpanan dan pembiayaan berakad syariah untuk nasabah ritel dan komersial, termasuk pembiayaan modal kerja dan investasi bagi usaha.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan komersial syariah', 'Pembiayaan ritel syariah'],
                'url' => 'https://paninbanksyariah.co.id',
                'sumber' => 'Situs resmi Bank Panin Dubai Syariah & direktori perbankan OJK',
            ],
            [
                'slug' => 'bank-syariah-nasional', 'nama' => 'PT Bank Syariah Nasional', 'singkatan' => 'BSN',
                'kategori' => 'perbankan',
                'peran' => 'Bank umum syariah hasil pemisahan unit usaha syariah BTN yang bergabung dengan Bank Victoria Syariah, resmi beroperasi 22 Desember 2025.',
                'deskripsi' => 'BSN adalah bank umum syariah anak usaha BTN dengan fokus pembiayaan perumahan syariah dan keuangan keluarga. Pengalihan hak dan kewajiban BTN Syariah kepada BSN efektif 22 Desember 2025 sesuai ketentuan regulator, dan layanan nasabah berlanjut tanpa perubahan administrasi.',
                'layanan' => ['Pembiayaan perumahan syariah', 'Tabungan & deposito syariah', 'Layanan digital perbankan syariah'],
                'url' => 'https://bankbsn.co.id',
                'sumber' => 'Situs resmi Bank Syariah Nasional (bankbsn.co.id)',
            ],

            // ---------- BPRS & BMT (tambahan) ----------
            [
                'slug' => 'bprs-hik', 'nama' => 'PT BPR Syariah Harta Insan Karimah', 'singkatan' => 'BPRS HIK',
                'kategori' => 'mikro',
                'peran' => 'Bank Pembiayaan Rakyat Syariah (BPRS) yang melayani simpanan dan pembiayaan syariah segmen mikro dan ritel, berizin dan diawasi OJK.',
                'deskripsi' => 'BPRS Harta Insan Karimah adalah bank pembiayaan rakyat syariah yang menghimpun tabungan dan deposito syariah serta menyalurkan pembiayaan bagi usaha mikro, kecil, dan masyarakat. BPRS HIK juga berperan sebagai Lembaga Keuangan Syariah Penerima Wakaf Uang (LKS-PWU) untuk wakaf uang.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan mikro & ritel syariah', 'Wakaf uang (LKS-PWU)'],
                'url' => 'https://bprshik.co.id',
                'sumber' => 'Situs resmi BPRS Harta Insan Karimah',
            ],
            [
                'slug' => 'bprs-amanah-ummah', 'nama' => 'PT BPRS Amanah Ummah', 'singkatan' => 'BPRS Amanah Ummah',
                'kategori' => 'mikro',
                'peran' => 'Bank Pembiayaan Rakyat Syariah di Kabupaten Bogor yang fokus menumbuhkan ekonomi masyarakat dan UMKM berdasar syariah.',
                'deskripsi' => 'BPRS Amanah Ummah adalah bank syariah pertama yang didirikan di Kabupaten Bogor, berkantor di Leuwiliang. Layanannya meliputi tabungan, deposito, dan pembiayaan syariah bagi UMKM dan masyarakat sekitar.',
                'layanan' => ['Tabungan & deposito syariah', 'Pembiayaan UMKM syariah'],
                'url' => 'https://www.amanahummah.co.id',
                'sumber' => 'Situs resmi BPRS Amanah Ummah',
            ],
            [
                'slug' => 'bmt-ugt-nusantara', 'nama' => 'KSPPS BMT UGT Nusantara', 'singkatan' => 'BMT UGT Nusantara',
                'kategori' => 'mikro',
                'peran' => 'Koperasi simpan pinjam dan pembiayaan syariah berskala nasional yang lahir dari lingkungan Pondok Pesantren Sidogiri, beroperasi sejak 2000.',
                'deskripsi' => 'BMT UGT Nusantara berawal sebagai Koperasi BMT UGT Sidogiri dan berubah nama pada Desember 2020. Jaringan kantornya tersebar di berbagai provinsi, melayani simpanan dan pembiayaan syariah bagi anggota dan pelaku usaha kecil dengan pendekatan jemput bola.',
                'layanan' => ['Simpanan syariah anggota', 'Pembiayaan usaha mikro syariah', 'Layanan jemput bola'],
                'url' => 'https://bmtugtnusantara.co.id',
                'sumber' => 'Situs resmi BMT UGT Nusantara',
            ],
            [
                'slug' => 'bmt-tumang', 'nama' => 'KSPPS BMT Tumang', 'singkatan' => 'BMT Tumang',
                'kategori' => 'mikro',
                'peran' => 'Koperasi simpan pinjam dan pembiayaan syariah berbadan hukum nasional dari Cepogo, Boyolali, berdiri sejak 1998.',
                'deskripsi' => 'BMT Tumang tumbuh dari sentra perajin logam Desa Tumang, Cepogo, Boyolali, menjadi salah satu koperasi syariah besar dengan kantor layanan di Jawa Tengah, DI Yogyakarta, dan Jawa Timur. Selain simpan pinjam dan pembiayaan UMKM, BMT Tumang menjalankan fungsi sosial melalui baitul maal dan LAZNAS.',
                'layanan' => ['Simpanan syariah anggota', 'Pembiayaan UMKM syariah', 'Baitul maal: zakat, infak, sedekah'],
                'url' => 'https://www.bmttumang.com',
                'sumber' => 'Situs resmi BMT Tumang & publikasi Kementerian Koperasi',
            ],

            // ---------- Asuransi Syariah (tambahan) ----------
            [
                'slug' => 'takaful-umum', 'nama' => 'PT Asuransi Takaful Umum', 'singkatan' => 'Takaful Umum',
                'kategori' => 'asuransi',
                'peran' => 'Perusahaan asuransi umum syariah pertama di Indonesia, berdiri sejak 1995, berizin dan diawasi OJK.',
                'deskripsi' => 'Takaful Umum mengelola perlindungan risiko kerugian dengan prinsip tolong-menolong (tabarru\') antar peserta, di bawah pengawasan Dewan Pengawas Syariah. Produknya meliputi asuransi kendaraan, kebakaran, pengangkutan, dan risiko usaha.',
                'layanan' => ['Asuransi kendaraan syariah', 'Asuransi kebakaran & harta benda syariah', 'Asuransi pengangkutan syariah'],
                'url' => 'https://takafulumum.co.id',
                'sumber' => 'Situs resmi Takaful Umum & direktori asuransi OJK',
            ],
            [
                'slug' => 'askrida-syariah', 'nama' => 'PT Asuransi Askrida Syariah', 'singkatan' => 'Askrida Syariah',
                'kategori' => 'asuransi',
                'peran' => 'Perusahaan asuransi umum syariah hasil spin-off unit syariah Asuransi Bangun Askrida, berizin dan diawasi OJK.',
                'deskripsi' => 'Askrida Syariah menyediakan perlindungan asuransi kerugian berprinsip syariah, antara lain asuransi kebakaran, kendaraan, mesin, alat berat, perjalanan, dan kesehatan kumpulan (Syifa\' Askrida).',
                'layanan' => ['Asuransi kebakaran & kendaraan syariah', 'Asuransi perjalanan syariah', 'Syifa\' Askrida (kesehatan kumpulan)'],
                'url' => 'https://www.askridasyariah.co.id',
                'sumber' => 'Situs resmi Askrida Syariah & pengumuman spin-off OJK',
            ],

            // ---------- Pasar Modal: Sekuritas SOTS (tambahan) ----------
            [
                'slug' => 'indo-premier-sekuritas', 'nama' => 'PT Indo Premier Sekuritas', 'singkatan' => 'Indo Premier',
                'kategori' => 'pasar-modal',
                'peran' => 'Anggota Bursa penyedia Shariah Online Trading System (SOTS) IPOT Syariah tersertifikasi DSN-MUI sejak 2011.',
                'deskripsi' => 'Indo Premier Sekuritas menyediakan layanan transaksi saham syariah daring melalui IPOT Syariah, yang membatasi transaksi hanya pada saham dalam Daftar Efek Syariah dan sesuai fatwa DSN-MUI tentang perdagangan efek syariah. Rekening dana nasabah ditempatkan pada bank syariah.',
                'layanan' => ['IPOT Syariah (SOTS)', 'Reksa dana syariah', 'Sukuk & obligasi syariah'],
                'url' => 'https://www.indopremier.com',
                'sumber' => 'Daftar Anggota Bursa SOTS IDX Islamic',
            ],
            [
                'slug' => 'bni-sekuritas', 'nama' => 'PT BNI Sekuritas', 'singkatan' => 'BNI Sekuritas',
                'kategori' => 'pasar-modal',
                'peran' => 'Anggota Bursa penyedia SOTS BIONS Syariah tersertifikasi DSN-MUI sejak 2012.',
                'deskripsi' => 'BNI Sekuritas menyediakan layanan transaksi saham syariah melalui BIONS Syariah sesuai prinsip syariah di pasar modal, serta layanan investasi reksa dana dan sukuk.',
                'layanan' => ['BIONS Syariah (SOTS)', 'Reksa dana syariah', 'Sukuk ritel'],
                'url' => 'https://www.bnisekuritas.co.id',
                'sumber' => 'Daftar Anggota Bursa SOTS IDX Islamic',
            ],

            // ---------- Fintech & SCF Syariah (tambahan) ----------
            [
                'slug' => 'qazwa', 'nama' => 'PT Qazwa Mitra Hasanah', 'singkatan' => 'Qazwa',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 24 Agustus 2021.',
                'deskripsi' => 'Qazwa menyediakan layanan pendanaan bersama berbasis teknologi informasi dengan prinsip syariah, berorientasi pada pendanaan produktif dan pemberdayaan usaha, diawasi OJK dan mengacu pada fatwa DSN-MUI.',
                'layanan' => ['Pendanaan produktif syariah (P2P)', 'Pendanaan UMKM syariah'],
                'url' => 'https://qazwa.id',
                'sumber' => 'Direktori penyelenggara fintech OJK',
            ],
            [
                'slug' => 'papitupi-syariah', 'nama' => 'PT Piranti Alphabet Perkasa', 'singkatan' => 'PAPITUPI Syariah',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 8 September 2021.',
                'deskripsi' => 'PAPITUPI Syariah menyediakan layanan pendanaan berbasis teknologi informasi dengan prinsip syariah untuk kebutuhan usaha dan masyarakat, berizin dan diawasi OJK.',
                'layanan' => ['Pendanaan syariah (P2P)', 'Pembiayaan usaha syariah'],
                'url' => 'https://papitupisyariah.com',
                'sumber' => 'Direktori penyelenggara fintech OJK',
            ],
            [
                'slug' => 'duha-syariah', 'nama' => 'PT Duha Madani Syariah', 'singkatan' => 'Duha Syariah',
                'kategori' => 'fintech',
                'peran' => 'Fintech peer-to-peer financing syariah berizin OJK sejak 21 April 2021.',
                'deskripsi' => 'Duha Syariah menyediakan layanan pendanaan bersama berbasis teknologi informasi dengan prinsip syariah, diawasi OJK dan mengacu pada fatwa DSN-MUI tentang layanan pembiayaan berbasis teknologi informasi berdasarkan prinsip syariah.',
                'layanan' => ['Pendanaan syariah (P2P)', 'Pembiayaan usaha syariah'],
                'url' => 'https://duhasyariah.com',
                'sumber' => 'Direktori penyelenggara fintech OJK',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'lbs-urun-dana', 'nama' => 'PT LBS Urun Dana', 'singkatan' => 'LBS Urun Dana',
                'kategori' => 'fintech',
                'peran' => 'Penyelenggara securities crowdfunding (SCF) syariah berizin OJK dengan pengawasan Dewan Pengawas Syariah DSN-MUI.',
                'deskripsi' => 'LBS Urun Dana memfasilitasi penawaran efek syariah, terutama sukuk, oleh UMKM dan usaha sebagai penerbit kepada pemodal melalui layanan urun dana berbasis teknologi informasi, sesuai POJK tentang securities crowdfunding dan Fatwa DSN-MUI No. 140/DSN-MUI/VIII/2021.',
                'layanan' => ['Securities crowdfunding syariah', 'Penawaran sukuk UMKM', 'Investasi efek syariah urun dana'],
                'url' => 'https://lbsurundana.com',
                'sumber' => 'Publikasi OJK & kajian SCF syariah KNEKS',
                'diperiksa' => '31 Desember 2026',
            ],
            [
                'slug' => 'bizhare', 'nama' => 'PT Investasi Digital Nusantara', 'singkatan' => 'Bizhare',
                'kategori' => 'fintech',
                'peran' => 'Penyelenggara securities crowdfunding berizin OJK yang menerbitkan efek termasuk sukuk bagi UMKM.',
                'deskripsi' => 'Bizhare memfasilitasi urun dana efek oleh UMKM dan bisnis sebagai penerbit kepada pemodal melalui platform digital, termasuk penerbitan sukuk sebagai instrumen syariah, sesuai POJK tentang penawaran efek melalui layanan urun dana.',
                'layanan' => ['Securities crowdfunding UMKM', 'Penerbitan sukuk urun dana', 'Investasi bisnis urun dana'],
                'url' => 'https://www.bizhare.id',
                'sumber' => 'Publikasi OJK tentang penyelenggara SCF',
            ],

            // ---------- Zakat Nasional (tambahan) ----------
            [
                'slug' => 'rumah-zakat', 'nama' => 'LAZ Rumah Zakat Indonesia', 'singkatan' => 'Rumah Zakat',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga Amil Zakat skala nasional berizin Kementerian Agama.',
                'deskripsi' => 'Rumah Zakat mengelola zakat, infak, sedekah, dan wakaf untuk program pemberdayaan desa, pendidikan, kesehatan, ekonomi, dan kemanusiaan di berbagai wilayah Indonesia.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Desa Berdaya', 'Program pendidikan & kesehatan'],
                'url' => 'https://www.rumahzakat.org',
                'sumber' => 'Daftar LAZ skala nasional berizin Kementerian Agama & situs resmi Rumah Zakat',
            ],
            [
                'slug' => 'dt-peduli', 'nama' => 'LAZ Daarut Tauhid Peduli', 'singkatan' => 'DT Peduli',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga Amil Zakat skala nasional berizin Kementerian Agama, bagian dari Daarut Tauhid.',
                'deskripsi' => 'DT Peduli mengelola zakat, infak, sedekah, dan wakaf untuk program dakwah, pendidikan, ekonomi, kesehatan, dan kemanusiaan.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Program kemanusiaan & bencana', 'Pemberdayaan ekonomi umat'],
                'url' => 'https://dtpeduli.org',
                'sumber' => 'Daftar LAZ skala nasional berizin Kementerian Agama & situs resmi DT Peduli',
            ],
            [
                'slug' => 'nurul-hayat', 'nama' => 'LAZ Nurul Hayat', 'singkatan' => 'Nurul Hayat',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga Amil Zakat skala nasional berizin Kementerian Agama.',
                'deskripsi' => 'Nurul Hayat mengelola zakat, infak, sedekah, dan wakaf untuk program pendidikan anak yatim dan dhuafa, kesehatan, dakwah, serta pemberdayaan ekonomi, termasuk layanan aqiqah.',
                'layanan' => ['Zakat, infak, sedekah, wakaf', 'Beasiswa & pesantren yatim', 'Layanan aqiqah'],
                'url' => 'https://nurulhayat.org',
                'sumber' => 'Daftar LAZ skala nasional berizin Kementerian Agama & situs resmi Nurul Hayat',
            ],
            [
                'slug' => 'izi', 'nama' => 'LAZ Inisiatif Zakat Indonesia', 'singkatan' => 'IZI',
                'kategori' => 'ziswaf',
                'peran' => 'Lembaga Amil Zakat skala nasional berizin Kementerian Agama.',
                'deskripsi' => 'Inisiatif Zakat Indonesia mengelola zakat, infak, dan sedekah untuk program pendidikan, kesehatan, ekonomi, dakwah, dan kemanusiaan bagi mustahik di berbagai daerah.',
                'layanan' => ['Zakat, infak, sedekah', 'Program pendidikan & kesehatan', 'Pemberdayaan ekonomi mustahik'],
                'url' => 'https://izi.or.id',
                'sumber' => 'Daftar LAZ skala nasional berizin Kementerian Agama & situs resmi IZI',
            ],

            // ---------- Pembiayaan Syariah (kategori baru) ----------
            [
                'slug' => 'adira-finance-syariah', 'nama' => 'Adira Finance Syariah', 'singkatan' => 'Adira Syariah',
                'kategori' => 'pembiayaan',
                'peran' => 'Unit usaha syariah PT Adira Dinamika Multi Finance Tbk, perusahaan pembiayaan berizin dan diawasi OJK, menyediakan pembiayaan syariah sejak 2012.',
                'deskripsi' => 'Adira Finance Syariah menyediakan pembiayaan otomotif dan multiguna dengan akad murabahah, pembiayaan multiguna dengan akad bai\' wal istijar, serta pembiayaan perjalanan ibadah umrah dan haji khusus dengan akad ijarah multijasa.',
                'layanan' => ['Pembiayaan otomotif syariah (murabahah)', 'Pembiayaan multiguna syariah', 'Pembiayaan umrah & haji khusus'],
                'url' => 'https://www.adira.co.id/syariah',
                'sumber' => 'Situs resmi Adira Finance',
            ],
            [
                'slug' => 'bfi-finance-syariah', 'nama' => 'BFI Finance Syariah', 'singkatan' => 'BFI Syariah',
                'kategori' => 'pembiayaan',
                'peran' => 'Unit Usaha Syariah PT BFI Finance Indonesia Tbk, berizin dan diawasi OJK serta Dewan Pengawas Syariah, dibentuk pada 2018.',
                'deskripsi' => 'BFI Finance Syariah menyediakan pembiayaan mobil bekas, multiguna, dan multijasa secara syariah, termasuk pembiayaan modal umrah. Angsuran ditetapkan sejak akad dan produk syariahnya dinyatakan tanpa denda keterlambatan.',
                'layanan' => ['Pembiayaan mobil bekas syariah', 'Pembiayaan multiguna syariah', 'Pembiayaan umrah syariah'],
                'url' => 'https://www.bfi.co.id/en/product/sharia/sharia-multifinancing',
                'sumber' => 'Situs resmi BFI Finance',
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
