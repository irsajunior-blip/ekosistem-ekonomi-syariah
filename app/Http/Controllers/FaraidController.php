<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Kalkulator Faraid (waris Islam) untuk ahli waris inti:
 * suami, istri, anak laki-laki, anak perempuan, ayah, ibu,
 * saudara laki-laki kandung, dan saudara perempuan kandung.
 *
 * Kaidah yang diterapkan (mayoritas ulama faraid):
 *  - Suami 1/2 (tanpa anak) atau 1/4 (ada anak); istri bersama-sama
 *    1/4 (tanpa anak) atau 1/8 (ada anak). QS An-Nisa [4]:12.
 *  - Anak perempuan tanpa anak laki-laki: seorang 1/2, dua atau
 *    lebih bersama-sama 2/3. Bersama anak laki-laki menjadi
 *    ashabah dengan perbandingan laki-laki : perempuan = 2 : 1.
 *    QS An-Nisa [4]:11.
 *  - Ayah 1/6 bila ada anak, ditambah sisa bila tidak ada anak
 *    laki-laki; tanpa anak ayah menerima sisa. Ibu 1/6 bila ada
 *    anak atau dua saudara atau lebih, selain itu 1/3, kecuali
 *    kasus umariyyah (pasangan + ibu + ayah tanpa anak): ibu
 *    menerima 1/3 dari sisa setelah bagian pasangan.
 *    QS An-Nisa [4]:11.
 *  - Saudara kandung terhalang (mahjub) oleh anak laki-laki dan
 *    ayah. Saudara perempuan kandung tanpa saudara laki-laki dan
 *    tanpa anak: seorang 1/2, dua atau lebih 2/3; bersama anak
 *    perempuan menjadi ashabah ma'al ghair menerima sisa.
 *    Bersama saudara laki-laki kandung menjadi ashabah 2 : 1.
 *    QS An-Nisa [4]:176.
 *  - 'Aul: bila jumlah bagian pasti melebihi harta, seluruh bagian
 *    dikurangi proporsional. Radd: bila ada sisa dan tidak ada
 *    ashabah, sisa dikembalikan proporsional kepada ahli waris
 *    bagian pasti selain pasangan.
 *
 * Di luar cakupan (dinyatakan jujur di halaman): kakek/nenek,
 * cucu, saudara seayah/seibu, paman, dzawil arham, wasiat wajibah,
 * dan sengketa status ahli waris — diarahkan kepada ahli faraid
 * atau Pengadilan Agama.
 */
class FaraidController extends Controller
{
    private const AWAL = [
        'harta_kotor' => 600000000,
        'utang' => 50000000,
        'wasiat' => 0,
        'suami' => 0,
        'istri' => 1,
        'anak_laki' => 1,
        'anak_perempuan' => 1,
        'ayah' => 1,
        'ibu' => 1,
        'saudara_laki' => 0,
        'saudara_perempuan' => 0,
    ];

    public function index()
    {
        return view('faraid.index', ['input' => self::AWAL, 'hasil' => null]);
    }

