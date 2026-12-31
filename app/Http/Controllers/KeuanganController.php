<?php
namespace App\Http\Controllers;
use App\Data\Lembaga;
use Illuminate\Http\Request;
class KeuanganController extends Controller
{
    public function index()
    {
        return view('keuangan.index', ['lembaga' => Lembaga::byKategori(['perbankan','mikro','fintech','asuransi','pasar-modal','pembiayaan']), 'kategoriList' => Lembaga::KATEGORI, 'simulasi' => null, 'input' => []]);
    }
    public function simulasiMurabahah(Request $request)
    {
        $data = $request->validate([
            'harga_pokok' => ['required','numeric','min:1'],
            'margin_persen' => ['required','numeric','min:0','max:100'],
            'uang_muka' => ['nullable','numeric','min:0'],
            'tenor_bulan' => ['required','integer','min:1','max:360'],
        ]);
        $pokok = (float) $data['harga_pokok'];
        $margin = $pokok * ((float) $data['margin_persen'] / 100);
        $hargaJual = $pokok + $margin;
        $uangMuka = min((float) ($data['uang_muka'] ?? 0), $hargaJual);
        $sisa = $hargaJual - $uangMuka;
        $angsuran = $sisa / (int) $data['tenor_bulan'];
        $simulasi = compact('pokok','margin','hargaJual','uangMuka','sisa','angsuran') + ['tenor' => (int) $data['tenor_bulan']];
        return view('keuangan.index', ['lembaga' => Lembaga::byKategori(['perbankan','mikro','fintech','asuransi','pasar-modal','pembiayaan']), 'kategoriList' => Lembaga::KATEGORI, 'simulasi' => $simulasi, 'input' => $data]);
    }
}
