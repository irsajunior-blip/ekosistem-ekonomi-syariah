<?php
namespace App\Http\Controllers;

use App\Data\Lembaga;
use Illuminate\Http\Request;

class LembagaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');

        $lembaga = collect(Lembaga::all())
            ->when($kategori !== '', fn ($c) => $c->where('kategori', $kategori))
            ->when($q !== '', fn ($c) => $c->filter(fn ($l) =>
                str_contains(strtolower($l['nama'] . ' ' . $l['singkatan'] . ' ' . $l['peran']), strtolower($q))))
            ->values();

        return view('lembaga.index', [
            'lembaga' => $lembaga,
            'kategoriList' => Lembaga::KATEGORI,
            'q' => $q,
            'kategori' => $kategori,
            'tanggalAkses' => Lembaga::TANGGAL_AKSES,
        ]);
    }

    public function show(string $slug)
    {
        $lembaga = Lembaga::find($slug);
        abort_if($lembaga === null, 404);

        $terkait = collect(Lembaga::byKategori([$lembaga['kategori']]))
            ->where('slug', '!=', $slug)->take(3)->values();

        return view('lembaga.show', [
            'lembaga' => $lembaga,
            'kategoriNama' => Lembaga::KATEGORI[$lembaga['kategori']] ?? $lembaga['kategori'],
            'terkait' => $terkait,
            'tanggalAkses' => Lembaga::TANGGAL_AKSES,
        ]);
    }
}
