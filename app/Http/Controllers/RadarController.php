<?php
namespace App\Http\Controllers;
use App\Data\Harian;
use App\Data\RadarInfo;
class RadarController extends Controller
{
    public function index()
    {
        $hargaEmas = Harian::hargaEmas();
        $nisab = $hargaEmas ? $hargaEmas * 85 : null;
        return view('radar.index', [
            'hargaEmas' => $hargaEmas,
            'nisab' => $nisab,
            'fatwa' => RadarInfo::fatwaTerbaru(),
            'halal' => RadarInfo::halalTerbaru(),
            'tanggalAkses' => RadarInfo::TANGGAL_AKSES,
        ]);
    }
}
