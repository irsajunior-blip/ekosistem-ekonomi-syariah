<?php
namespace App\Http\Controllers;

use App\Data\Lembaga;
use App\Data\MateriEdukasi;

class EdukasiController extends Controller
{
    public function index()
    {
        return view('edukasi.index', [
            'artikel' => MateriEdukasi::all(),
            'glosarium' => $this->glosarium(),
            'fatwa' => Lembaga::fatwa(),
            'referensi' => MateriEdukasi::referensi(),
        ]);
    }

    public function show(string $slug)
    {
        $artikel = collect(MateriEdukasi::all())->firstWhere('slug', $slug);
        abort_if($artikel === null, 404);

        $lainnya = collect(MateriEdukasi::all())
            ->reject(fn ($a) => $a['slug'] === $slug)
            ->take(4)
            ->values()
            ->all();

        return view('edukasi.show', compact('artikel', 'lainnya'));
    }

    private function glosarium(): array
    {
        return [
            ['istilah' => 'Akad', 'arti' => 'Perjanjian antara dua pihak atau lebih yang menimbulkan hak dan kewajiban.'],
            ['istilah' => 'Nisab', 'arti' => 'Batas minimal harta yang wajib dizakati, untuk zakat mal setara 85 gram emas.'],
            ['istilah' => 'Haul', 'arti' => 'Masa kepemilikan harta selama satu tahun hijriah untuk kewajiban zakat mal.'],
            ['istilah' => 'Mustahik', 'arti' => 'Pihak yang berhak menerima zakat.'],
            ['istilah' => 'Muzakki', 'arti' => 'Orang yang wajib membayar zakat.'],
            ['istilah' => 'Margin', 'arti' => 'Keuntungan yang disepakati dalam akad murabahah, dinyatakan di awal.'],
            ['istilah' => 'Nisbah', 'arti' => 'Rasio pembagian keuntungan dalam akad bagi hasil.'],
            ['istilah' => 'Ujrah', 'arti' => 'Upah atau imbalan sewa dalam akad ijarah.'],
            ['istilah' => 'Tabarru', 'arti' => 'Dana kebajikan peserta asuransi syariah untuk saling menolong menanggung risiko.'],
            ['istilah' => 'Nazhir', 'arti' => 'Pihak yang menerima dan mengelola harta wakaf.'],
            ['istilah' => 'Halal', 'arti' => 'Sesuatu yang dibolehkan syariah untuk dikonsumsi atau dilakukan.'],
            ['istilah' => 'Thayyib', 'arti' => 'Baik, bersih, dan bermanfaat; pasangan konsep halal dalam konsumsi.'],
        ];
    }
}
