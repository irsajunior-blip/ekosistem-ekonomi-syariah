<?php
namespace App\Http\Controllers;
use App\Data\JejakLokal;
use Illuminate\Http\Request;
class JejakController extends Controller
{
    public function index(Request $request)
    {
        $wilayah = $request->query('wilayah');
        $kategori = $request->query('kategori');
        $q = trim((string) $request->query('q', ''));
        $entri = collect(JejakLokal::all());
        if ($wilayah && isset(JejakLokal::WILAYAH[$wilayah])) {
            $entri = $entri->where('wilayah', $wilayah);
        }
        if ($kategori && isset(JejakLokal::KATEGORI[$kategori])) {
            $entri = $entri->where('kategori', $kategori);
        }
        if ($q !== '') {
            $entri = $entri->filter(fn ($e) => stripos($e['nama'] . ' ' . $e['alamat'] . ' ' . $e['peran'], $q) !== false);
        }
        return view('jejak.index', [
            'entri' => $entri->values(),
            'total' => count(JejakLokal::all()),
            'wilayahList' => JejakLokal::WILAYAH,
            'kategoriList' => JejakLokal::KATEGORI,
            'wilayah' => $wilayah,
            'kategori' => $kategori,
            'q' => $q,
            'tanggalAkses' => JejakLokal::TANGGAL_AKSES,
        ]);
    }
}
