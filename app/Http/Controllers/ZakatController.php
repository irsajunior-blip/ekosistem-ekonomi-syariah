<?php
namespace App\Http\Controllers;

use App\Support\DatabaseSetup;
use Illuminate\Http\Request;

class ZakatController extends Controller
{
    /** Nisab zakat mal setara 85 gram emas, kadar 2,5%. */
    private const NISAB_GRAM_EMAS = 85;
    private const KADAR = 0.025;

    public function index()
    {
        return view('zakat.index', ['hasil' => null, 'input' => []]);
    }

    public function hitung(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:mal,penghasilan,perdagangan'],
            'harga_emas' => ['required', 'numeric', 'min:1'],
            'harta' => ['nullable', 'numeric', 'min:0'],
            'utang' => ['nullable', 'numeric', 'min:0'],
            'penghasilan_bulanan' => ['nullable', 'numeric', 'min:0'],
            'modal' => ['nullable', 'numeric', 'min:0'],
            'keuntungan' => ['nullable', 'numeric', 'min:0'],
            'piutang' => ['nullable', 'numeric', 'min:0'],
        ]);

        $nisab = self::NISAB_GRAM_EMAS * (float) $data['harga_emas'];
        $dasar = 0.0;
        $keterangan = '';

        if ($data['jenis'] === 'mal') {
            $dasar = max(0, (float) ($data['harta'] ?? 0) - (float) ($data['utang'] ?? 0));
            $keterangan = 'Harta bersih (harta dikurangi utang jatuh tempo) yang telah mencapai haul (1 tahun).';
        } elseif ($data['jenis'] === 'penghasilan') {
            // Pendekatan umum: nisab tahunan dibagi 12 untuk ambang bulanan.
            $dasar = (float) ($data['penghasilan_bulanan'] ?? 0);
            $nisab = $nisab / 12;
            $keterangan = 'Penghasilan bulanan dibandingkan nisab bulanan (nisab tahunan dibagi 12). Pendapat ulama tentang zakat profesi beragam; konsultasikan ke amil/ustaz setempat.';
        } else {
            $dasar = max(0, (float) ($data['modal'] ?? 0) + (float) ($data['keuntungan'] ?? 0) + (float) ($data['piutang'] ?? 0) - (float) ($data['utang'] ?? 0));
            $keterangan = 'Modal + keuntungan + piutang lancar dikurangi utang, setelah mencapai haul.';
        }

        $wajib = $dasar >= $nisab;
        $hasil = [
            'jenis' => $data['jenis'],
            'nisab' => $nisab,
            'dasar' => $dasar,
            'wajib' => $wajib,
            'zakat' => $wajib ? $dasar * self::KADAR : 0,
            'keterangan' => $keterangan,
        ];

        // Simpan ke riwayat bila pengguna masuk dan database terhubung.
        if ($request->user() && $request->user()->hasVerifiedEmail() && DatabaseSetup::ensure()) {
            try {
                $request->user()->zakatCalculations()->create([
                    'jenis' => $hasil['jenis'],
                    'harga_emas' => $data['harga_emas'],
                    'dasar' => $hasil['dasar'],
                    'nisab' => $hasil['nisab'],
                    'wajib' => $hasil['wajib'],
                    'zakat' => $hasil['zakat'],
                ]);
            } catch (\Throwable $e) {
                // Riwayat gagal disimpan tidak boleh menggagalkan perhitungan.
            }
        }

        return view('zakat.index', ['hasil' => $hasil, 'input' => $data]);
    }
}
