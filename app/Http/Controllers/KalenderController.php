<?php

namespace App\Http\Controllers;

use App\Data\Harian;
use DateTimeImmutable;
use DateTimeZone;
use App\Support\DatabaseSetup;
use Illuminate\Http\Request;

/**
 * Kalender dan Pengingat Syariah.
 *
 * Penanggalan Hijriah memakai kalender tabular (aritmetik/hisab),
 * sama dengan mekanisme data harian portal. Awal Ramadan, Syawal,
 * dan Zulhijah resmi mengikuti keputusan pemerintah melalui sidang
 * isbat Kementerian Agama, sehingga tanggal di halaman ini adalah
 * perkiraan hisab untuk perencanaan, bukan penetapan resmi.
 *
 * Pengingat haul zakat: pengguna memasukkan tanggal mulai haul dan
 * nilai harta; jatuh tempo adalah tanggal yang sama pada tahun
 * Hijriah berikutnya, dan zakat dihitung 2,5 persen bila harta
 * mencapai nisab terkini (85 gram emas dari harga emas terakhir portal).
 */
class KalenderController extends Controller
{
    private const BULAN_HIJRIAH = [
        'Muharram', 'Safar', 'Rabiulawal', 'Rabiulakhir', 'Jumadilawal',
        'Jumadilakhir', 'Rajab', 'Syaban', 'Ramadan', 'Syawal',
        'Zulkaidah', 'Zulhijah',
    ];

    private const BULAN_ID = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const HARI_ID = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    /** Hari penting Islam: [bulan Hijriah, tanggal, nama, keterangan] */
    private const HARI_PENTING = [
        [1, 1, 'Tahun Baru Hijriah', 'Awal tahun kalender Islam, 1 Muharram.'],
        [1, 10, 'Hari Asyura', '10 Muharram, dianjurkan berpuasa Asyura.'],
        [3, 12, 'Maulid Nabi Muhammad SAW', '12 Rabiulawal, kelahiran Rasulullah SAW.'],
        [7, 27, 'Isra Mikraj', '27 Rajab, perjalanan agung Rasulullah SAW.'],
        [9, 1, 'Awal Ramadan', '1 Ramadan, awal puasa wajib sebulan penuh.'],
        [9, 17, 'Nuzulul Quran', '17 Ramadan, peringatan turunnya Al-Qur\'an.'],
        [10, 1, 'Idulfitri', '1 Syawal, hari raya setelah Ramadan.'],
        [12, 9, 'Hari Arafah', '9 Zulhijah, wukuf di Arafah dan anjuran puasa Arafah.'],
        [12, 10, 'Iduladha', '10 Zulhijah, hari raya kurban.'],
    ];

    public function index()
    {
        return view('kalender.index', $this->dataHalaman());
    }

