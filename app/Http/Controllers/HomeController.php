<?php
namespace App\Http\Controllers;
use App\Data\Lembaga;
class HomeController extends Controller
{
    public function index()
    {
        $pilar = [
            ['judul' => 'Keuangan Syariah', 'ikon' => 'keuangan', 'deskripsi' => 'BSI, Bank Muamalat, BMT Hasanah Ponorogo, Pegadaian Syariah, fintech dan asuransi syariah berizin OJK.', 'route' => 'keuangan.index', 'badge' => 'Lembaga berizin OJK'],
            ['judul' => 'ZISWAF', 'ikon' => 'ziswaf', 'deskripsi' => 'BAZNAS, Dompet Dhuafa, Lazismu, dan Badan Wakaf Indonesia mengelola zakat, infak, sedekah, dan wakaf umat.', 'route' => 'ziswaf.index', 'badge' => 'Lembaga resmi & LAZNAS'],
            ['judul' => 'Pasar Halal & UMKM', 'ikon' => 'pasar', 'deskripsi' => 'Sertifikasi halal BPJPH, fatwa halal MUI, dan pembinaan usaha halal untuk UMKM Indonesia.', 'route' => 'pasar.index', 'badge' => 'BPJPH · MUI · LPPOM'],
            ['judul' => 'Direktori Lembaga', 'ikon' => 'lembaga', 'deskripsi' => 'MUI, DSN-MUI, KNEKS, OJK, Bank Indonesia, BPKH, dan seluruh lembaga ekosistem syariah dalam satu direktori terpadu.', 'route' => 'lembaga.index', 'badge' => count(Lembaga::all()) . ' lembaga'],
            ['judul' => 'Edukasi & Literasi', 'ikon' => 'edukasi', 'deskripsi' => 'Materi akad syariah merujuk fatwa DSN-MUI, plus glosarium untuk semua kalangan.', 'route' => 'edukasi.index', 'badge' => 'Rujukan fatwa DSN-MUI'],
            ['judul' => 'Kalkulator Zakat', 'ikon' => 'kalkulator', 'deskripsi' => 'Hitung zakat mal, penghasilan, dan perdagangan dengan nisab 85 gram emas dan harga emas terkini.', 'route' => 'zakat.index', 'badge' => 'Nisab 85 gram emas'],
        ];
        $unggulan = collect(Lembaga::all())->whereIn('slug', ['bsi','mui','baznas','bpjph','kneks','bmt-hasanah-ponorogo'])->values();
        return view('home', ['pilar' => $pilar, 'unggulan' => $unggulan, 'totalLembaga' => count(Lembaga::all()), 'tanggalAkses' => Lembaga::TANGGAL_AKSES]);
    }
}
