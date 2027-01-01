<?php

namespace App\Data;

/**
 * Radar Syariah: fatwa DSN-MUI terbaru dan info sertifikasi halal BPJPH.
 *
 * Hanya item yang terverifikasi dari sumber resmi (mui.or.id,
 * dsnmui.or.id, ojk.go.id, bpjph.halal.go.id) yang dicantumkan, lengkap
 * dengan tanggal dan tautan sumbernya agar pengunjung dapat memeriksa
 * langsung. Data diperiksa pada 1 Januari 2027 dan ditinjau manual
 * berkala; angka dan kebijakan dapat berubah mengikuti sumber resmi.
 *
 * Setiap item juga memuat tanggal_iso (untuk pengurutan arsip;
 * item yang tanggal resminya hanya menyebut bulan memakai awal
 * bulan tersebut) dan materi (slug materi edukasi terkait pada
 * MateriEdukasi, untuk tautan pendalaman).
 */
class RadarInfo
{
    public const TANGGAL_AKSES = '1 Januari 2027';

    public static function all(): array
    {
        return [
            'fatwa' => self::fatwaTerbaru(),
            'halal' => self::halalTerbaru(),
        ];
    }

    /** Fatwa DSN-MUI paling baru yang terverifikasi, urut terbaru dulu. */
    public static function fatwaTerbaru(): array
    {
        return [
            [
                'nomor' => '170/DSN-MUI/XII/2026',
                'judul' => 'Aset Kripto Terdukung',
                'tanggal' => '14 Desember 2026',
                'tanggal_iso' => '2026-12-14',
                'ringkasan' => 'Fatwa ke-170 DSN-MUI yang disetujui dalam Rapat Pleno ke-62 di Bogor ini menjadi pedoman syariah bagi OJK dan industri untuk aset kripto yang didukung komoditas (sil\'ah) halal atau surat berharga syariah. Jenis aset kripto lain seperti stablecoin dan Bitcoin belum termasuk dan akan dikaji tersendiri.',
                'url' => 'https://mui.or.id/baca/berita/fatwa-aset-kripto-terdukung-jadi-pedoman-regulator',
                'materi' => ['pasar-modal-syariah', 'larangan-riba-gharar-maysir', 'fintech-syariah'],
                'sumber' => 'Situs resmi MUI (mui.or.id), 15 Desember 2026',
            ],
            [
                'nomor' => '169/DSN-MUI/IX/2026',
                'judul' => 'Efek Beragun Aset Syariah Berbentuk Surat Partisipasi (EBAS-SP) dengan Mekanisme Penerbitan Surat Berharga Syariah',
                'tanggal' => '29 September 2026',
                'tanggal_iso' => '2026-09-29',
                'ringkasan' => 'Fatwa ini memberi landasan syariah bagi penerbitan EBAS-SP melalui mekanisme surat berharga syariah, termasuk untuk pembiayaan perumahan syariah. Fatwa ditetapkan dalam Rapat Pleno DSN-MUI pada 29 September 2026.',
                'url' => 'https://mui.or.id/baca/opini/fatwa-169-dan-jalan-baru-dana-rumah-syariah',
                'materi' => ['pasar-modal-syariah', 'akad-jual-beli-murabahah-salam-istishna'],
                'sumber' => 'Situs resmi MUI (mui.or.id)',
            ],
            [
                'nomor' => '168/DSN-MUI/IX/2026',
                'judul' => 'Jual Beli Emas Fisik Secara Digital',
                'tanggal' => '29 September 2026',
                'tanggal_iso' => '2026-09-29',
                'ringkasan' => 'Fatwa ini menjadi pedoman syariah transaksi emas fisik yang kepemilikannya dicatat secara digital, melengkapi aturan perdagangan emas digital yang berlaku. Fatwa dibahas dan ditetapkan dalam Rapat Pleno ke-61 DSN-MUI pada 29 September 2026.',
                'url' => 'https://mui.or.id/baca/berita/dsn-mui-bahas-dan-tetapkan-pembaruan-fatwa-transaksi-emas-digital-hingga-produk-rahn',
                'materi' => ['akad-jual-beli-murabahah-salam-istishna', 'larangan-riba-gharar-maysir'],
                'sumber' => 'Situs resmi MUI (mui.or.id)',
            ],
            [
                'nomor' => '167/DSN-MUI/IX/2026',
                'judul' => 'Akad Rahn dan Produk Rahn',
                'tanggal' => '29 September 2026',
                'tanggal_iso' => '2026-09-29',
                'ringkasan' => 'Fatwa ini mengonsolidasikan ketentuan gadai syariah (rahn) dan produk turunannya seperti rahn emas dan rahn tasjily ke dalam satu fatwa utuh, termasuk penegasan biaya pemeliharaan riil (mu\'nah). Sejumlah fatwa rahn sebelumnya dinyatakan tidak berlaku lagi sebagaimana fatwa ini.',
                'url' => 'https://dsnmui.or.id/pembiayaan-yang-disertai-rahn-al-tamwil-al-mautsuq-bi-al-rahn/',
                'materi' => ['rahn-qardh-wadiah', 'keuangan-mikro-bmt'],
                'sumber' => 'Situs resmi DSN-MUI (dsnmui.or.id) & MUI (mui.or.id)',
            ],
            [
                'nomor' => '166/DSN-MUI/II/2026',
                'judul' => 'Kegiatan Usaha Bulion Berdasarkan Prinsip Syariah',
                'tanggal' => '11 Februari 2026',
                'tanggal_iso' => '2026-02-11',
                'ringkasan' => 'Fatwa ini menjadi landasan syariah kegiatan usaha bulion (emas batangan) oleh lembaga jasa keuangan, termasuk kedudukan emas sebagai objek transaksi, pilihan akad, kepemilikan, dan penyerahan. OJK menyebut fatwa ini dalam Roadmap Pengembangan dan Penguatan Kegiatan Usaha dan Ekosistem Bulion 2026 sampai 2031.',
                'url' => 'https://ojk.go.id:443/id/berita-dan-kegiatan/siaran-pers/Pages/OJK-Luncurkan-Roadmap-Bulion-2026-2031.aspx',
                'materi' => ['perbankan-syariah', 'akad-jual-beli-murabahah-salam-istishna'],
                'sumber' => 'Siaran pers resmi OJK (ojk.go.id)',
            ],
        ];
    }