    public function haul(Request $request)
    {
        $input = $request->validate([
            'tanggal_mulai_haul' => ['required', 'date'],
            'harta_haul' => ['required', 'numeric', 'min:0'],
        ]);

        $mulai = new DateTimeImmutable($input['tanggal_mulai_haul']);
        $hijriahMulai = self::keHijriah($mulai);
        // Jatuh tempo: tanggal Hijriah yang sama tahun berikutnya.
        // Hari dibatasi 29 bila bulan tujuan pada tahun itu 29 hari.
        $hariTujuan = min($hijriahMulai['hari'], self::panjangBulan($hijriahMulai['tahun'] + 1, $hijriahMulai['bulan']));
        $jatuhTempo = self::keMasehi($hijriahMulai['tahun'] + 1, $hijriahMulai['bulan'], $hariTujuan);
        $hariIni = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
        $selisihHari = (int) $hariIni->diff($jatuhTempo)->format('%r%a');

        $hargaEmas = Harian::hargaEmas();
        $nisab = $hargaEmas !== null ? $hargaEmas * 85 : null;
        $harta = (float) $input['harta_haul'];
        $wajib = $nisab !== null && $harta >= $nisab;

        $hasilHaul = [
            'mulai_teks' => self::tanggalTeks($mulai),
            'mulai_hijriah' => self::hijriahTeks($hijriahMulai),
            'jatuh_tempo_teks' => self::tanggalTeks($jatuhTempo),
            'jatuh_tempo_hijriah' => self::hijriahTeks(['hari' => $hariTujuan, 'bulan' => $hijriahMulai['bulan'], 'tahun' => $hijriahMulai['tahun'] + 1]),
            'selisih_hari' => $selisihHari,
            'harta' => $harta,
            'nisab' => $nisab,
            'harga_emas' => $hargaEmas,
            'wajib' => $wajib,
            'zakat' => $wajib ? $harta * 0.025 : 0,
        ];
        $hasilHaul['teks_salin'] = implode("\n", array_filter([
            'Pengingat Haul Zakat',
            'Haul dimulai ' . $hasilHaul['mulai_teks'] . ' (' . $hasilHaul['mulai_hijriah'] . ').',
            'Jatuh tempo haul: ' . $hasilHaul['jatuh_tempo_teks'] . ' (' . $hasilHaul['jatuh_tempo_hijriah'] . ')'
                . ($selisihHari > 0 ? ', ' . $selisihHari . ' hari lagi.' : ($selisihHari === 0 ? ', hari ini.' : ', sudah lewat ' . abs($selisihHari) . ' hari.')),
            $nisab !== null
                ? 'Harta ' . self::rp($harta) . ', nisab terkini ' . self::rp($nisab) . ' (85 gram emas). '
                    . ($wajib ? 'Zakat yang wajib dikeluarkan 2,5% = ' . self::rp($hasilHaul['zakat']) . '.' : 'Harta belum mencapai nisab, zakat mal belum wajib.')
                : 'Harta ' . self::rp($harta) . '.',
            'Penanggalan Hijriah hisab tabular; penetapan resmi mengikuti pemerintah. Ekosistem Ekonomi Syariah: ' . route('kalender.index'),
        ]));

        // Simpan pengingat haul ke sesi agar tampil di dashboard pengguna.
        // Sisa hari dihitung ulang di dashboard dari tanggal jatuh tempo,
        // sehingga tetap akurat pada kunjungan berikutnya.
        $request->session()->put('pengingat_haul', [
            'tanggal_mulai' => $mulai->format('Y-m-d'),
            'mulai_teks' => $hasilHaul['mulai_teks'],
            'mulai_hijriah' => $hasilHaul['mulai_hijriah'],
            'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
            'jatuh_tempo_teks' => $hasilHaul['jatuh_tempo_teks'],
            'jatuh_tempo_hijriah' => $hasilHaul['jatuh_tempo_hijriah'],
            'sisa_hari' => $selisihHari,
            'harta' => $harta,
            'zakat' => $hasilHaul['zakat'],
            'nisab' => $nisab,
            'wajib' => $wajib,
            'disimpan_pada' => now('Asia/Jakarta')->translatedFormat('j F Y, H:i') . ' WIB',
        ]);

        if ($request->user() && $request->user()->hasVerifiedEmail() && DatabaseSetup::ensure()) {
            try {
                $request->user()->haulReminder()->updateOrCreate([], [
                    'tanggal_mulai' => $mulai->format('Y-m-d'),
                    'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
                    'mulai_hijriah' => $hasilHaul['mulai_hijriah'],
                    'jatuh_tempo_hijriah' => $hasilHaul['jatuh_tempo_hijriah'],
                    'harta' => $harta, 'nisab' => $nisab,
                    'zakat' => $hasilHaul['zakat'], 'wajib' => $wajib,
                ]);
            } catch (\Throwable $e) { /* hasil tetap tampil */ }
        }

        return view('kalender.index', $this->dataHalaman([
            'inputHaul' => $input,
            'hasilHaul' => $hasilHaul,
        ]));
    }

    private function dataHalaman(array $timpa = []): array
    {
        $hariIni = new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta'));
        $hijriah = self::keHijriah($hariIni);

        // Hitung mundur Ramadan, Idulfitri, Iduladha berikutnya.
        $hitungMundur = [];
        foreach ([[9, 1, 'Ramadan'], [10, 1, 'Idulfitri'], [12, 10, 'Iduladha']] as [$bulan, $hari, $nama]) {
            $tahun = $hijriah['tahun'];
            $tanggal = self::keMasehi($tahun, $bulan, $hari);
            if ($tanggal < $hariIni) {
                $tahun++;
                $tanggal = self::keMasehi($tahun, $bulan, $hari);
            }
            $hitungMundur[] = [
                'nama' => $nama,
                'hijriah' => $hari . ' ' . self::BULAN_HIJRIAH[$bulan - 1] . ' ' . $tahun . ' H',
                'masehi' => self::tanggalTeks($tanggal),
                'hari_lagi' => (int) $hariIni->diff($tanggal)->format('%a'),
            ];
        }

        // Hari penting terdekat berikutnya (12 bulan Hijriah ke depan).
        $hariPenting = [];
        foreach (self::HARI_PENTING as [$bulan, $hari, $nama, $keterangan]) {
            $tahun = $hijriah['tahun'];
            $tanggal = self::keMasehi($tahun, $bulan, $hari);
            if ($tanggal < $hariIni) {
                $tahun++;
                $tanggal = self::keMasehi($tahun, $bulan, $hari);
            }
            $hariPenting[] = [
                'nama' => $nama,
                'keterangan' => $keterangan,
                'hijriah' => $hari . ' ' . self::BULAN_HIJRIAH[$bulan - 1] . ' ' . $tahun . ' H',
                'masehi' => self::tanggalTeks($tanggal),
                'hari_lagi' => (int) $hariIni->diff($tanggal)->format('%a'),
                'urut' => $tanggal->format('Ymd'),
            ];
        }
        usort($hariPenting, fn ($a, $b) => strcmp($a['urut'], $b['urut']));

        $hargaEmas = Harian::hargaEmas();

        return array_merge([
            'hariIniTeks' => self::tanggalTeks($hariIni),
            'hijriahTeks' => self::hijriahTeks($hijriah),
            'hitungMundur' => $hitungMundur,
            'hariPenting' => $hariPenting,
            'nisab' => $hargaEmas !== null ? $hargaEmas * 85 : null,
            'hargaEmas' => $hargaEmas,
            'inputHaul' => ['tanggal_mulai_haul' => $hariIni->format('Y-m-d'), 'harta_haul' => 250000000],
            'hasilHaul' => null,
        ], $timpa);
    }

