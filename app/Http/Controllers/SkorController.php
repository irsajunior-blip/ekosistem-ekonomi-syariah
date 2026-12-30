<?php

namespace App\Http\Controllers;

use App\Data\Lembaga;
use App\Data\MateriEdukasi;
use Illuminate\Http\Request;

/**
 * Skor Kesiapan Syariah Personal.
 *
 * Sepuluh pertanyaan berbobot (total bobot 100) dengan jawaban
 * bertingkat: sudah (nilai penuh), sebagian (setengah), belum (nol).
 * Hasil berupa skor 0-100, kategori, rincian per aspek, dan peta
 * jalan langkah berikutnya dari aspek terlemah, lengkap dengan
 * rekomendasi lembaga dan materi edukasi yang relevan.
 */
class SkorController extends Controller
{
    /**
     * Daftar pertanyaan. Bobot seluruhnya berjumlah 100 sehingga
     * skor akhir langsung terbaca sebagai skala 0-100.
     *
     * Setiap pertanyaan memuat langkah berikutnya serta slug lembaga
     * (App\Data\Lembaga) dan slug materi (App\Data\MateriEdukasi)
     * untuk rekomendasi pada halaman hasil.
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
                'lembaga' => 'bsi',
                'materi' => 'perbankan-syariah',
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
                'lembaga' => 'baznas',
                'materi' => 'zakat',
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
                'lembaga' => 'dompet-dhuafa',
                'materi' => 'infak-sedekah',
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
                'lembaga' => 'bpjph',
                'materi' => 'sertifikasi-halal',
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
                'lembaga' => 'idx-islamic',
                'materi' => 'pasar-modal-syariah',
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
                'lembaga' => 'takaful-keluarga',
                'materi' => 'asuransi-syariah-takaful',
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
                'lembaga' => 'lazismu',
                'materi' => 'larangan-riba-gharar-maysir',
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
                'lembaga' => 'bank-muamalat',
                'materi' => 'akad-jual-beli-murabahah-salam-istishna',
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
                'lembaga' => 'bwi',
                'materi' => 'wakaf',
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
                'lembaga' => 'dsn-mui',
                'materi' => 'prinsip-dasar-ekonomi-syariah',
            ],
        ];
    }

    public function index(Request $request)
    {
        return view('skor.index', [
            'pertanyaan' => self::pertanyaan(),
            'skorTerakhir' => $request->session()->get('skor_kesiapan'),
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
                'lembaga' => $lembagaBySlug->get($p['lembaga']),
                'materi' => $materiBySlug->get($p['materi']),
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

        $hasil = [
            'skor' => $skor,
            'kategori' => $kategori,
            'deskripsi' => $deskripsi,
            'rincian' => $rincian,
            'peta_jalan' => $petaJalan,
            'dihitung_pada' => now()->translatedFormat('j F Y, H:i') . ' WIB',
        ];

        $request->session()->put('skor_kesiapan', [
            'skor' => $skor,
            'kategori' => $kategori,
            'dihitung_pada' => $hasil['dihitung_pada'],
        ]);

        return view('skor.hasil', ['hasil' => $hasil]);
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
