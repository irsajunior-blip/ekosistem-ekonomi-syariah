<?php
namespace App\Http\Controllers;

use App\Data\Lembaga;

class EdukasiController extends Controller
{
    public function index()
    {
        return view('edukasi.index', [
            'artikel' => $this->artikel(),
            'glosarium' => $this->glosarium(),
            'fatwa' => Lembaga::fatwa(),
        ]);
    }

    public function show(string $slug)
    {
        $artikel = collect($this->artikel())->firstWhere('slug', $slug);
        abort_if($artikel === null, 404);

        return view('edukasi.show', compact('artikel'));
    }

    private function artikel(): array
    {
        return [
            ['slug' => 'apa-itu-riba', 'judul' => 'Apa Itu Riba?', 'ringkasan' => 'Tambahan yang disyaratkan dalam utang-piutang atau tukar-menukar ribawi tanpa imbalan yang sah.', 'isi' => [
                'Riba secara bahasa berarti tambahan. Dalam fikih muamalah, riba adalah tambahan yang disyaratkan pada akad utang atau pertukaran barang ribawi tanpa adanya imbalan (' . "'iwad" . ') yang dibenarkan syariah.',
                'Dua bentuk utama: riba qardh (tambahan atas pinjaman, termasuk bunga pinjaman) dan riba jual beli (riba fadhl dan riba nasi\'ah pada barang ribawi seperti emas, perak, dan bahan makanan pokok).',
                'Ekonomi syariah mengganti riba dengan akad riil: jual beli (murabahah), bagi hasil (mudharabah/musyarakah), dan sewa (ijarah), sehingga keuntungan lahir dari aktivitas ekonomi nyata dan risiko dibagi secara adil.',
            ]],
            ['slug' => 'gharar-dan-maysir', 'judul' => 'Gharar dan Maysir', 'ringkasan' => 'Ketidakjelasan berlebihan dan perjudian yang dilarang dalam transaksi.', 'isi' => [
                'Gharar adalah ketidakjelasan yang berlebihan pada objek, harga, atau penyerahan dalam akad, misalnya menjual ikan yang masih di laut tanpa kepastian.',
                'Maysir adalah perjudian: memperoleh harta dengan cara untung-untungan yang merugikan pihak lain, seperti taruhan dan sebagian bentuk spekulasi murni.',
                'Keduanya dilarang karena menimbulkan perselisihan dan memakan harta orang lain secara batil. Akad syariah menuntut objek jelas, harga jelas, dan risiko yang wajar.',
            ]],
            ['slug' => 'akad-akad-syariah', 'judul' => 'Mengenal Akad-Akad Syariah', 'ringkasan' => 'Murabahah, mudharabah, musyarakah, ijarah, wadiah, dan wakalah.', 'isi' => [
                'Murabahah (Fatwa DSN-MUI No. 04/DSN-MUI/IV/2000): jual beli dengan harga pokok dan margin keuntungan yang dinyatakan terbuka dan disepakati di awal.',
                'Mudharabah (Fatwa DSN-MUI No. 07/DSN-MUI/IV/2000): kerja sama pemilik modal (shahibul mal) dan pengelola (mudharib), keuntungan dibagi sesuai nisbah, kerugian finansial ditanggung pemilik modal selama bukan karena kelalaian pengelola.',
                'Musyarakah (Fatwa DSN-MUI No. 08/DSN-MUI/IV/2000): kemitraan di mana semua pihak menyertakan modal, keuntungan dan kerugian dibagi sesuai kesepakatan/proporsi modal.',
                'Ijarah (Fatwa DSN-MUI No. 09/DSN-MUI/IV/2000): sewa atas manfaat barang atau jasa dengan ujrah (upah/sewa) yang jelas. Wadiah: titipan. Wakalah: perwakilan untuk melakukan suatu urusan.',
            ]],
            ['slug' => 'zakat-infaq-sedekah-wakaf', 'judul' => 'Zakat, Infaq, Sedekah, dan Wakaf', 'ringkasan' => 'Instrumen distribusi kekayaan dalam ekonomi Islam.', 'isi' => [
                'Zakat adalah kewajiban mengeluarkan sebagian harta tertentu (2,5% untuk zakat mal) bila mencapai nisab dan haul, disalurkan kepada delapan golongan mustahik.',
                'Infaq dan sedekah bersifat sukarela, waktunya fleksibel, dan penerimanya lebih luas.',
                'Wakaf adalah menahan pokok harta dan menyalurkan manfaatnya untuk kemaslahatan. Wakaf uang memungkinkan masyarakat berwakaf dengan nominal terjangkau dan dikelola secara produktif.',
            ]],
        ];
    }

    private function glosarium(): array
    {
        return [
            ['istilah' => 'Akad', 'arti' => 'Perjanjian/ikatan antara dua pihak atau lebih yang menimbulkan hak dan kewajiban.'],
            ['istilah' => 'Nisab', 'arti' => 'Batas minimal harta yang wajib dizakati, untuk zakat mal setara 85 gram emas.'],
            ['istilah' => 'Haul', 'arti' => 'Masa kepemilikan harta selama satu tahun hijriah untuk kewajiban zakat mal.'],
            ['istilah' => 'Mustahik', 'arti' => 'Pihak yang berhak menerima zakat.'],
            ['istilah' => 'Muzakki', 'arti' => 'Orang yang wajib membayar zakat.'],
            ['istilah' => 'Margin', 'arti' => 'Keuntungan yang disepakati dalam akad murabahah, dinyatakan di awal.'],
            ['istilah' => 'Nisbah', 'arti' => 'Rasio pembagian keuntungan dalam akad bagi hasil.'],
            ['istilah' => 'Ujrah', 'arti' => 'Upah atau imbalan sewa dalam akad ijarah.'],
            ['istilah' => 'Halal', 'arti' => 'Sesuatu yang dibolehkan syariah untuk dikonsumsi/dilakukan.'],
            ['istilah' => 'Thayyib', 'arti' => 'Baik, bersih, dan bermanfaat; pasangan konsep halal dalam konsumsi.'],
        ];
    }
}
