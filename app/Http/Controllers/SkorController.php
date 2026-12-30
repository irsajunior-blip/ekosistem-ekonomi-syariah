<?php

namespace App\Http\Controllers;

use App\Data\Lembaga;
use App\Data\MateriEdukasi;
use App\Support\DatabaseSetup;
use Illuminate\Http\Request;

/**
 * Skor Kesiapan Syariah Personal.
 *
 * Sepuluh pertanyaan berbobot (total bobot 100) dengan jawaban
 * bertingkat: sudah (nilai penuh), sebagian (setengah), belum (nol).
 * Hasil berupa skor 0-100, kategori, rincian per aspek, peta jalan
 * dari aspek terlemah, target 30 dan 90 hari yang diturunkan dari
 * peta jalan tersebut, teks hasil siap salin untuk WhatsApp, dan
 * riwayat skor pada sesi peramban untuk melihat perkembangan.
 *
 * Setiap aspek memuat langkah konkret, rencana fase 30 hari dan
 * 90 hari, slug lembaga (App\Data\Lembaga), slug materi
 * (App\Data\MateriEdukasi), serta fitur portal yang relevan.
 */
class SkorController extends Controller
{
    /** Kunci sesi untuk riwayat skor (maksimal 10 perhitungan terakhir). */
    private const KUNCI_RIWAYAT = 'skor_kesiapan_riwayat';

