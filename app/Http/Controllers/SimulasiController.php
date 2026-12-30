<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Simulasi Akad Interaktif.
 *
 * Empat simulasi dalam satu halaman, masing-masing dikirim sebagai
 * POST dengan penanda "simulasi":
 *  a. murabahah         — jual beli dengan margin terbuka dibandingkan
 *                         kredit konvensional berbunga (anuitas),
 *                         lengkap dengan tabel angsuran per bulan.
 *  b. wadiah-mudharabah — titipan wadiah dengan bonus sukarela
 *                         dibandingkan investasi mudharabah bagi hasil.
 *  c. bagi-hasil-usaha  — pembiayaan usaha musyarakah dan mudharabah:
 *                         modal, nisbah, dan asumsi keuntungan bulanan
 *                         yang dinyatakan jelas sebagai ilustrasi.
 *  d. ijarah            — sewa manfaat aset: nilai aset, uang muka
 *                         bila ada, tenor, ujrah bulanan, dan total.
 *
 * Setiap hasil disertai ringkasan siap salin. Seluruh angka hasil
 * adalah ilustrasi berdasarkan asumsi yang diisi pengguna, bukan
 * penawaran produk maupun janji imbal hasil.
 *
 * Rujukan dalil mengikuti materi edukasi terverifikasi di
 * App\Data\MateriEdukasi: QS Al-Baqarah [2]:275 dan Fatwa DSN-MUI
 * No. 04/DSN-MUI/IV/2000 tentang Murabahah; No. 01/DSN-MUI/IV/2000
 * tentang Giro, No. 02/DSN-MUI/IV/2000 tentang Tabungan, dan
 * No. 03/DSN-MUI/IV/2000 tentang Deposito; QS An-Nisa [4]:29,
 * No. 07/DSN-MUI/IV/2000 tentang Pembiayaan Mudharabah, dan
 * No. 08/DSN-MUI/IV/2000 tentang Pembiayaan Musyarakah;
 * QS Al-Qasas [28]:26 dan No. 09/DSN-MUI/IV/2000 tentang
 * Pembiayaan Ijarah.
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

    private const AWAL_BAGI_HASIL = [
        'akad_usaha' => 'musyarakah',
        'modal_lembaga' => 70000000,
        'modal_pengusaha' => 30000000,
        'nisbah_lembaga' => 60,
        'keuntungan_bulanan' => 5000000,
        'jangka_usaha_bulan' => 12,
    ];

    private const AWAL_IJARAH = [
        'nilai_aset' => 120000000,
        'uang_muka_ijarah' => 20000000,
        'tenor_ijarah' => 36,
        'margin_sewa_persen' => 18,
        'akhir_ijarah' => 'imbt',
    ];

    public function index()
    {
        return view('simulasi.index', $this->dataHalaman());
    }

    public function hitung(Request $request)
    {
        $jenis = $request->validate([
            'simulasi' => ['required', 'in:murabahah,wadiah-mudharabah,bagi-hasil-usaha,ijarah'],
        ])['simulasi'];

        return match ($jenis) {
            'murabahah' => $this->hitungMurabahahRequest($request),
            'wadiah-mudharabah' => $this->hitungWadiahRequest($request),
            'bagi-hasil-usaha' => $this->hitungBagiHasilRequest($request),
            'ijarah' => $this->hitungIjarahRequest($request),
        };
    }

    /** Data awal halaman; hasil yang baru dihitung menimpanya. */
    private function dataHalaman(array $timpa = []): array
    {
        return array_merge([
            'inputMurabahah' => self::AWAL_MURABAHAH,
            'inputWadiah' => self::AWAL_WADIAH,
            'inputBagiHasil' => self::AWAL_BAGI_HASIL,
            'inputIjarah' => self::AWAL_IJARAH,
            'hasilMurabahah' => null,
            'hasilWadiah' => null,
            'hasilBagiHasil' => null,
            'hasilIjarah' => null,
            'aktif' => null,
        ], $timpa);
    }

    private function hitungMurabahahRequest(Request $request)
    {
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

        return view('simulasi.index', $this->dataHalaman([
            'inputMurabahah' => $input,
            'hasilMurabahah' => self::hitungMurabahah($input),
            'aktif' => 'murabahah',
        ]));
    }

    private function hitungWadiahRequest(Request $request)
    {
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

        return view('simulasi.index', $this->dataHalaman([
            'inputWadiah' => $input,
            'hasilWadiah' => self::hitungWadiahMudharabah($input),
            'aktif' => 'wadiah-mudharabah',
        ]));
    }

    private function hitungBagiHasilRequest(Request $request)
    {
        $input = $request->validate([
            'akad_usaha' => ['required', 'in:musyarakah,mudharabah'],
            'modal_lembaga' => ['required', 'numeric', 'min:1'],
            'modal_pengusaha' => ['required', 'numeric', 'min:0'],
            'nisbah_lembaga' => ['required', 'numeric', 'min:0', 'max:100'],
            'keuntungan_bulanan' => ['required', 'numeric', 'min:0'],
            'jangka_usaha_bulan' => ['required', 'integer', 'min:1', 'max:120'],
        ], [
            'nisbah_lembaga.max' => 'Nisbah lembaga maksimal 100 persen.',
            'jangka_usaha_bulan.max' => 'Jangka usaha maksimal 120 bulan (10 tahun).',
        ]);

        // Kaidah akad: musyarakah mewajibkan kedua pihak menyetor
        // modal; mudharabah modalnya dari pemilik modal (lembaga),
        // pengusaha menyumbang pengelolaan.
        if ($input['akad_usaha'] === 'musyarakah' && (float) $input['modal_pengusaha'] <= 0) {
            throw ValidationException::withMessages([
                'modal_pengusaha' => 'Pada musyarakah kedua pihak menyetor modal; isi modal pengusaha lebih dari nol, atau pilih akad mudharabah.',
            ]);
        }
        if ($input['akad_usaha'] === 'mudharabah' && (float) $input['modal_pengusaha'] > 0) {
            throw ValidationException::withMessages([
                'modal_pengusaha' => 'Pada mudharabah modal seluruhnya dari pemilik modal; kosongkan modal pengusaha (isi 0), atau pilih akad musyarakah bila pengusaha ikut menyetor modal.',
            ]);
        }

        return view('simulasi.index', $this->dataHalaman([
            'inputBagiHasil' => $input,
            'hasilBagiHasil' => self::hitungBagiHasilUsaha($input),
            'aktif' => 'bagi-hasil-usaha',
        ]));
    }

    private function hitungIjarahRequest(Request $request)
    {
        $input = $request->validate([
            'nilai_aset' => ['required', 'numeric', 'min:1'],
            'uang_muka_ijarah' => ['required', 'numeric', 'min:0', 'lt:nilai_aset'],
            'tenor_ijarah' => ['required', 'integer', 'min:1', 'max:360'],
            'margin_sewa_persen' => ['required', 'numeric', 'min:0', 'max:200'],
            'akhir_ijarah' => ['required', 'in:murni,imbt'],
        ], [
            'uang_muka_ijarah.lt' => 'Uang muka harus lebih kecil dari nilai aset.',
            'tenor_ijarah.max' => 'Tenor maksimal 360 bulan (30 tahun).',
        ]);

        return view('simulasi.index', $this->dataHalaman([
            'inputIjarah' => $input,
            'hasilIjarah' => self::hitungIjarah($input),
            'aktif' => 'ijarah',
        ]));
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
     *
     * Jadwal angsuran murabahah per bulan disertakan: angsuran tetap,
     * kumulatif terbayar, dan sisa kewajiban yang menurun lurus
     * karena total kewajiban sudah pasti sejak akad.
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

        $jadwal = [];
        for ($bulan = 1; $bulan <= $tenor; $bulan++) {
            $kumulatif = $angsuranMurabahah * $bulan;
            $jadwal[] = [
                'bulan' => $bulan,
                'angsuran' => $angsuranMurabahah,
                'kumulatif' => $kumulatif,
                'sisa' => max(0.0, $totalAngsuranMurabahah - $kumulatif),
            ];
        }

        $hasil = [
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
            'jadwal' => $jadwal,
        ];

        $hasil['teks_salin'] = implode("\n", [
            'Simulasi Murabahah vs Kredit Konvensional',
            'Harga barang ' . self::rp($harga) . ', uang muka ' . self::rp($uangMuka) . ', pembiayaan ' . self::rp($pokok) . ' selama ' . $tenor . ' bulan.',
            'Murabahah: margin total ' . self::persen($input['margin_persen']) . ' (' . self::rp($margin) . '), angsuran ' . self::rp($angsuranMurabahah) . '/bulan, total bayar ' . self::rp($hasil['total_bayar_murabahah']) . '.',
            'Kredit konvensional: bunga ' . self::persen($input['bunga_persen']) . '/tahun, angsuran ' . self::rp($angsuranKonvensional) . '/bulan, total bayar ' . self::rp($hasil['total_bayar_konvensional']) . '.',
            'Ilustrasi berdasarkan asumsi yang diisi, bukan penawaran produk. Hitung di Ekosistem Ekonomi Syariah: ' . route('simulasi.index'),
        ]);

        return $hasil;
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

        $hasil = [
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

        $hasil['teks_salin'] = implode("\n", [
            'Simulasi Wadiah vs Mudharabah',
            'Saldo rata-rata ' . self::rp($saldo) . ' selama ' . $bulan . ' bulan.',
            'Mudharabah: nisbah nasabah ' . self::persen($input['nisbah_nasabah']) . ', asumsi hasil investasi ' . self::persen($input['indikasi_bagi_hasil']) . '/tahun, estimasi bagi hasil nasabah ' . self::rp($bagiHasilNasabah) . ' (' . self::rp($hasil['bagi_hasil_per_bulan']) . '/bulan).',
            'Wadiah: ilustrasi bonus sukarela ' . self::persen($input['bonus_wadiah']) . '/tahun sebesar ' . self::rp($bonusWadiah) . ', tidak dijanjikan dalam akad.',
            'Ilustrasi berdasarkan asumsi yang diisi, bukan janji imbal hasil. Hitung di Ekosistem Ekonomi Syariah: ' . route('simulasi.index'),
        ]);

        return $hasil;
    }

    /**
     * Pembiayaan usaha bagi hasil.
     *
     * Musyarakah: lembaga dan pengusaha sama-sama menyetor modal;
     * keuntungan dibagi sesuai nisbah kesepakatan (tidak harus sama
     * dengan porsi modal), kerugian ditanggung sesuai porsi modal.
     *
     * Mudharabah: modal seluruhnya dari lembaga sebagai shahibul mal,
     * pengusaha sebagai mudharib mengelola usaha; keuntungan dibagi
     * sesuai nisbah, kerugian finansial ditanggung pemilik modal
     * kecuali terbukti kelalaian atau pelanggaran pengelola.
     *
     * Keuntungan bulanan adalah asumsi ilustratif yang diisi
     * pengguna untuk memahami cara hitung, bukan janji hasil usaha.
     * Contoh skenario rugi memakai kerugian ilustratif 10 persen
     * dari modal total agar kaidah penanggungan rugi terlihat angka.
     */
    private static function hitungBagiHasilUsaha(array $input): array
    {
        $akad = $input['akad_usaha'];
        $modalLembaga = (float) $input['modal_lembaga'];
        $modalPengusaha = (float) $input['modal_pengusaha'];
        $modalTotal = $modalLembaga + $modalPengusaha;
        $nisbahLembaga = (float) $input['nisbah_lembaga'];
        $keuntunganBulanan = (float) $input['keuntungan_bulanan'];
        $bulan = (int) $input['jangka_usaha_bulan'];

        $bagiLembagaPerBulan = $keuntunganBulanan * $nisbahLembaga / 100;
        $bagiPengusahaPerBulan = $keuntunganBulanan - $bagiLembagaPerBulan;
        $totalKeuntungan = $keuntunganBulanan * $bulan;

        // Contoh skenario rugi ilustratif 10 persen modal total.
        $contohRugi = $modalTotal * 0.10;
        if ($akad === 'musyarakah') {
            $rugiLembaga = $contohRugi * $modalLembaga / $modalTotal;
            $rugiPengusaha = $contohRugi - $rugiLembaga;
        } else {
            $rugiLembaga = $contohRugi;
            $rugiPengusaha = 0.0;
        }

        $hasil = [
            'akad' => $akad,
            'modal_total' => $modalTotal,
            'porsi_modal_lembaga' => $modalTotal > 0 ? $modalLembaga / $modalTotal * 100 : 0,
            'porsi_modal_pengusaha' => $modalTotal > 0 ? $modalPengusaha / $modalTotal * 100 : 0,
            'nisbah_pengusaha' => 100 - $nisbahLembaga,
            'keuntungan_persen_modal' => $modalTotal > 0 ? $keuntunganBulanan / $modalTotal * 100 : 0,
            'bagi_lembaga_per_bulan' => $bagiLembagaPerBulan,
            'bagi_pengusaha_per_bulan' => $bagiPengusahaPerBulan,
            'total_keuntungan' => $totalKeuntungan,
            'total_bagi_lembaga' => $bagiLembagaPerBulan * $bulan,
            'total_bagi_pengusaha' => $bagiPengusahaPerBulan * $bulan,
            // Modal kembali ke masing-masing pihak pada akhir jangka
            // bila usaha berjalan sesuai asumsi (tidak merugi).
            'total_diterima_lembaga' => $modalLembaga + $bagiLembagaPerBulan * $bulan,
            'total_diterima_pengusaha' => $modalPengusaha + $bagiPengusahaPerBulan * $bulan,
            'contoh_rugi' => $contohRugi,
            'rugi_lembaga' => $rugiLembaga,
            'rugi_pengusaha' => $rugiPengusaha,
        ];

        $namaAkad = $akad === 'musyarakah' ? 'Musyarakah' : 'Mudharabah';
        $hasil['teks_salin'] = implode("\n", [
            'Simulasi Pembiayaan Usaha ' . $namaAkad,
            'Modal lembaga ' . self::rp($modalLembaga) . ', modal pengusaha ' . self::rp($modalPengusaha) . ', total modal ' . self::rp($modalTotal) . ' selama ' . $bulan . ' bulan.',
            'Nisbah keuntungan lembaga ' . self::persen($nisbahLembaga) . ' : pengusaha ' . self::persen($hasil['nisbah_pengusaha']) . '.',
            'Asumsi keuntungan ilustratif ' . self::rp($keuntunganBulanan) . '/bulan: bagi hasil lembaga ' . self::rp($bagiLembagaPerBulan) . '/bulan, pengusaha ' . self::rp($bagiPengusahaPerBulan) . '/bulan.',
            'Total bagi hasil selama jangka: lembaga ' . self::rp($hasil['total_bagi_lembaga']) . ', pengusaha ' . self::rp($hasil['total_bagi_pengusaha']) . '.',
            'Keuntungan adalah asumsi ilustratif, bukan janji hasil usaha. Hitung di Ekosistem Ekonomi Syariah: ' . route('simulasi.index'),
        ]);

        return $hasil;
    }

    /**
     * Ijarah: sewa atas manfaat aset dengan ujrah yang disepakati.
     * Kepemilikan aset tetap pada pemberi sewa selama masa sewa;
     * pada ijarah muntahiya bittamlik (IMBT) kepemilikan berpindah
     * di akhir masa sewa sesuai janji perpindahan yang terpisah
     * dari akad sewa.
     *
     * Dalam ilustrasi ini ujrah dihitung dari dasar sewa (nilai
     * aset dikurangi uang muka bila ada) ditambah margin sewa
     * total selama tenor, lalu dibagi rata per bulan.
     */
    private static function hitungIjarah(array $input): array
    {
        $nilaiAset = (float) $input['nilai_aset'];
        $uangMuka = (float) $input['uang_muka_ijarah'];
        $tenor = (int) $input['tenor_ijarah'];
        $dasarSewa = $nilaiAset - $uangMuka;

        $marginSewa = $dasarSewa * (float) $input['margin_sewa_persen'] / 100;
        $totalUjrah = $dasarSewa + $marginSewa;
        $ujrahBulanan = $totalUjrah / $tenor;

        $hasil = [
            'dasar_sewa' => $dasarSewa,
            'margin_sewa' => $marginSewa,
            'ujrah_bulanan' => $ujrahBulanan,
            'total_ujrah' => $totalUjrah,
            'total_bayar' => $uangMuka + $totalUjrah,
            'akhir' => $input['akhir_ijarah'],
        ];

        $akhirTeks = $input['akhir_ijarah'] === 'imbt'
            ? 'ijarah muntahiya bittamlik (kepemilikan berpindah di akhir masa sewa)'
            : 'ijarah murni (aset kembali kepada pemberi sewa)';
        $hasil['teks_salin'] = implode("\n", [
            'Simulasi Ijarah (Sewa Manfaat Aset)',
            'Nilai aset ' . self::rp($nilaiAset) . ', uang muka ' . self::rp($uangMuka) . ', tenor ' . $tenor . ' bulan, skema ' . $akhirTeks . '.',
            'Margin sewa total ' . self::persen($input['margin_sewa_persen']) . ' dari dasar sewa ' . self::rp($dasarSewa) . ' (' . self::rp($marginSewa) . ').',
            'Ujrah ' . self::rp($ujrahBulanan) . '/bulan, total ujrah ' . self::rp($totalUjrah) . ', total bayar termasuk uang muka ' . self::rp($hasil['total_bayar']) . '.',
            'Ilustrasi berdasarkan asumsi yang diisi, bukan penawaran produk. Hitung di Ekosistem Ekonomi Syariah: ' . route('simulasi.index'),
        ]);

        return $hasil;
    }

    private static function rp(float|int|string $n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }

    private static function persen(float|int|string $n): string
    {
        return rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',') . '%';
    }
}
