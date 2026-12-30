<?php
namespace App\Http\Controllers;
use App\Data\Lembaga;
class ZiswafController extends Controller
{
    public function index()
    {
        return view('ziswaf.index', ['lembaga' => Lembaga::byKategori(['ziswaf']), 'tanggalAkses' => Lembaga::TANGGAL_AKSES]);
    }
}
