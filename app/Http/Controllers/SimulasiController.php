<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Simulasi Akad Interaktif.
 *
 * Dua simulasi dalam satu halaman, masing-masing dikirim sebagai
 * POST dengan penanda "simulasi":
 *  a. murabahah        — jual beli dengan margin terbuka dibandingkan
 *                        kredit konvensional berbunga (anuitas).
 *  b. wadiah-mudharabah — titipan wadiah dengan bonus sukarela
 *                        dibandingkan investasi mudharabah bagi hasil.
 *
 * Seluruh angka hasil adalah ilustrasi berdasarkan asumsi yang
 * diisi pengguna, bukan penawaran produk maupun janji imbal hasil.
 * Rujukan fatwa mengikuti daftar terverifikasi di App\Data\Lembaga
 * dan App\Data\MateriEdukasi: Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000
 * tentang Murabahah, No. 01/DSN-MUI/IV/2000 tentang Giro,
 * No. 02/DSN-MUI/IV/2000 tentang Tabungan, dan
 * No. 03/DSN-MUI/IV/2000 tentang Deposito.
 */
class SimulasiController extends Controller
{
    private const AWAL_MURABAHAH = [
        'harga' => 250000000,
        'uang_muka' => 50000000,
        'tenor_bulan' => 60,
        'margin_persen' => 25,
        'bunga_persen' => 9,
    ];

    private const AWAL_WADIAH = [
        'saldo' => 10000000,
        'jangka_bulan' => 12,
        'nisbah_nasabah' => 40,
        'indikasi_bagi_hasil' => 12,
        'bonus_wadiah' => 1,
    ];

    public function index()
    {
        return view('simulasi.index', [
            'inputMurabahah' => self::AWAL_MURABAHAH,
            'inputWadiah' => self::AWAL_WADIAH,
            'hasilMurabahah' => null,
            'hasilWadiah' => null,
            'aktif' => null,
        ]);
    }

    public function hitung(Request $request)
    {
        $jenis = $request->validate([
            'simulasi' => ['required', 'in:murabahah,wadiah-mudharabah'],
        ])['simulasi'];

        if ($jenis === 'murabahah') {
            $input = $request->validate([
                'harga' => ['required', 'numeric', 'min:1'],
                'uang_muka' => ['required', 'numeric', 'min:0', 'lt:harga'],
                'tenor_bulan' => ['required', 'integer', 'min:1', 'max:360'],
                'margin_persen' => ['required', 'numeric', 'min:0', 'max:200'],
                'bunga_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            ], [
                'uang_muka.lt' => 'Uang muka harus lebih kecil dari harga barang.',
                'tenor_bulan.max' => 'Tenor maksimal 360 bulan (30 tahun).',
            ]);

            return view('simulasi.index', [
                'inputMurabahah' => $input,
                'inputWadiah' => self::AWAL_WADIAH,
                'hasilMurabahah' => self::hitungMurabahah($input),
                'hasilWadiah' => null,
                'aktif' => 'murabahah',
            ]);
        }

        $input = $request->validate([
            'saldo' => ['required', 'numeric', 'min:1'],
            'jangka_bulan' => ['required', 'integer', 'min:1', 'max:120'],
            'nisbah_nasabah' => ['required', 'numeric', 'min:0', 'max:100'],
            'indikasi_bagi_hasil' => ['required', 'numeric', 'min:0', 'max:100'],
            'bonus_wadiah' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'jangka_bulan.max' => 'Jangka waktu maksimal 120 bulan (10 tahun).',
            'nisbah_nasabah.max' => 'Nisbah nasabah maksimal 100 persen.',
        ]);

        return view('simulasi.index', [
            'inputMurabahah' => self::AWAL_MURABAHAH,
            'inputWadiah' => $input,
            'hasilMurabahah' => null,
            'hasilWadiah' => self::hitungWadiahMudharabah($input),
            'aktif' => 'wadiah-mudharabah',
        ]);
    }