    /**
     * Daftar pertanyaan. Bobot seluruhnya berjumlah 100 sehingga
     * skor akhir langsung terbaca sebagai skala 0-100.
     */
    private static function pertanyaan(): array
    {
        return [
            [
                'id' => 'rekening_syariah',
                'aspek' => 'Rekening Syariah',
                'pertanyaan' => 'Apakah Anda sudah memiliki dan menggunakan rekening di bank syariah untuk transaksi harian?',
                'bobot' => 12,
                'opsi' => [
                    2 => 'Sudah, rekening utama saya di bank syariah',
                    1 => 'Sudah punya, tetapi jarang digunakan',
                    0 => 'Belum punya rekening syariah',
                ],
                'langkah' => 'Buka tabungan syariah berakad wadiah atau mudharabah, lalu jadikan rekening utama untuk gaji dan transaksi harian.',
                'aksi' => [
                    'Pilih tabungan wadiah untuk transaksi harian (titipan, dapat diambil sewaktu-waktu) atau mudharabah bila sekaligus ingin bagi hasil; tanyakan akadnya secara tertulis sebelum membuka rekening.',
                    'Siapkan KTP dan NPWP bila ada, lalu buka rekening melalui aplikasi mobile banking atau kantor cabang bank syariah terdekat.',
                    'Aktifkan mobile banking dan QRIS dari rekening syariah, lalu pindahkan pembayaran rutin pertama (misalnya pulsa, listrik, atau belanja) ke rekening tersebut.',
                ],
                'target30' => 'Rekening syariah aktif dan minimal satu transaksi rutin mingguan berjalan dari rekening tersebut.',
                'target90' => 'Penghasilan utama masuk ke rekening syariah dan mayoritas transaksi harian berpindah; rekening konvensional hanya dipertahankan bila masih ada kewajiban yang belum dapat dialihkan.',
                'lembaga' => 'bsi',
                'materi' => 'perbankan-syariah',
                'fitur' => ['route' => 'simulasi.index', 'label' => 'Simulasi wadiah vs mudharabah'],
            ],
            [
                'id' => 'zakat_rutin',
                'aspek' => 'Zakat Rutin',
                'pertanyaan' => 'Apakah Anda menghitung dan menunaikan zakat mal atau zakat penghasilan secara rutin setiap tahun atau setiap bulan?',
                'bobot' => 14,
                'opsi' => [
                    2 => 'Sudah, dihitung dan ditunaikan rutin',
                    1 => 'Kadang-kadang, belum terjadwal rapi',
                    0 => 'Belum pernah menghitung zakat',
                ],
                'langkah' => 'Hitung nisab dan kewajiban zakat Anda dengan Kalkulator Zakat di portal ini, lalu jadwalkan pembayaran rutin melalui amil resmi.',
                'aksi' => [
                    'Catat seluruh harta zakatable: tabungan, emas, piutang lancar, dan penghasilan; bandingkan dengan nisab setara 85 gram emas pada Kalkulator Zakat portal ini.',
                    'Tentukan pola bayar: zakat penghasilan 2,5 persen setiap menerima gaji, atau zakat mal tahunan pada tanggal haul yang tetap.',
                    'Bayarkan melalui amil resmi seperti BAZNAS atau LAZ terdaftar dan simpan bukti setornya untuk catatan tahunan.',
                ],
                'target30' => 'Kewajiban zakat terhitung dengan angka pasti dan pembayaran pertama terjadwal melalui amil resmi.',
                'target90' => 'Zakat berjalan otomatis setiap bulan atau tercatat rapi menjelang haul, lengkap dengan bukti setor yang tersimpan.',
                'lembaga' => 'baznas',
                'materi' => 'zakat',
                'fitur' => ['route' => 'zakat.index', 'label' => 'Kalkulator Zakat'],
            ],
            [
                'id' => 'infak_sedekah',
                'aspek' => 'Infak dan Sedekah',
                'pertanyaan' => 'Apakah Anda menyisihkan infak atau sedekah secara berkala dari penghasilan?',
                'bobot' => 10,
                'opsi' => [
                    2 => 'Sudah, ada alokasi rutin setiap bulan',
                    1 => 'Sesekali, bila ada kesempatan',
                    0 => 'Belum menyisihkan secara khusus',
                ],
                'langkah' => 'Tetapkan alokasi infak bulanan, misalnya 2,5-5 persen penghasilan, dan salurkan melalui lembaga amil tepercaya agar tepat sasaran.',
                'aksi' => [
                    'Tetapkan persentase tetap dari penghasilan, misalnya 2,5 persen, dan sisihkan pada hari gaji diterima sebelum belanja lain.',
                    'Pilih satu atau dua program tetap di lembaga amil tepercaya, misalnya santunan yatim, pangan dhuafa, atau beasiswa santri.',
                    'Aktifkan autodebet atau pengingat bulanan dari rekening syariah agar infak berjalan tanpa menunggu sisa uang.',
                ],
                'target30' => 'Alokasi infak bulanan ditetapkan dan penyaluran pertama terlaksana.',
                'target90' => 'Infak berjalan tiga bulan berturut-turut dengan nominal konsisten dan program penerima yang jelas.',
                'lembaga' => 'dompet-dhuafa',
                'materi' => 'infak-sedekah',
                'fitur' => ['route' => 'ziswaf.index', 'label' => 'Panduan ZISWAF'],
            ],
            [
                'id' => 'produk_halal',
                'aspek' => 'Produk Halal',
                'pertanyaan' => 'Apakah Anda memeriksa label halal pada makanan, minuman, obat, dan kosmetik yang dikonsumsi keluarga?',
                'bobot' => 10,
                'opsi' => [
                    2 => 'Selalu memeriksa label halal',
                    1 => 'Kadang-kadang, untuk produk tertentu',
                    0 => 'Belum menjadi kebiasaan',
                ],
                'langkah' => 'Biasakan memeriksa label Halal Indonesia pada kemasan dan gunakan layanan Cek Produk Halal BPJPH untuk produk yang meragukan.',
                'aksi' => [
                    'Periksa label Halal Indonesia pada sepuluh produk yang paling sering dibeli keluarga; catat yang belum berlabel.',
                    'Untuk produk tanpa label yang meragukan, cek statusnya melalui layanan Cek Produk Halal BPJPH sebelum membeli kembali.',
                    'Ganti produk yang tidak jelas kehalalannya dengan alternatif berlabel halal, mulai dari makanan dan minuman harian.',
                ],
                'target30' => 'Produk harian keluarga terpetakan status halalnya dan pengganti untuk yang meragukan sudah dipilih.',
                'target90' => 'Memeriksa label halal menjadi kebiasaan belanja, termasuk obat, kosmetik, dan produk titipan keluarga.',
                'lembaga' => 'bpjph',
                'materi' => 'sertifikasi-halal',
                'fitur' => ['route' => 'pasar.index', 'label' => 'Pasar Halal & UMKM'],
            ],
            [
                'id' => 'investasi_syariah',
                'aspek' => 'Investasi Syariah',
                'pertanyaan' => 'Apakah Anda sudah berinvestasi pada instrumen syariah seperti saham syariah, sukuk, atau reksa dana syariah?',
                'bobot' => 10,
                'opsi' => [
                    2 => 'Sudah, dan dilakukan berkala',
                    1 => 'Pernah mencoba, belum rutin',
                    0 => 'Belum berinvestasi syariah',
                ],
                'langkah' => 'Mulai dari nominal kecil pada sukuk negara ritel atau reksa dana syariah, dan pelajari Daftar Efek Syariah sebelum membeli saham.',
                'aksi' => [
                    'Pastikan dana darurat minimal satu bulan pengeluaran tersedia lebih dulu di tabungan syariah.',
                    'Buka rekening efek syariah atau akun reksa dana syariah, lalu mulai setoran berkala nominal kecil yang tidak mengganggu kebutuhan pokok.',
                    'Untuk saham, batasi pilihan pada Daftar Efek Syariah (DES) dan periksa ulang daftarnya setiap periode pembaruan OJK.',
                ],
                'target30' => 'Akun investasi syariah terbuka dan setoran pertama terlaksana dengan nominal yang aman bagi arus kas.',
                'target90' => 'Setoran berkala berjalan tiga bulan dan portofolio ditinjau: tetap pada instrumen syariah dan sesuai tujuan keuangan.',
                'lembaga' => 'idx-islamic',
                'materi' => 'pasar-modal-syariah',
                'fitur' => ['route' => 'simulasi.index', 'label' => 'Simulasi bagi hasil mudharabah'],
            ],
            [
                'id' => 'takaful',
                'aspek' => 'Perlindungan Takaful',
                'pertanyaan' => 'Apakah perlindungan jiwa, kesehatan, atau aset Anda menggunakan asuransi syariah (takaful)?',
                'bobot' => 8,
                'opsi' => [
                    2 => 'Sudah memakai takaful',
                    1 => 'Masih asuransi konvensional, berminat beralih',
                    0 => 'Belum memiliki perlindungan apa pun',
                ],
                'langkah' => 'Pelajari skema tabarru pada takaful dan bandingkan manfaatnya; mulai dari perlindungan jiwa atau kesehatan sesuai kebutuhan keluarga.',
                'aksi' => [
                    'Petakan risiko terbesar keluarga: pencari nafkah utama, biaya kesehatan, dan aset yang menopang penghasilan.',
                    'Minta ilustrasi manfaat takaful dari perusahaan asuransi syariah berizin OJK dan periksa akadnya: tabarru untuk dana tolong-menolong, wakalah bil ujrah untuk pengelolaan.',
                    'Mulai dari kontribusi yang sanggup dibayar konsisten; perlindungan kecil yang berjalan lebih baik daripada rencana besar yang berhenti di tengah.',
                ],
                'target30' => 'Kebutuhan perlindungan terpetakan dan ilustrasi takaful dari minimal satu perusahaan syariah sudah dibandingkan.',
                'target90' => 'Polis takaful aktif untuk risiko utama keluarga dengan kontribusi yang terjadwal dari rekening syariah.',
                'lembaga' => 'takaful-keluarga',
                'materi' => 'asuransi-syariah-takaful',
                'fitur' => ['route' => 'lembaga.index', 'label' => 'Direktori lembaga asuransi syariah'],
            ],
            [
                'id' => 'bebas_utang_riba',
                'aspek' => 'Bebas Utang Riba',
                'pertanyaan' => 'Bagaimana kondisi utang berbunga (kredit, kartu kredit, pinjaman online) dalam keuangan Anda saat ini?',
                'bobot' => 14,
                'opsi' => [
                    2 => 'Tidak memiliki utang berbunga',
                    1 => 'Masih ada, sedang dalam proses pelunasan',
                    0 => 'Masih aktif memakai utang berbunga',
                ],
                'langkah' => 'Susun rencana pelunasan utang berbunga mulai dari bunga tertinggi, hentikan utang konsumtif baru, dan pertimbangkan pengalihan ke pembiayaan syariah atau pendampingan lembaga sosial.',
                'aksi' => [
                    'Daftar seluruh utang berbunga: sisa pokok, bunga per bulan, cicilan, dan jatuh tempo; urutkan dari bunga tertinggi.',
                    'Hentikan utang konsumtif baru dan alihkan surplus bulanan untuk melunasi utang berbunga tertinggi lebih dulu, sambil membayar minimum utang lainnya.',
                    'Bila cicilan tidak lagi terjangkau, hubungi lembaga pemberi pinjaman untuk restrukturisasi, atau minta pendampingan lembaga sosial dan BMT setempat sebelum mengambil pinjaman baru.',
                ],
                'target30' => 'Seluruh utang berbunga terdaftar, utang baru berhenti, dan pembayaran ekstra pertama diarahkan ke utang berbunga tertinggi.',
                'target90' => 'Minimal satu utang berbunga lunas atau saldo total utang berbunga turun terukur sesuai rencana pelunasan tertulis.',
                'lembaga' => 'lazismu',
                'materi' => 'larangan-riba-gharar-maysir',
                'fitur' => ['route' => 'simulasi.index', 'label' => 'Simulasi murabahah vs kredit berbunga'],
            ],
            [
                'id' => 'pembiayaan_syariah',
                'aspek' => 'Pembiayaan Syariah',
                'pertanyaan' => 'Untuk kebutuhan besar seperti rumah, kendaraan, atau modal usaha, apakah Anda menggunakan pembiayaan berakad syariah?',
                'bobot' => 8,
                'opsi' => [
                    2 => 'Sudah memakai pembiayaan syariah',
                    1 => 'Belum pernah, tetapi akan memilih syariah',
                    0 => 'Masih memakai kredit konvensional',
                ],
                'langkah' => 'Untuk kebutuhan berikutnya, bandingkan skema murabahah, musyarakah mutanaqishah, atau ijarah di bank syariah dan BMT, dan pastikan akad serta total kewajiban tertulis jelas di awal.',
                'aksi' => [
                    'Untuk kebutuhan besar berikutnya, minta simulasi tertulis dari bank syariah atau BMT: jenis akad, harga pokok, margin atau nisbah, dan total kewajiban sampai lunas.',
                    'Bandingkan murabahah (jual beli, total tetap), ijarah (sewa manfaat), dan musyarakah/mudharabah (bagi hasil usaha) memakai Simulasi Akad portal ini sebelum menandatangani.',
                    'Pastikan tidak ada bunga keterlambatan yang menjadi pendapatan lembaga; tanyakan ketentuan denda dan pelunasan dipercepat secara tertulis.',
                ],
                'target30' => 'Skema pembiayaan syariah untuk kebutuhan terdekat sudah disimulasikan dan dibandingkan total kewajibannya.',
                'target90' => 'Kebutuhan besar berikutnya dibiayai dengan akad syariah, atau rencana pengalihan dari kredit konvensional sudah disepakati jadwalnya.',
                'lembaga' => 'bank-muamalat',
                'materi' => 'akad-jual-beli-murabahah-salam-istishna',
                'fitur' => ['route' => 'simulasi.index', 'label' => 'Simulasi Akad'],
            ],
            [
                'id' => 'wakaf',
                'aspek' => 'Wakaf',
                'pertanyaan' => 'Apakah Anda pernah berwakaf, misalnya wakaf uang, wakaf produktif, atau wakaf melalui lembaga resmi?',
                'bobot' => 6,
                'opsi' => [
                    2 => 'Sudah berwakaf dan berencana menambah',
                    1 => 'Pernah sekali, belum rutin',
                    0 => 'Belum pernah berwakaf',
                ],
                'langkah' => 'Mulai wakaf uang dari nominal kecil melalui nazhir atau Lembaga Keuangan Syariah Penerima Wakaf Uang; pokoknya dijaga, manfaatnya mengalir berkelanjutan.',
                'aksi' => [
                    'Pilih nazhir terdaftar di Badan Wakaf Indonesia atau Lembaga Keuangan Syariah Penerima Wakaf Uang (LKS-PWU) yang programnya jelas.',
                    'Mulai wakaf uang nominal kecil, misalnya Rp10.000-Rp50.000, dan simpan sertifikat atau bukti wakaf uangnya.',
                    'Jadwalkan wakaf berkala bersamaan dengan infak bulanan agar pokok wakaf bertambah sedikit demi sedikit.',
                ],
                'target30' => 'Wakaf uang pertama terlaksana melalui nazhir atau LKS-PWU resmi dengan bukti yang tersimpan.',
                'target90' => 'Wakaf berjalan berkala tiga bulan dan total pokok wakaf tercatat bertambah.',
                'lembaga' => 'bwi',
                'materi' => 'wakaf',
                'fitur' => ['route' => 'ziswaf.index', 'label' => 'Panduan ZISWAF'],
            ],
            [
                'id' => 'literasi_akad',
                'aspek' => 'Literasi Akad',
                'pertanyaan' => 'Seberapa paham Anda membedakan akad murabahah, mudharabah, musyarakah, ijarah, dan wadiah sebelum menandatangani produk keuangan?',
                'bobot' => 8,
                'opsi' => [
                    2 => 'Paham dan selalu memeriksa akadnya',
                    1 => 'Tahu sebagian, masih sering bingung',
                    0 => 'Belum memahami perbedaan akad',
                ],
                'langkah' => 'Pelajari materi akad di portal ini dan biasakan menanyakan tiga hal sebelum akad: jenis akadnya, bagaimana keuntungan dibagi, dan siapa menanggung risiko.',
                'aksi' => [
                    'Baca materi akad jual beli, bagi hasil, dan ijarah di portal ini; catat perbedaan murabahah, mudharabah, musyarakah, ijarah, dan wadiah dalam satu halaman ringkasan pribadi.',
                    'Latih pemahaman dengan Simulasi Akad: ubah angka margin, nisbah, dan ujrah, lalu perhatikan siapa menanggung risiko pada tiap skema.',
                    'Sebelum menandatangani produk apa pun, tanyakan tiga hal: akadnya apa, keuntungan dibagi bagaimana, dan risiko ditanggung siapa; minta jawabannya tertulis.',
                ],
                'target30' => 'Lima akad dasar dapat dijelaskan dengan kata-kata sendiri dan satu simulasi akad sudah dicoba.',
                'target90' => 'Setiap produk keuangan yang dipakai sudah diperiksa akadnya, dan ringkasan akad pribadi diperbarui dari pengalaman nyata.',
                'lembaga' => 'dsn-mui',
                'materi' => 'prinsip-dasar-ekonomi-syariah',
                'fitur' => ['route' => 'edukasi.index', 'label' => 'Materi edukasi akad'],
            ],
        ];
    }

