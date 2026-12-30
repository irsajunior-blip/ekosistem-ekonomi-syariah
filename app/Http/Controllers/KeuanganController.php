<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index()
    {
        return view('keuangan.index', [
            'produk' => $this->produkContoh(),
            'simulasi' => null,
            'input' => [],
        ]);
    }

    public function simulasiMurabahah(Request $request)
    {
        $data = $request->validate([
            'harga_pokok' => ['required', 'numeric', 'min:1'],
            'margin_persen' => ['required', 'numeric', 'min:0', 'max:100'],
            'uang_muka' => ['nullable', 'numeric', 'min:0'],
            'tenor_bulan' => ['required', 'integer', 'min:1', 'max:360'],
        ]);

        $pokok = (float) $data['harga_pokok'];
        $margin = $pokok * ((float) $data['margin_persen'] / 100);
        $hargaJual = $pokok + $margin;
        $uangMuka = min((float) ($data['uang_muka'] ?? 0), $hargaJual);
        $sisa = $hargaJual - $uangMuka;
        $angsuran = $sisa / (int) $data['tenor_bulan'];

        $simulasi = compact('pokok', 'margin', 'hargaJual', 'uangMuka', 'sisa', 'angsuran')
            + ['tenor' => (int) $data['tenor_bulan']];

        return view('keuangan.index', [
            'produk' => $this->produkContoh(),
            'simulasi' => $simulasi,
            'input' => $data,
        ]);
    }

    private function produkContoh(): array
    {
        // DATA CONTOH (dummy), bukan penawaran lembaga nyata.
        return [
            ['lembaga' => 'BMT Contoh Sejahtera', 'jenis' => 'BMT / Koperasi Syariah', 'produk' => 'Pembiayaan Murabahah UMKM', 'akad' => 'Murabahah', 'keterangan' => 'Jual beli barang modal dengan margin disepakati di awal, angsuran tetap.'],
            ['lembaga' => 'Bank Syariah Contoh', 'jenis' => 'Bank Syariah', 'produk' => 'Tabungan Wadiah', 'akad' => 'Wadiah', 'keterangan' => 'Titipan dana tanpa imbal hasil yang diperjanjikan.'],
            ['lembaga' => 'Bank Syariah Contoh', 'jenis' => 'Bank Syariah', 'produk' => 'Deposito Mudharabah', 'akad' => 'Mudharabah', 'keterangan' => 'Bagi hasil sesuai nisbah, risiko usaha ditanggung pemilik dana.'],
            ['lembaga' => 'Koperasi Syariah Contoh', 'jenis' => 'Koperasi Syariah', 'produk' => 'Pembiayaan Musyarakah', 'akad' => 'Musyarakah', 'keterangan' => 'Kemitraan modal bersama, untung-rugi dibagi proporsional.'],
            ['lembaga' => 'BMT Contoh Sejahtera', 'jenis' => 'BMT / Koperasi Syariah', 'produk' => 'Sewa Ijarah Multijasa', 'akad' => 'Ijarah', 'keterangan' => 'Sewa manfaat barang/jasa dengan ujrah yang jelas.'],
            ['lembaga' => 'Fintech Syariah Contoh', 'jenis' => 'Fintech Syariah', 'produk' => 'Pembiayaan Mudharabah Digital', 'akad' => 'Mudharabah', 'keterangan' => 'Pendanaan usaha berbasis bagi hasil melalui platform digital.'],
        ];
    }
}
