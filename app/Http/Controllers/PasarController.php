<?php
namespace App\Http\Controllers;
use App\Data\Lembaga;
class PasarController extends Controller
{
    public function index()
    {
        return view('pasar.index', ['lembaga' => Lembaga::byKategori(['halal']), 'pendukung' => collect(Lembaga::all())->whereIn('slug', ['bank-indonesia','kneks','bmt-hasanah-ponorogo','mui'])->values()]);
    }
}
