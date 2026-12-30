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
        $semua = collect(JejakLokal::all());
        $entri = $semua;
        if ($wilayah && isset(JejakLokal::WILAYAH[$wilayah])) {
            $entri = $entri->where('wilayah', $wilayah);
        } else {
            $wilayah = null;
        }
        if ($kategori && isset(JejakLokal::KATEGORI[$kategori])) {
            $entri = $entri->where('kategori', $kategori);
        } else {
            $kategori = null;
        }
        if ($q !== '') {
            $kata = preg_split('/\s+/', mb_strtolower($q));
            $entri = $entri->filter(function ($e) use ($kata) {
                $teks = mb_strtolower(implode(' ', [
                    $e['nama'],
                    $e['singkatan'] ?? '',
                    $e['alamat'],
                    $e['peran'],
                    implode(' ', $e['layanan'] ?? []),
                    JejakLokal::WILAYAH[$e['wilayah']] ?? '',
                    JejakLokal::KATEGORI[$e['kategori']] ?? '',
                ]));
                foreach ($kata as $k) {
                    if (!str_contains($teks, $k)) {
                        return false;
                    }
                }
                return true;
            });
        }
        return view('jejak.index', [
            'entri' => $entri->values(),
            'total' => $semua->count(),
            'wilayahList' => JejakLokal::WILAYAH,
            'kategoriList' => JejakLokal::KATEGORI,
            'jumlahWilayah' => $semua->countBy('wilayah'),
            'jumlahKategori' => $semua->countBy('kategori'),
            'wilayah' => $wilayah,
            'kategori' => $kategori,
            'q' => $q,
            'adaFilter' => $q !== '' || $wilayah !== null || $kategori !== null,
            'tanggalAkses' => JejakLokal::TANGGAL_PEMBARUAN,
        ]);
    }

    public function show(string $slug)
    {
        $entri = JejakLokal::find($slug);
        abort_if($entri === null, 404);
        return view('jejak.show', [
            'entri' => $entri,
            'wilayahList' => JejakLokal::WILAYAH,
            'kategoriList' => JejakLokal::KATEGORI,
            'terkait' => JejakLokal::terkait($entri),
        ]);
    }
}
