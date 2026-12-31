<?php
namespace App\Http\Controllers;

/**
 * Tentang Kami: halaman perkenalan Ekosistem Syariah — Ekonomi
 * Syariah Indonesia. Penjelasan ekosistem, komitmen pelayanan, dan
 * posisi fokus Indonesia sebagai acuan global tinggal di halaman ini,
 * bukan di beranda.
 */
class TentangController extends Controller
{
    public function index()
    {
        return view('tentang.index');
    }
}