    /**
     * Murabahah: bank membeli barang lalu menjualnya kepada nasabah
     * dengan harga pokok + margin yang disepakati di awal; total
     * kewajiban tetap sejak akad. Margin dihitung sebagai persen
     * total dari jumlah pembiayaan (harga dikurangi uang muka)
     * selama tenor.
     *
     * Kredit konvensional: utang uang berbunga dengan angsuran
     * anuitas; bunga dihitung dari sisa pokok setiap bulan.
     */
    private static function hitungMurabahah(array $input): array
    {
        $harga = (float) $input['harga'];
        $uangMuka = (float) $input['uang_muka'];
        $tenor = (int) $input['tenor_bulan'];
        $pokok = $harga - $uangMuka;

        $margin = $pokok * (float) $input['margin_persen'] / 100;
        $totalAngsuranMurabahah = $pokok + $margin;
        $angsuranMurabahah = $totalAngsuranMurabahah / $tenor;

        $bungaBulanan = (float) $input['bunga_persen'] / 100 / 12;
        if ($bungaBulanan > 0) {
            $angsuranKonvensional = $pokok * $bungaBulanan
                / (1 - pow(1 + $bungaBulanan, -$tenor));
        } else {
            $angsuranKonvensional = $pokok / $tenor;
        }
        $totalAngsuranKonvensional = $angsuranKonvensional * $tenor;
        $totalBunga = $totalAngsuranKonvensional - $pokok;

        return [
            'pokok' => $pokok,
            'margin' => $margin,
            'angsuran_murabahah' => $angsuranMurabahah,
            'total_angsuran_murabahah' => $totalAngsuranMurabahah,
            'total_bayar_murabahah' => $uangMuka + $totalAngsuranMurabahah,
            'total_bunga' => $totalBunga,
            'angsuran_konvensional' => $angsuranKonvensional,
            'total_angsuran_konvensional' => $totalAngsuranKonvensional,
            'total_bayar_konvensional' => $uangMuka + $totalAngsuranKonvensional,
            // Positif berarti total murabahah lebih ringan dari kredit
            // konvensional pada asumsi yang diisi, dan sebaliknya.
            'selisih' => ($uangMuka + $totalAngsuranKonvensional)
                - ($uangMuka + $totalAngsuranMurabahah),
        ];
    }

    /**
     * Wadiah: titipan yang wajib dikembalikan saat diminta; bonus
     * bersifat sukarela dari bank dan tidak dijanjikan dalam akad,
     * sehingga angka bonus di sini murni ilustrasi.
     *
     * Mudharabah: dana diinvestasikan bank sebagai pengelola
     * (mudharib); hasil investasi dibagi sesuai nisbah. Indikasi
     * bagi hasil adalah asumsi hasil investasi tahunan sebelum
     * dibagi nisbah, bukan janji imbal hasil.
     */
    private static function hitungWadiahMudharabah(array $input): array
    {
        $saldo = (float) $input['saldo'];
        $bulan = (int) $input['jangka_bulan'];
        $porsiTahun = $bulan / 12;

        $hasilInvestasi = $saldo * (float) $input['indikasi_bagi_hasil'] / 100 * $porsiTahun;
        $bagiHasilNasabah = $hasilInvestasi * (float) $input['nisbah_nasabah'] / 100;
        $bagiHasilBank = $hasilInvestasi - $bagiHasilNasabah;

        $bonusWadiah = $saldo * (float) $input['bonus_wadiah'] / 100 * $porsiTahun;

        return [
            'hasil_investasi' => $hasilInvestasi,
            'bagi_hasil_nasabah' => $bagiHasilNasabah,
            'bagi_hasil_bank' => $bagiHasilBank,
            'bagi_hasil_per_bulan' => $bagiHasilNasabah / $bulan,
            'saldo_akhir_mudharabah' => $saldo + $bagiHasilNasabah,
            'bonus_wadiah' => $bonusWadiah,
            'bonus_per_bulan' => $bonusWadiah / $bulan,
            'saldo_akhir_wadiah' => $saldo + $bonusWadiah,
            // Positif berarti estimasi mudharabah lebih besar dari
            // ilustrasi bonus wadiah pada asumsi yang diisi.
            'selisih' => $bagiHasilNasabah - $bonusWadiah,
        ];
    }
}