    /** Masehi -> Hijriah tabular (algoritme Kuwaiti, sama dengan data harian). */
    private static function keHijriah(DateTimeImmutable $dt): array
    {
        $y = (int) $dt->format('Y');
        $m = (int) $dt->format('n');
        $d = (int) $dt->format('j');
        if ($m < 3) {
            $y--;
            $m += 12;
        }
        $a = intdiv($y, 100);
        $b = 2 - $a + intdiv($a, 4);
        $jd = (int) (365.25 * ($y + 4716)) + (int) (30.6001 * ($m + 1)) + $d + $b - 1524;
        $l = $jd - 1948440 + 10632;
        $n = intdiv($l - 1, 10631);
        $l = $l - 10631 * $n + 354;
        $j = intdiv(10985 - $l, 5316) * intdiv(50 * $l, 17719)
            + intdiv($l, 5670) * intdiv(43 * $l, 15238);
        $l = $l - intdiv(30 - $j, 15) * intdiv(17719 * $j, 50)
            - intdiv($j, 16) * intdiv(15238 * $j, 43) + 29;
        $bulan = intdiv(24 * $l, 709);
        $hari = $l - intdiv(709 * $bulan, 24);
        $tahun = 30 * $n + $j - 30;
        return ['hari' => $hari, 'bulan' => $bulan, 'tahun' => $tahun];
    }

    /** Hijriah tabular -> Masehi. */
    private static function keMasehi(int $tahun, int $bulan, int $hari): DateTimeImmutable
    {
        $jd = $hari + (int) ceil(29.5 * ($bulan - 1)) + ($tahun - 1) * 354
            + intdiv(3 + 11 * $tahun, 30) + 1948440 - 1;
        // Julian day -> tanggal Masehi (Fliegel-Van Flandern)
        $l = $jd + 68569;
        $n = intdiv(4 * $l, 146097);
        $l = $l - intdiv(146097 * $n + 3, 4);
        $i = intdiv(4000 * ($l + 1), 1461001);
        $l = $l - intdiv(1461 * $i, 4) + 31;
        $j = intdiv(80 * $l, 2447);
        $d = $l - intdiv(2447 * $j, 80);
        $l = intdiv($j, 11);
        $m = $j + 2 - 12 * $l;
        $y = 100 * ($n - 49) + $i + $l;
        return new DateTimeImmutable(sprintf('%04d-%02d-%02d', $y, $m, $d));
    }

    /** Panjang bulan Hijriah tabular: ganjil 30, genap 29, Zulhijah 30 pada tahun kabisat. */
    private static function panjangBulan(int $tahun, int $bulan): int
    {
        if ($bulan === 12) {
            $kabisat = in_array((($tahun - 1) % 30) + 1, [2, 5, 7, 10, 13, 16, 18, 21, 24, 26, 29], true);
            return $kabisat ? 30 : 29;
        }
        return $bulan % 2 === 1 ? 30 : 29;
    }

    private static function hijriahTeks(array $h): string
    {
        return $h['hari'] . ' ' . self::BULAN_HIJRIAH[$h['bulan'] - 1] . ' ' . $h['tahun'] . ' H';
    }

    private static function tanggalTeks(DateTimeImmutable $dt): string
    {
        return self::HARI_ID[(int) $dt->format('N') - 1] . ', ' . $dt->format('j')
            . ' ' . self::BULAN_ID[(int) $dt->format('n') - 1] . ' ' . $dt->format('Y');
    }

    private static function rp(float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