    public function hitung(Request $request)
    {
        $input = $request->validate([
            'harta_kotor' => ['required', 'numeric', 'min:1'],
            'utang' => ['required', 'numeric', 'min:0'],
            'wasiat' => ['required', 'numeric', 'min:0'],
            'suami' => ['required', 'integer', 'in:0,1'],
            'istri' => ['required', 'integer', 'min:0', 'max:4'],
            'anak_laki' => ['required', 'integer', 'min:0', 'max:30'],
            'anak_perempuan' => ['required', 'integer', 'min:0', 'max:30'],
            'ayah' => ['required', 'integer', 'in:0,1'],
            'ibu' => ['required', 'integer', 'in:0,1'],
            'saudara_laki' => ['required', 'integer', 'min:0', 'max:30'],
            'saudara_perempuan' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        if ($input['suami'] > 0 && $input['istri'] > 0) {
            throw ValidationException::withMessages([
                'istri' => 'Pewaris tidak dapat meninggalkan suami dan istri sekaligus; pilih salah satu sesuai jenis kelamin pewaris.',
            ]);
        }
        $totalAhli = $input['suami'] + $input['istri'] + $input['anak_laki']
            + $input['anak_perempuan'] + $input['ayah'] + $input['ibu']
            + $input['saudara_laki'] + $input['saudara_perempuan'];
        if ($totalAhli === 0) {
            throw ValidationException::withMessages([
                'anak_laki' => 'Isi minimal satu ahli waris yang masih hidup.',
            ]);
        }
        $setelahUtang = (float) $input['harta_kotor'] - (float) $input['utang'];
        if ($setelahUtang <= 0) {
            throw ValidationException::withMessages([
                'utang' => 'Utang dan kewajiban pewaris sama besar atau melebihi harta; tidak ada harta yang dibagikan sebelum utang dilunasi.',
            ]);
        }
        // Wasiat kepada bukan ahli waris maksimal sepertiga harta
        // setelah utang (HR Bukhari-Muslim tentang wasiat Sa'ad).
        if ((float) $input['wasiat'] > $setelahUtang / 3 + 0.5) {
            throw ValidationException::withMessages([
                'wasiat' => 'Wasiat kepada bukan ahli waris maksimal sepertiga harta setelah utang, yaitu ' . self::rp($setelahUtang / 3) . ' pada isian Anda.',
            ]);
        }

        return view('faraid.index', [
            'input' => $input,
            'hasil' => self::hitungFaraid($input),
        ]);
    }

    private static function hitungFaraid(array $in): array
    {
        $hartaKotor = (float) $in['harta_kotor'];
        $utang = (float) $in['utang'];
        $wasiat = (float) $in['wasiat'];
        $bersih = $hartaKotor - $utang - $wasiat;

        $suami = (int) $in['suami'];
        $istri = (int) $in['istri'];
        $anakL = (int) $in['anak_laki'];
        $anakP = (int) $in['anak_perempuan'];
        $ayah = (int) $in['ayah'];
        $ibu = (int) $in['ibu'];
        $sdrL = (int) $in['saudara_laki'];
        $sdrP = (int) $in['saudara_perempuan'];

        $adaAnak = ($anakL + $anakP) > 0;
        $jumlahSaudara = $sdrL + $sdrP;
        $saudaraTerhalang = $anakL > 0 || $ayah > 0;

        // Baris hasil: kunci => [nama, jumlah orang, bagian (pecahan
        // dari harta bersih), keterangan kaidah]
        $baris = [];
        $tetap = [];   // kunci => pecahan bagian pasti
        $catatan = [];

        // Pasangan
        if ($suami > 0) {
            $tetap['suami'] = $adaAnak ? 1 / 4 : 1 / 2;
            $baris['suami'] = ['Suami', 1, $adaAnak
                ? 'Seperempat karena pewaris meninggalkan anak (QS An-Nisa [4]:12).'
                : 'Setengah karena pewaris tidak meninggalkan anak (QS An-Nisa [4]:12).'];
        }
        if ($istri > 0) {
            $tetap['istri'] = $adaAnak ? 1 / 8 : 1 / 4;
            $baris['istri'] = [$istri > 1 ? 'Istri (' . $istri . ' orang, dibagi rata)' : 'Istri', $istri, $adaAnak
                ? 'Seperdelapan bersama-sama karena pewaris meninggalkan anak (QS An-Nisa [4]:12).'
                : 'Seperempat bersama-sama karena pewaris tidak meninggalkan anak (QS An-Nisa [4]:12).'];
        }

        // Ibu
        $umariyyah = !$adaAnak && $ayah > 0 && $ibu > 0 && ($suami > 0 || $istri > 0)
            && $jumlahSaudara < 2;
        if ($ibu > 0) {
            if ($adaAnak || $jumlahSaudara >= 2) {
                $tetap['ibu'] = 1 / 6;
                $baris['ibu'] = ['Ibu', 1, 'Seperenam karena pewaris meninggalkan anak atau dua saudara atau lebih (QS An-Nisa [4]:11).'];
            } elseif ($umariyyah) {
                $bagianPasangan = $tetap['suami'] ?? $tetap['istri'];
                $tetap['ibu'] = (1 - $bagianPasangan) / 3;
                $baris['ibu'] = ['Ibu', 1, 'Sepertiga dari sisa setelah bagian pasangan, sesuai kaidah umariyyah agar bagian ayah tidak lebih kecil dari ibu.'];
                $catatan[] = 'Kasus ini termasuk umariyyah: pasangan, ibu, dan ayah tanpa anak. Ibu menerima sepertiga dari sisa, ayah menerima sisanya.';
            } else {
                $tetap['ibu'] = 1 / 3;
                $baris['ibu'] = ['Ibu', 1, 'Sepertiga karena pewaris tidak meninggalkan anak dan tidak ada dua saudara atau lebih (QS An-Nisa [4]:11).'];
            }
        }

        // Ayah: bagian pasti 1/6 bila ada anak
        if ($ayah > 0 && $adaAnak) {
            $tetap['ayah'] = 1 / 6;
            $baris['ayah'] = ['Ayah', 1, 'Seperenam karena pewaris meninggalkan anak (QS An-Nisa [4]:11)'
                . ($anakL === 0 ? ', ditambah sisa sebagai ashabah karena tidak ada anak laki-laki.' : '.')];
        } elseif ($ayah > 0) {
            $baris['ayah'] = ['Ayah', 1, 'Menerima sisa sebagai ashabah karena pewaris tidak meninggalkan anak.'];
        }

        // Anak perempuan tanpa anak laki-laki: bagian pasti
        if ($anakP > 0 && $anakL === 0) {
            $tetap['anak_perempuan'] = $anakP === 1 ? 1 / 2 : 2 / 3;
            $baris['anak_perempuan'] = ['Anak perempuan (' . $anakP . ' orang, dibagi rata)', $anakP, $anakP === 1
                ? 'Setengah untuk seorang anak perempuan tanpa anak laki-laki (QS An-Nisa [4]:11).'
                : 'Dua pertiga bersama-sama untuk dua anak perempuan atau lebih tanpa anak laki-laki (QS An-Nisa [4]:11).'];
        }

        // Saudara kandung
        if ($jumlahSaudara > 0 && $saudaraTerhalang) {
            $penghalang = $anakL > 0 ? 'anak laki-laki' : 'ayah';
            if ($sdrL > 0) {
                $baris['saudara_laki'] = ['Saudara laki-laki kandung (' . $sdrL . ' orang)', $sdrL,
                    'Terhalang (mahjub) oleh ' . $penghalang . ', sehingga tidak menerima bagian.'];
            }
            if ($sdrP > 0) {
                $baris['saudara_perempuan'] = ['Saudara perempuan kandung (' . $sdrP . ' orang)', $sdrP,
                    'Terhalang (mahjub) oleh ' . $penghalang . ', sehingga tidak menerima bagian.'];
            }
            $catatan[] = 'Saudara kandung terhalang oleh ' . $penghalang . ' menurut kaidah hijab dalam faraid.';
        } elseif ($sdrP > 0 && $sdrL === 0 && $anakP === 0) {
            // Kalalah: saudara perempuan tanpa saudara laki-laki,
            // tanpa anak, tanpa ayah.
            $tetap['saudara_perempuan'] = $sdrP === 1 ? 1 / 2 : 2 / 3;
            $baris['saudara_perempuan'] = ['Saudara perempuan kandung (' . $sdrP . ' orang, dibagi rata)', $sdrP, $sdrP === 1
                ? 'Setengah untuk seorang saudara perempuan kandung dalam keadaan kalalah (QS An-Nisa [4]:176).'
                : 'Dua pertiga bersama-sama untuk dua saudara perempuan kandung atau lebih dalam keadaan kalalah (QS An-Nisa [4]:176).'];
        }

        $totalTetap = array_sum($tetap);
        $bagian = $tetap;
        $sisaTakTerbagi = 0.0;

        if ($totalTetap > 1 + 1e-9) {
            // 'Aul: kurangi seluruh bagian pasti secara proporsional.
            foreach ($bagian as $k => $v) {
                $bagian[$k] = $v / $totalTetap;
            }
            $catatan[] = 'Terjadi \'aul: jumlah bagian pasti melebihi harta, sehingga seluruh bagian dikurangi secara proporsional agar totalnya tepat sebesar harta bersih.';
        } else {
            $sisa = 1 - $totalTetap;
            if ($sisa > 1e-9) {
                if ($anakL > 0) {
                    // Ashabah anak: laki-laki : perempuan = 2 : 1
                    $satuan = $anakL * 2 + $anakP;
                    $bagian['anak_laki'] = $sisa * 2 * $anakL / $satuan;
                    $baris['anak_laki'] = ['Anak laki-laki (' . $anakL . ' orang, dibagi rata)', $anakL,
                        'Ashabah menerima sisa, dengan perbandingan bagian laki-laki dua kali perempuan (QS An-Nisa [4]:11).'];
                    if ($anakP > 0) {
                        $bagian['anak_perempuan'] = $sisa * $anakP / $satuan;
                        $baris['anak_perempuan'] = ['Anak perempuan (' . $anakP . ' orang, dibagi rata)', $anakP,
                            'Ashabah bersama anak laki-laki, bagian seorang perempuan setengah bagian seorang laki-laki (QS An-Nisa [4]:11).'];
                    }
                } elseif ($ayah > 0) {
                    $bagian['ayah'] = ($bagian['ayah'] ?? 0) + $sisa;
                } elseif (!$saudaraTerhalang && $sdrL > 0) {
                    $satuan = $sdrL * 2 + $sdrP;
                    $bagian['saudara_laki'] = $sisa * 2 * $sdrL / $satuan;
                    $baris['saudara_laki'] = ['Saudara laki-laki kandung (' . $sdrL . ' orang, dibagi rata)', $sdrL,
                        'Ashabah menerima sisa dalam keadaan kalalah (QS An-Nisa [4]:176).'];
                    if ($sdrP > 0) {
                        $bagian['saudara_perempuan'] = $sisa * $sdrP / $satuan;
                        $baris['saudara_perempuan'] = ['Saudara perempuan kandung (' . $sdrP . ' orang, dibagi rata)', $sdrP,
                            'Ashabah bersama saudara laki-laki kandung, perbandingan laki-laki dua kali perempuan (QS An-Nisa [4]:176).'];
                    }
                } elseif (!$saudaraTerhalang && $sdrP > 0 && $anakP > 0) {
                    // Ashabah ma'al ghair: saudara perempuan bersama
                    // anak perempuan menerima sisa.
                    $bagian['saudara_perempuan'] = $sisa;
                    $baris['saudara_perempuan'] = ['Saudara perempuan kandung (' . $sdrP . ' orang, dibagi rata)', $sdrP,
                        'Ashabah ma\'al ghair: menerima sisa bersama anak perempuan, sesuai kaidah faraid.'];
                } else {
                    // Radd: sisa kembali proporsional kepada ahli
                    // waris bagian pasti selain pasangan.
                    $penerimaRadd = array_filter($tetap, fn ($k) => !in_array($k, ['suami', 'istri'], true), ARRAY_FILTER_USE_KEY);
                    $totalRadd = array_sum($penerimaRadd);
                    if ($totalRadd > 0) {
                        foreach ($penerimaRadd as $k => $v) {
                            $bagian[$k] += $sisa * $v / $totalRadd;
                        }
                        $catatan[] = 'Terjadi radd: sisa harta dikembalikan secara proporsional kepada ahli waris bagian pasti selain pasangan, karena tidak ada ashabah.';
                    } else {
                        $sisaTakTerbagi = $sisa;
                        $catatan[] = 'Sisa harta tidak terbagi kepada ahli waris yang diisi; menurut kaidah faraid sisa tersebut diserahkan kepada baitul mal atau kemaslahatan umat melalui lembaga yang berwenang.';
                    }
                }
            }
        }

        // Susun baris akhir mengikuti urutan yang mudah dibaca.
        $urutan = ['suami', 'istri', 'anak_laki', 'anak_perempuan', 'ayah', 'ibu', 'saudara_laki', 'saudara_perempuan'];
        $hasilBaris = [];
        foreach ($urutan as $k) {
            if (!isset($baris[$k])) {
                continue;
            }
            $pecahan = $bagian[$k] ?? 0.0;
            $hasilBaris[] = [
                'nama' => $baris[$k][0],
                'jumlah' => $baris[$k][1],
                'pecahan' => $pecahan,
                'persen' => $pecahan * 100,
                'nominal' => $pecahan * $bersih,
                'per_orang' => $baris[$k][1] > 0 ? $pecahan * $bersih / $baris[$k][1] : 0,
                'keterangan' => $baris[$k][2],
            ];
        }

        $teks = [
            'Pembagian Waris (Faraid)',
            'Harta kotor ' . self::rp($hartaKotor) . ', utang/kewajiban ' . self::rp($utang)
                . ', wasiat ' . self::rp($wasiat) . ', harta bersih yang dibagikan ' . self::rp($bersih) . '.',
        ];
        foreach ($hasilBaris as $b) {
            $teks[] = '- ' . $b['nama'] . ': ' . number_format($b['persen'], 2, ',', '.') . '% = ' . self::rp($b['nominal'])
                . ($b['jumlah'] > 1 && $b['nominal'] > 0 ? ' (' . self::rp($b['per_orang']) . ' per orang)' : '');
        }
        if ($sisaTakTerbagi > 0) {
            $teks[] = '- Sisa untuk baitul mal/kemaslahatan: ' . self::rp($sisaTakTerbagi * $bersih);
        }
        $teks[] = 'Dalil: QS An-Nisa [4]:11-12 dan [4]:176. Hasil hitung awal untuk ahli waris inti; kasus kompleks konsultasikan kepada ahli faraid atau Pengadilan Agama.';
        $teks[] = 'Hitung di Ekosistem Ekonomi Syariah: ' . route('faraid.index');

        return [
            'harta_kotor' => $hartaKotor,
            'utang' => $utang,
            'wasiat' => $wasiat,
            'bersih' => $bersih,
            'baris' => $hasilBaris,
            'sisa_tak_terbagi' => $sisaTakTerbagi * $bersih,
            'catatan' => $catatan,
            'teks_salin' => implode("\n", $teks),
        ];
    }

    private static function rp(float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