    public function index(Request $request)
    {
        $riwayat = $request->session()->get(self::KUNCI_RIWAYAT, []);

        return view('skor.index', [
            'pertanyaan' => self::pertanyaan(),
            'skorTerakhir' => $request->session()->get('skor_kesiapan'),
            // Terbaru lebih dulu untuk ditampilkan.
            'riwayat' => array_reverse($riwayat),
            'perkembangan' => self::perkembangan($riwayat),
        ]);
    }

    public function hitung(Request $request)
    {
        $pertanyaan = self::pertanyaan();

        $aturan = ['jawaban' => ['required', 'array']];
        $pesan = [];
        foreach ($pertanyaan as $p) {
            $aturan['jawaban.' . $p['id']] = ['required', 'integer', 'in:0,1,2'];
            $pesan['jawaban.' . $p['id'] . '.required'] = 'Pertanyaan aspek ' . $p['aspek'] . ' belum dijawab.';
            $pesan['jawaban.' . $p['id'] . '.in'] = 'Jawaban aspek ' . $p['aspek'] . ' tidak valid.';
        }

        $data = $request->validate($aturan, $pesan);
        $jawaban = $data['jawaban'];

        $lembagaBySlug = collect(Lembaga::all())->keyBy('slug');
        $materiBySlug = collect(MateriEdukasi::all())->keyBy('slug');

        $skor = 0.0;
        $rincian = [];
        foreach ($pertanyaan as $p) {
            $nilai = (int) $jawaban[$p['id']];
            $poin = $p['bobot'] * $nilai / 2;
            $skor += $poin;

            $rincian[] = [
                'aspek' => $p['aspek'],
                'pertanyaan' => $p['pertanyaan'],
                'bobot' => $p['bobot'],
                'nilai' => $nilai,
                'poin' => $poin,
                'status' => [2 => 'Sudah berjalan', 1 => 'Sebagian', 0 => 'Belum dimulai'][$nilai],
                'jawaban' => $p['opsi'][$nilai],
                'langkah' => $p['langkah'],
                'aksi' => $p['aksi'],
                'target30' => $p['target30'],
                'target90' => $p['target90'],
                'lembaga' => $lembagaBySlug->get($p['lembaga']),
                'materi' => $materiBySlug->get($p['materi']),
                'fitur' => $p['fitur'],
            ];
        }

        $skor = (int) round($skor);
        [$kategori, $deskripsi] = self::kategori($skor);

        // Peta jalan: aspek terlemah lebih dulu; bila sama lemah,
        // bobot terbesar didahulukan karena dampaknya paling besar.
        $petaJalan = collect($rincian)
            ->filter(fn ($r) => $r['nilai'] < 2)
            ->sortBy([['nilai', 'asc'], ['bobot', 'desc']])
            ->take(5)
            ->values()
            ->all();

        $target = self::target($skor, $petaJalan);

        // Riwayat sesi: bandingkan dengan perhitungan sebelumnya,
        // lalu simpan hasil ini (maksimal 10 terakhir).
        $riwayat = $request->session()->get(self::KUNCI_RIWAYAT, []);
        $sebelumnya = $riwayat ? end($riwayat) : null;

        $dihitungPada = now()->translatedFormat('j F Y, H:i') . ' WIB';
        $riwayat[] = [
            'skor' => $skor,
            'kategori' => $kategori,
            'dihitung_pada' => $dihitungPada,
        ];
        $riwayat = array_slice($riwayat, -10);
        $request->session()->put(self::KUNCI_RIWAYAT, $riwayat);
        $request->session()->put('skor_kesiapan', [
            'skor' => $skor,
            'kategori' => $kategori,
            'dihitung_pada' => $dihitungPada,
        ]);
        if ($request->user() && $request->user()->hasVerifiedEmail() && DatabaseSetup::ensure()) {
            try {
                $request->user()->readinessScores()->create([
                    'skor' => $skor, 'kategori' => $kategori, 'jawaban' => $jawaban,
                ]);
            } catch (\Throwable $e) { /* hasil tetap tampil */ }
        }

        $hasil = [
            'skor' => $skor,
            'kategori' => $kategori,
            'deskripsi' => $deskripsi,
            'rincian' => $rincian,
            'peta_jalan' => $petaJalan,
            'target' => $target,
            'sebelumnya' => $sebelumnya,
            'selisih' => $sebelumnya ? $skor - $sebelumnya['skor'] : null,
            'riwayat' => array_reverse($riwayat),
            'dihitung_pada' => $dihitungPada,
            'teks_salin' => self::teksSalin($skor, $kategori, $petaJalan, $target),
        ];

        return view('skor.hasil', ['hasil' => $hasil]);
    }

