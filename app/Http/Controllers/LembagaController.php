<?php
namespace App\Http\Controllers;

use App\Data\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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

    public function bandingkan(Request $request)
    {
        $semua = Lembaga::all();
        $pilih = [];
        foreach (['a', 'b', 'c'] as $kunci) {
            $slug = (string) $request->query($kunci, '');
            $pilih[$kunci] = $slug !== '' ? Lembaga::find($slug) : null;
        }
        if (!array_filter($pilih)) {
            $pilih = ['a' => Lembaga::find('bsi'), 'b' => Lembaga::find('bank-muamalat'), 'c' => null];
        }
        return view('lembaga.bandingkan', [
            'semua' => $semua,
            'pilih' => $pilih,
            'kategoriList' => Lembaga::KATEGORI,
            'tanggalAkses' => Lembaga::TANGGAL_AKSES,
        ]);
    }

    /**
     * Sajikan logo lembaga sebagai berkas tersendiri yang dapat
     * di-cache peramban, agar HTML direktori tidak lagi memuat
     * seluruh logo sebagai data URI pada setiap kunjungan.
     */
    public function logo(string $slug): Response
    {
        $lembaga = Lembaga::find($slug);
        abort_if($lembaga === null || empty($lembaga['logo']), 404);

        $logo = (string) $lembaga['logo'];
        if (!preg_match('#^data:(image/(?:svg\+xml|webp|png|jpeg));base64,([A-Za-z0-9+/=]+)$#', $logo, $m)) {
            abort(404);
        }
        $binary = base64_decode($m[2], true);
        abort_if($binary === false || $binary === '', 404);

        return response($binary, 200, [
            'Content-Type' => $m[1],
            'Cache-Control' => 'public, max-age=86400, immutable',
            'ETag' => '"' . sha1($binary) . '"',
        ]);
    }
}
