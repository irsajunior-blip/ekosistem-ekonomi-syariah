<?php

namespace App\Http\Controllers;

use App\Data\MateriEdukasi;
use Illuminate\Http\Request;

/**
 * Asisten Tanya Syariah Berdalil.
 *
 * Pertanyaan pengguna dicocokkan dengan kata kunci pada 16 materi
 * edukasi terkurasi portal ini (judul, ringkasan, pengertian,
 * dalil) dan diberi skor relevansi sederhana. Kata sehari-hari
 * (bunga, kredit, tabungan, gadai, asuransi, saham, kripto, dan
 * sejenisnya) dipetakan ke istilah materi melalui PADANAN.
 * Jawaban yang ditampilkan sepenuhnya berasal dari materi teratas
 * beserta dalil dan sumbernya; sistem tidak menyusun fatwa baru
 * di luar basis materi. Bila kecocokan tidak cukup, pengguna
 * diarahkan ke materi terdekat. Riwayat pertanyaan disimpan di
 * sesi dan dapat diklik untuk bertanya lagi, dan setiap jawaban
 * disertai saran pertanyaan lanjutan terkait materi yang sama
 * atau berkaitan.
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

    /** Kunci sesi untuk riwayat pertanyaan dan batas jumlahnya. */
    private const SESI_RIWAYAT = 'tanya_riwayat';

    private const MAKS_RIWAYAT = 8;

    /** Enam belas pertanyaan populer, satu untuk tiap materi edukasi. */
    private const PERTANYAAN_POPULER = [
        'Apa prinsip dasar ekonomi syariah?',
        'Apa itu riba, gharar, dan maysir?',
        'Apa beda murabahah dengan kredit berbunga?',
        'Bagaimana bagi hasil mudharabah dan musyarakah dihitung?',
        'Apa itu ijarah, sewa dan upah dalam Islam?',
        'Apa beda wakalah dan kafalah?',
        'Bagaimana gadai emas syariah (rahn) bekerja?',
        'Bagaimana cara menghitung zakat penghasilan?',
        'Apa beda infak dan sedekah?',
        'Apa itu wakaf uang dan bagaimana cara berwakaf?',
        'Bagaimana perbankan syariah bekerja?',
        'Bagaimana cara mulai investasi saham syariah dan sukuk?',
        'Bagaimana asuransi syariah (takaful) bekerja?',
        'Apa itu BMT dan keuangan mikro syariah?',
        'Bagaimana cara cek produk halal dan sertifikasi halal?',
        'Apa itu fintech syariah dan pinjol syariah?',
    ];

    /**
     * Saran pertanyaan lanjutan per materi (slug => pertanyaan).
     * Pertanyaan diarahkan ke materi yang sama atau berkaitan dan
     * seluruhnya dapat dijawab dari basis 16 materi edukasi.
     */
    private const PERTANYAAN_LANJUTAN = [
        'prinsip-dasar-ekonomi-syariah' => [
            'Apa itu riba, gharar, dan maysir?',
            'Bagaimana perbankan syariah bekerja?',
            'Apa beda infak dan sedekah?',
        ],
        'larangan-riba-gharar-maysir' => [
            'Apa beda murabahah dengan kredit berbunga?',
            'Apakah judi online termasuk maysir?',
            'Bagaimana bagi hasil mudharabah dan musyarakah dihitung?',
        ],
        'akad-jual-beli-murabahah-salam-istishna' => [
            'Bagaimana salam dan istishna bekerja?',
            'Apa beda murabahah dengan kredit berbunga?',
            'Bagaimana bagi hasil mudharabah dan musyarakah dihitung?',
        ],
        'bagi-hasil-mudharabah-musyarakah' => [
            'Tabungan wadiah dan mudharabah bedanya apa?',
            'Apa beda murabahah dengan kredit berbunga?',
            'Bagaimana cara mulai investasi saham syariah dan sukuk?',
        ],
        'ijarah' => [
            'Apa beda wakalah dan kafalah?',
            'Bagaimana gadai emas syariah (rahn) bekerja?',
            'Bagaimana perbankan syariah bekerja?',
        ],
        'wakalah-kafalah' => [
            'Bagaimana asuransi syariah (takaful) bekerja?',
            'Apa itu ijarah, sewa dan upah dalam Islam?',
            'Bagaimana perbankan syariah bekerja?',
        ],
        'rahn-qardh-wadiah' => [
            'Tabungan wadiah dan mudharabah bedanya apa?',
            'Apa itu qardh, pinjaman tanpa bunga?',
            'Bagaimana cara menghitung zakat penghasilan?',
        ],
        'zakat' => [
            'Apa beda infak dan sedekah?',
            'Apa itu wakaf uang dan bagaimana cara berwakaf?',
            'Siapa saja penerima zakat (mustahik)?',
        ],
        'infak-sedekah' => [
            'Bagaimana cara menghitung zakat penghasilan?',
            'Apa itu wakaf uang dan bagaimana cara berwakaf?',
            'Apa prinsip dasar ekonomi syariah?',
        ],
        'wakaf' => [
            'Apa beda infak dan sedekah?',
            'Bagaimana cara menghitung zakat penghasilan?',
            'Apa itu BMT dan keuangan mikro syariah?',
        ],
        'perbankan-syariah' => [
            'Tabungan wadiah dan mudharabah bedanya apa?',
            'Apa beda murabahah dengan kredit berbunga?',
            'Bagaimana asuransi syariah (takaful) bekerja?',
        ],
        'pasar-modal-syariah' => [
            'Apa itu sukuk dan reksa dana syariah?',
            'Bagaimana asuransi syariah (takaful) bekerja?',
            'Apa itu fintech syariah dan pinjol syariah?',
        ],
        'asuransi-syariah-takaful' => [
            'Apa beda wakalah dan kafalah?',
            'Bagaimana perbankan syariah bekerja?',
            'Apa itu riba, gharar, dan maysir?',
        ],
        'keuangan-mikro-bmt' => [
            'Bagaimana cara cek produk halal dan sertifikasi halal?',
            'Apa itu fintech syariah dan pinjol syariah?',
            'Bagaimana gadai emas syariah (rahn) bekerja?',
        ],
        'sertifikasi-halal' => [
            'Apa prinsip dasar ekonomi syariah?',
            'Apa itu BMT dan keuangan mikro syariah?',
            'Apa itu riba, gharar, dan maysir?',
        ],
        'fintech-syariah' => [
            'Apa itu riba, gharar, dan maysir?',
            'Bagaimana cara mulai investasi saham syariah dan sukuk?',
            'Bagaimana perbankan syariah bekerja?',
        ],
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
        'tanpa', 'saja', 'kenapa', 'mengapa', 'kapan', 'siapa',
        'dimana', 'berapa', 'bolehkah', 'secara', 'agar', 'supaya',
        'mohon', 'kak', 'min', 'bang', 'dong', 'sih', 'nih', 'deh',
        'pertanyaan', 'jawaban', 'termasuk', 'dihitung',
    ];

    /**
     * Padanan kata sehari-hari ke istilah materi, agar pertanyaan
     * awam tetap menemukan materi yang tepat. Istilah tujuan selalu
     * kata yang benar-benar muncul pada materi edukasi.
     */
    private const PADANAN = [
        'bunga' => ['riba'],
        'berbunga' => ['riba'],
        'kredit' => ['murabahah', 'riba'],
        'cicilan' => ['murabahah'],
        'angsuran' => ['murabahah'],
        'kpr' => ['murabahah', 'musyarakah'],
        'leasing' => ['ijarah', 'murabahah'],
        'motor' => ['murabahah'],
        'mobil' => ['murabahah', 'ijarah'],
        'rumah' => ['murabahah', 'musyarakah', 'ijarah'],
        'tabungan' => ['wadiah', 'mudharabah'],
        'deposito' => ['mudharabah'],
        'simpanan' => ['wadiah', 'mudharabah'],
        'giro' => ['wadiah'],
        'bonus' => ['wadiah', 'mudharabah'],
        'gadai' => ['rahn'],
        'pegadaian' => ['rahn'],
        'pinjaman' => ['qardh', 'riba'],
        'pinjol' => ['fintech'],
        'paylater' => ['fintech', 'qardh'],
        'utang' => ['qardh', 'riba'],
        'hutang' => ['qardh', 'riba'],
        'asuransi' => ['takaful', 'tabarru'],
        'premi' => ['takaful', 'tabarru'],
        'klaim' => ['takaful', 'tabarru'],
        'polis' => ['takaful'],
        'bpjs' => ['takaful'],
        'saham' => ['pasar', 'modal'],
        'reksadana' => ['reksa', 'dana'],
        'investasi' => ['pasar', 'modal', 'sukuk'],
        'obligasi' => ['sukuk', 'pasar', 'modal'],
        'dividen' => ['saham', 'pasar'],
        'kripto' => ['gharar', 'maysir', 'pasar', 'modal'],
        'crypto' => ['gharar', 'maysir', 'pasar', 'modal'],
        'bitcoin' => ['gharar', 'maysir', 'pasar', 'modal'],
        'trading' => ['pasar', 'modal', 'maysir'],
        'forex' => ['riba', 'gharar'],
        'judi' => ['maysir'],
        'taruhan' => ['maysir'],
        'slot' => ['maysir'],
        'togel' => ['maysir'],
        'undian' => ['maysir', 'gharar'],
        'mystery' => ['gharar'],
        'sewa' => ['ijarah'],
        'kontrakan' => ['ijarah'],
        'kos' => ['ijarah'],
        'upah' => ['ijarah', 'ujrah'],
        'gaji' => ['ijarah', 'zakat'],
        'jaminan' => ['kafalah', 'rahn'],
        'garansi' => ['kafalah'],
        'wakil' => ['wakalah'],
        'agen' => ['wakalah'],
        'dropship' => ['wakalah', 'salam'],
        'preorder' => ['salam', 'istishna'],
        'inden' => ['istishna', 'salam'],
        'petani' => ['salam', 'mikro'],
        'usaha' => ['mudharabah', 'musyarakah', 'mikro'],
        'warung' => ['mikro', 'bmt'],
        'koperasi' => ['bmt', 'mikro'],
        'umkm' => ['mikro', 'bmt'],
        'label' => ['sertifikasi', 'halal'],
        'sertifikat' => ['sertifikasi', 'halal'],
        'bpjph' => ['sertifikasi', 'halal'],
        'makanan' => ['halal', 'sertifikasi'],
        'haram' => ['halal'],
        'sedekah' => ['infak', 'sedekah'],
        'donasi' => ['infak', 'sedekah'],
        'nisab' => ['zakat'],
        'haul' => ['zakat'],
        'mustahik' => ['zakat'],
        'fitrah' => ['zakat'],
        'profesi' => ['zakat', 'penghasilan'],
        'nazhir' => ['wakaf'],
        'tanah' => ['wakaf'],
        'bank' => ['perbankan'],
        'fintech' => ['fintech'],
        'online' => ['fintech'],
        'aplikasi' => ['fintech'],
        'dompet' => ['fintech'],
        'wallet' => ['fintech'],
        'qris' => ['fintech'],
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
        $lanjutan = [];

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
                $lanjutan = collect(self::PERTANYAAN_LANJUTAN[$teratas['materi']['slug']] ?? [])
                    ->reject(fn ($p) => mb_strtolower($p) === mb_strtolower($pertanyaan))
                    ->take(3)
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

            $this->simpanRiwayat($request, $pertanyaan);
        }

        return view('tanya.index', [
            'pertanyaan' => $pertanyaan,
            'populer' => self::PERTANYAAN_POPULER,
            'jawaban' => $jawaban,
            'terkait' => $terkait,
            'terdekat' => $terdekat,
            'lanjutan' => $lanjutan,
            'riwayat' => $this->riwayat($request),
        ]);
    }

    /**
     * Simpan pertanyaan ke riwayat sesi: yang terbaru di depan,
     * tanpa duplikat (abaikan beda huruf besar/kecil), maksimal
     * delapan pertanyaan.
     */
    private function simpanRiwayat(Request $request, string $pertanyaan): void
    {
        $riwayat = collect($this->riwayat($request))
            ->reject(fn ($p) => mb_strtolower($p) === mb_strtolower($pertanyaan))
            ->prepend($pertanyaan)
            ->take(self::MAKS_RIWAYAT)
            ->values()
            ->all();

        $request->session()->put(self::SESI_RIWAYAT, $riwayat);
    }

    /** Riwayat pertanyaan sesi ini, terbaru dulu. */
    private function riwayat(Request $request): array
    {
        $riwayat = $request->session()->get(self::SESI_RIWAYAT, []);

        return is_array($riwayat)
            ? array_values(array_filter($riwayat, 'is_string'))
            : [];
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