    /**
     * Target 30 dan 90 hari diturunkan dari peta jalan aspek terlemah.
     *
     * 30 hari: dua langkah pertama peta jalan naik satu tingkat
     * (belum -> sebagian, atau sebagian -> berjalan), sehingga skor
     * bertambah setengah bobot tiap aspek tersebut.
     * 90 hari: seluruh langkah peta jalan (maksimal lima aspek)
     * tuntas berjalan, sehingga skor bertambah sisa poinnya.
     */
    private static function target(int $skor, array $petaJalan): array
    {
        if (! $petaJalan) {
            return [
                'hari30' => [
                    'tanggal' => now()->addDays(30)->translatedFormat('j F Y'),
                    'skor' => $skor,
                    'fokus' => [],
                    'langkah' => ['Pertahankan sepuluh aspek yang sudah berjalan dan tinjau ulang zakat serta investasi bulan ini.'],
                ],
                'hari90' => [
                    'tanggal' => now()->addDays(90)->translatedFormat('j F Y'),
                    'skor' => $skor,
                    'fokus' => [],
                    'langkah' => ['Jaga konsistensi, perbarui rencana keuangan keluarga, dan ajak satu anggota keluarga menghitung skor kesiapannya.'],
                ],
            ];
        }

        $fokus30 = array_slice($petaJalan, 0, 2);
        $tambahan30 = 0.0;
        foreach ($fokus30 as $r) {
            $tambahan30 += $r['bobot'] / 2;
        }

        $tambahan90 = 0.0;
        foreach ($petaJalan as $r) {
            $tambahan90 += $r['bobot'] * (2 - $r['nilai']) / 2;
        }

        return [
            'hari30' => [
                'tanggal' => now()->addDays(30)->translatedFormat('j F Y'),
                'skor' => min(100, (int) round($skor + $tambahan30)),
                'fokus' => array_column($fokus30, 'aspek'),
                'langkah' => array_column($fokus30, 'target30'),
            ],
            'hari90' => [
                'tanggal' => now()->addDays(90)->translatedFormat('j F Y'),
                'skor' => min(100, (int) round($skor + $tambahan90)),
                'fokus' => array_column($petaJalan, 'aspek'),
                'langkah' => array_column($petaJalan, 'target90'),
            ],
        ];
    }

