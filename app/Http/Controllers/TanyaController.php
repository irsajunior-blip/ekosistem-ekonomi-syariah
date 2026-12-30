<?php

namespace App\Http\Controllers;

use App\Data\MateriEdukasi;
use Illuminate\Http\Request;

/**
 * Asisten Tanya Syariah Berdalil.
 *
 * Pertanyaan pengguna dicocokkan dengan kata kunci pada 16 materi
 * edukasi terkurasi portal ini (judul, ringkasan, pengertian,
 * dalil) dan diberi skor relevansi sederhana. Jawaban yang
 * ditampilkan sepenuhnya berasal dari materi teratas beserta
 * dalil dan sumbernya; sistem tidak menyusun fatwa baru. Bila
 * kecocokan tidak cukup, pengguna diarahkan ke materi terdekat.
 */
class TanyaController extends Controller
{
    /** Skor minimum agar materi teratas ditampilkan sebagai jawaban. */
    private const AMBANG_JAWABAN = 4;

    /** Bobot skor per bagian materi. */
    private const BOBOT = [
        'judul' => 5,
        'ringkasan' => 3,
        'dalil' => 2,
        'pengertian' => 1,
    ];

    private const PERTANYAAN_POPULER = [
        'Apa beda murabahah dengan kredit berbunga?',
        'Bagaimana cara menghitung zakat penghasilan?',
        'Apa itu riba, gharar, dan maysir?',
        'Tabungan wadiah dan mudharabah bedanya apa?',
        'Bagaimana cara mulai investasi saham syariah dan sukuk?',
        'Apa itu wakaf uang dan bagaimana cara berwakaf?',
        'Bagaimana asuransi syariah (takaful) bekerja?',
        'Bagaimana cara cek produk halal dan sertifikasi halal?',
    ];

    /** Kata umum yang tidak membantu pencocokan topik. */
    private const KATA_UMUM = [
        'apa', 'apakah', 'bagaimana', 'cara', 'yang', 'dan', 'atau',
        'di', 'ke', 'dari', 'untuk', 'dengan', 'pada', 'itu', 'ini',
        'saya', 'anda', 'kami', 'kita', 'adalah', 'dalam', 'tidak',
        'bisa', 'boleh', 'harus', 'ada', 'juga', 'akan', 'sudah',
        'belum', 'bila', 'jika', 'kalau', 'tentang', 'mengenai',
        'tolong', 'jelaskan', 'maksud', 'arti', 'bedanya', 'beda',
        'perbedaan', 'antara', 'vs', 'versus', 'lebih', 'baik',
        'mulai', 'memulai', 'ingin', 'mau', 'perlu', 'seperti',
        'menurut', 'islam', 'syariah', 'hukum', 'hukumnya',
        'menghitung', 'bekerja', 'cek', 'memeriksa',
    ];

    /**
     * Padanan kata sehari-hari ke istilah materi, agar pertanyaan
     * awam tetap menemukan materi yang tepat.
     */
    private const PADANAN = [
        'bunga' => ['riba'],
        'berbunga' => ['riba'],
        'kredit' => ['murabahah', 'riba'],
        'cicilan' => ['murabahah'],
        'angsuran' => ['murabahah'],
        'kpr' => ['murabahah', 'musyarakah'],
        'tabungan' => ['wadiah', 'mudharabah'],
        'deposito' => ['mudharabah'],
        'simpanan' => ['wadiah', 'mudharabah'],
        'gadai' => ['rahn'],
        'pinjaman' => ['qardh', 'riba'],
        'pinjol' => ['fintech', 'riba'],
        'utang' => ['qardh', 'riba'],
        'hutang' => ['qardh', 'riba'],
        'asuransi' => ['takaful', 'tabarru'],
        'saham' => ['pasar', 'modal'],
        'reksadana' => ['reksa', 'dana'],
        'investasi' => ['pasar', 'modal', 'sukuk'],
        'judi' => ['maysir'],
        'taruhan' => ['maysir'],
        'sewa' => ['ijarah'],
        'upah' => ['ijarah', 'ujrah'],
        'gaji' => ['ijarah', 'zakat'],
        'jaminan' => ['kafalah', 'rahn'],
        'wakil' => ['wakalah'],
        'koperasi' => ['bmt', 'mikro'],
        'umkm' => ['mikro', 'bmt'],
        'label' => ['sertifikasi', 'halal'],
        'makanan' => ['halal', 'sertifikasi'],
        'sedekah' => ['infak', 'sedekah'],
        'donasi' => ['infak', 'sedekah'],
        'nisab' => ['zakat'],
        'haul' => ['zakat'],
        'mustahik' => ['zakat'],
        'nazhir' => ['wakaf'],
        'bank' => ['perbankan'],
        'fintech' => ['fintech'],
        'online' => ['fintech'],
        'keuntungan' => ['mudharabah', 'musyarakah', 'nisbah'],
        'nisbah' => ['mudharabah', 'musyarakah'],
        'margin' => ['murabahah'],
        'akad' => ['akad'],
    ];