    /** Info sertifikasi halal BPJPH terbaru yang terverifikasi, urut terbaru dulu. */
    public static function halalTerbaru(): array
    {
        return [
            [
                'judul' => 'Kepala BPJPH melantik 15 pejabat untuk memperkuat pengawasan Jaminan Produk Halal',
                'tanggal' => '31 Desember 2026',
                'tanggal_iso' => '2026-12-31',
                'ringkasan' => 'Kepala BPJPH Ahmad Haikal Hasan melantik 15 pejabat administrator, pengawas, dan fungsional di Jakarta pada Kamis, 31 Desember 2026. Pelantikan ini diarahkan untuk memperkuat kapasitas kelembagaan dan sumber daya manusia agar tata kelola, pelayanan, pembinaan, serta pengawasan Jaminan Produk Halal berjalan lebih efektif.',
                'url' => 'https://bpjph.halal.go.id/read/kepala-bpjph-lantik-15-pejabat-perkuat-kapasitas-organisasi-dan-pengawasan-jaminan-produk-halal',
                'materi' => ['sertifikasi-halal'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'BPJPH evaluasi proses layanan sertifikasi halal dan sidang fatwa',
                'tanggal' => '29 sampai 30 Desember 2026',
                'tanggal_iso' => '2026-12-30',
                'ringkasan' => 'BPJPH mengevaluasi proses layanan sertifikasi halal dan pelaksanaan sidang fatwa penetapan kehalalan produk bersama Komite Fatwa Produk Halal di Banten pada 29 sampai 30 Desember 2026. Evaluasi mencakup tahapan pengajuan, pemeriksaan, penetapan kehalalan, standar waktu layanan, sistem informasi, serta fasilitasi sertifikasi halal dan sertifikasi halal mandiri.',
                'url' => 'https://bpjph.halal.go.id/read/perkuat-layanan-sertifikasi-halal-bpjph-evaluasi-proses-layanan-dan-sidang-fatwa',
                'materi' => ['sertifikasi-halal'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'Laboratorium Halal BPJPH menerima hibah peralatan RT-PCR dari LPS',
                'tanggal' => '30 Desember 2026',
                'tanggal_iso' => '2026-12-30',
                'ringkasan' => 'Laboratorium Halal BPJPH menerima hibah peralatan RT-PCR dari Lembaga Penjamin Simpanan (LPS) yang diserahkan di Kantor BPJPH, Jakarta. Hibah ini memperkuat kapasitas pengujian laboratorium untuk pengawasan Jaminan Produk Halal.',
                'url' => 'https://bpjph.halal.go.id/read/laboratorium-halal-bpjph-terima-hibah-peralatan-rt-pcr-dari-lps',
                'materi' => ['sertifikasi-halal'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'BPJPH dorong sertifikasi halal RPH dan RPU di Jawa Timur',
                'tanggal' => '22 sampai 24 Desember 2026',
                'tanggal_iso' => '2026-12-24',
                'ringkasan' => 'BPJPH mendorong percepatan sertifikasi halal Rumah Potong Hewan (RPH) dan Rumah Potong Unggas (RPU) di Jawa Timur agar kehalalan daging terjamin sejak proses penyembelihan. Sertifikasi di hulu ini dinilai menentukan kemudahan warung, katering, dan restoran memperoleh sertifikat halal.',
                'url' => 'https://bpjph.halal.go.id/read/perkuat-perlindungan-konsumen-bpjph-dorong-sertifikasi-rph-dan-rpu-di-jawa-timur',
                'materi' => ['sertifikasi-halal', 'prinsip-dasar-ekonomi-syariah'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'Fasilitasi sertifikasi halal UMK Jawa Barat dan kuota tahun depan',
                'tanggal' => '20 Desember 2026',
                'tanggal_iso' => '2026-12-20',
                'ringkasan' => 'Di Bandung Halal Market, Kepala BPJPH menyebut kuota fasilitasi sertifikasi halal tahun depan hanya 350.000 dan mendorong optimalisasi fasilitasi termasuk di daerah. Pemerintah Provinsi Jawa Barat menargetkan sekitar 5,3 juta UMK terdaftar NIB di wilayahnya mengikuti sertifikasi halal.',
                'url' => 'https://bpjph.halal.go.id/read/di-bandung-halal-market-kepala-bpjph-dorong-penguatan-fasilitasi-untuk-akselerasi-sertifikasi-halal-5-3-juta-umk-jawa-barat',
                'materi' => ['sertifikasi-halal', 'keuangan-mikro-bmt'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'Tindak lanjut pengaduan layanan sertifikasi halal mencapai 100 persen',
                'tanggal' => '11 November 2026',
                'tanggal_iso' => '2026-11-11',
                'ringkasan' => 'Saat menerima laporan hasil pengawasan Ombudsman RI, Kepala BPJPH menyatakan pengaduan masyarakat melalui Posko Aduan Daring dan Respons Cepat Ombudsman terkait layanan sertifikasi halal telah ditindaklanjuti dengan tingkat penyelesaian 100 persen. Ombudsman menekankan penyesuaian tahapan wajib halal hingga 2028 harus jadi kesempatan pembenahan, bukan alasan menunda.',
                'url' => 'https://bpjph.halal.go.id/main/read/bpjph-apresiasi-pengawasan-ombudsman-perkuat-sinergi-untuk-pastikan-hak-masyarakat-atas-jaminan-produk-halal-terpenuhi',
                'materi' => ['sertifikasi-halal'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
            [
                'judul' => 'Penyesuaian penahapan wajib halal diatur PP 40 Tahun 2026',
                'tanggal' => 'Oktober 2026',
                'tanggal_iso' => '2026-10-01',
                'ringkasan' => 'PP Nomor 40 Tahun 2026 mengubah PP Nomor 42 Tahun 2024: masa penahapan wajib halal makanan, minuman, hasil sembelihan, dan jasa penyembelihan UMK disesuaikan sampai 17 Oktober 2028, begitu pula sejumlah produk lain seperti kosmetik dan barang gunaan tertentu. Kewajiban bagi usaha menengah dan besar yang berlaku sejak 18 Oktober 2024 tidak berubah, dan BPJPH menegaskan penyesuaian ini bukan alasan menunda sertifikasi.',
                'url' => 'https://bpjph.halal.go.id/read/penyesuaian-penahapan-kewajiban-sertifikasi-halal-diatur-dalam-pp-40-tahun-2026-begini-rinciannya',
                'materi' => ['sertifikasi-halal', 'prinsip-dasar-ekonomi-syariah'],
                'sumber' => 'Situs resmi BPJPH (bpjph.halal.go.id)',
            ],
        ];
    }

    /**
     * Seluruh item radar dalam satu arsip yang dapat ditelusuri:
     * fatwa DSN-MUI dan info halal BPJPH digabung, masing-masing
     * diberi label jenis. Urutan bawaan terbaru dulu berdasarkan
     * tanggal_iso; penyaringan dan pengurutan dilakukan controller.
     */
    public static function arsip(): array
    {
        $items = [];
        foreach (self::fatwaTerbaru() as $f) {
            $items[] = $f + ['jenis' => 'fatwa', 'jenis_label' => 'Fatwa DSN-MUI'];
        }
        foreach (self::halalTerbaru() as $h) {
            $items[] = $h + ['jenis' => 'halal', 'jenis_label' => 'Info Halal BPJPH'];
        }
        usort($items, fn ($a, $b) => strcmp($b['tanggal_iso'], $a['tanggal_iso']));

        return $items;
    }
}