    /**
     * Ringkasan perkembangan dari riwayat sesi: skor terakhir
     * dibandingkan perhitungan sebelumnya.
     */
    private static function perkembangan(array $riwayat): ?array
    {
        if (count($riwayat) < 2) {
            return null;
        }

        $terakhir = end($riwayat);
        $sebelumnya = $riwayat[count($riwayat) - 2];

        return [
            'skor' => $terakhir['skor'],
            'sebelumnya' => $sebelumnya['skor'],
            'selisih' => $terakhir['skor'] - $sebelumnya['skor'],
        ];
    }

    /** Teks hasil siap salin untuk dibagikan, misalnya ke WhatsApp. */
    private static function teksSalin(int $skor, string $kategori, array $petaJalan, array $target): string
    {
        $baris = [
            'Skor Kesiapan Syariah Saya',
            'Skor: ' . $skor . '/100 — Kategori: ' . $kategori,
        ];

        if ($petaJalan) {
            $baris[] = 'Fokus perbaikan: ' . implode(', ', array_column(array_slice($petaJalan, 0, 3), 'aspek')) . '.';
            $baris[] = 'Target 30 hari (' . $target['hari30']['tanggal'] . '): skor ' . $target['hari30']['skor'] . '/100 — ' . implode(' ', $target['hari30']['langkah']);
            $baris[] = 'Target 90 hari (' . $target['hari90']['tanggal'] . '): skor ' . $target['hari90']['skor'] . '/100 dengan menuntaskan peta jalan aspek terlemah.';
        } else {
            $baris[] = 'Seluruh aspek kesiapan syariah sudah berjalan; target berikutnya menjaga konsistensi.';
        }

        $baris[] = 'Hitung skor Anda di Ekosistem Ekonomi Syariah: ' . route('skor.index');

        return implode("\n", $baris);
    }

    private static function kategori(int $skor): array
    {
        return match (true) {
            $skor >= 85 => ['Teladan', 'Praktik keuangan syariah Anda sudah menyeluruh: transaksi, kewajiban sosial, investasi, dan perlindungan berjalan dengan akad yang jelas. Tahap berikutnya adalah menjaga konsistensi dan mengajak keluarga serta lingkungan ikut bertumbuh.'],
            $skor >= 65 => ['Mapan', 'Fondasi keuangan syariah Anda sudah kuat. Sebagian besar aspek berjalan; menyempurnakan aspek yang masih sebagian akan membawa Anda ke tingkat teladan.'],
            $skor >= 40 => ['Berkembang', 'Anda sudah memulai beberapa praktik keuangan syariah. Peta jalan di bawah mengurutkan langkah berikutnya dari aspek yang paling berdampak untuk diperbaiki.'],
            default => ['Pemula', 'Anda berada di awal perjalanan keuangan syariah. Mulailah dari langkah pertama pada peta jalan di bawah; satu aspek yang berjalan konsisten lebih baik daripada banyak rencana sekaligus.'],
        };
    }
}