    public function index(Request $request)
    {
        $pertanyaan = trim((string) $request->query('q', ''));
        if (mb_strlen($pertanyaan) > 200) {
            $pertanyaan = mb_substr($pertanyaan, 0, 200);
        }

        $jawaban = null;
        $terkait = [];
        $terdekat = [];

        if ($pertanyaan !== '') {
            $peringkat = $this->peringkatMateri($pertanyaan);
            $teratas = $peringkat[0] ?? null;

            if ($teratas !== null && $teratas['skor'] >= self::AMBANG_JAWABAN) {
                $jawaban = $teratas;
                $terkait = collect(array_slice($peringkat, 1))
                    ->filter(fn ($m) => $m['skor'] > 0)
                    ->take(2)
                    ->values()
                    ->all();
            } else {
                // Kecocokan belum cukup untuk menjawab: arahkan ke
                // tiga materi terdekat. Bila tidak ada satu pun kata
                // yang cocok, tawarkan tiga materi dasar sebagai
                // titik mulai, bukan sebagai jawaban.
                $terdekat = collect($peringkat)
                    ->filter(fn ($m) => $m['skor'] > 0)
                    ->take(3)
                    ->values()
                    ->all();

                if ($terdekat === []) {
                    $slugDasar = [
                        'prinsip-dasar-ekonomi-syariah',
                        'larangan-riba-gharar-maysir',
                        'perbankan-syariah',
                    ];
                    $terdekat = collect(MateriEdukasi::all())
                        ->filter(fn ($m) => in_array($m['slug'], $slugDasar, true))
                        ->map(fn ($m) => ['materi' => $m, 'skor' => 0])
                        ->values()
                        ->all();
                }
            }
        }

        return view('tanya.index', [
            'pertanyaan' => $pertanyaan,
            'populer' => self::PERTANYAAN_POPULER,
            'jawaban' => $jawaban,
            'terkait' => $terkait,
            'terdekat' => $terdekat,
        ]);
    }

    /**
     * Urutkan seluruh materi dari skor relevansi tertinggi.
     * Setiap kata kunci pertanyaan yang muncul pada judul bernilai
     * paling besar, disusul ringkasan, dalil, lalu pengertian.
     */
    private function peringkatMateri(string $pertanyaan): array
    {
        $kataKunci = $this->kataKunci($pertanyaan);

        $hasil = [];
        foreach (MateriEdukasi::all() as $materi) {
            $bagian = [
                'judul' => self::normalkan($materi['judul']),
                'ringkasan' => self::normalkan($materi['ringkasan']),
                'dalil' => self::normalkan(implode(' ', $materi['dalil'])),
                'pengertian' => self::normalkan($materi['pengertian']),
            ];

            $skor = 0.0;
            foreach ($kataKunci as $kata => $faktor) {
                foreach ($bagian as $nama => $teks) {
                    if (self::mengandungKata($teks, $kata)) {
                        $skor += self::BOBOT[$nama] * $faktor;
                    }
                }
            }

            $hasil[] = ['materi' => $materi, 'skor' => $skor];
        }

        usort($hasil, fn ($a, $b) => $b['skor'] <=> $a['skor']);

        return $hasil;
    }

    /**
     * Pecah pertanyaan menjadi kata kunci beserta faktor bobotnya.
     * Kata yang disebut langsung pengguna berbobot penuh (1,0),
     * sedangkan kata padanan berbobot 0,75 agar topik yang disebut
     * eksplisit tetap menjadi jawaban utama.
     */
    private function kataKunci(string $pertanyaan): array
    {
        $kata = preg_split('/[^a-z0-9]+/', self::normalkan($pertanyaan), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $kunci = [];
        foreach ($kata as $k) {
            if (mb_strlen($k) < 3 || in_array($k, self::KATA_UMUM, true)) {
                continue;
            }
            $kunci[$k] = 1.0;
            foreach (self::PADANAN[$k] ?? [] as $padanan) {
                $kunci[$padanan] = max($kunci[$padanan] ?? 0.0, 0.75);
            }
        }

        return $kunci;
    }

    /**
     * Kata kunci dianggap cocok bila muncul sebagai kata utuh atau
     * sebagai bagian kata yang lebih panjang (misalnya "zakat"
     * pada "zakatnya"), dengan panjang minimum agar tidak salah
     * cocok pada kata pendek.
     */
    private static function mengandungKata(string $teks, string $kata): bool
    {
        foreach (preg_split('/[^a-z0-9]+/', $teks, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $kataTeks) {
            if ($kataTeks === $kata) {
                return true;
            }
            if (mb_strlen($kata) >= 4 && str_contains($kataTeks, $kata)) {
                return true;
            }
            if (mb_strlen($kataTeks) >= 4 && str_contains($kata, $kataTeks)) {
                return true;
            }
        }

        return false;
    }

    private static function normalkan(string $teks): string
    {
        return mb_strtolower($teks);
    }
}
