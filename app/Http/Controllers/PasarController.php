<?php
namespace App\Http\Controllers;

class PasarController extends Controller
{
    public function index()
    {
        // DATA CONTOH (dummy), bukan katalog/direktori nyata.
        $produk = [
            ['nama' => 'Kurma Ajwa Premium 500g (contoh)', 'kategori' => 'Makanan Halal', 'harga' => 185000, 'umkm' => 'UMKM Berkah Contoh'],
            ['nama' => 'Madu Murni Sumbawa 350ml (contoh)', 'kategori' => 'Makanan Halal', 'harga' => 120000, 'umkm' => 'UMKM Madu Contoh'],
            ['nama' => 'Kopi Arabika Gayo 200g (contoh)', 'kategori' => 'Minuman', 'harga' => 95000, 'umkm' => 'UMKM Kopi Contoh'],
            ['nama' => 'Skincare Halal Serum Wajah (contoh)', 'kategori' => 'Kosmetik Halal', 'harga' => 149000, 'umkm' => 'UMKM Cantik Contoh'],
            ['nama' => 'Batik Tulis Motif Mega Mendung (contoh)', 'kategori' => 'Fashion Muslim', 'harga' => 350000, 'umkm' => 'UMKM Batik Contoh'],
            ['nama' => 'Sambal Kemasan Rumahan (contoh)', 'kategori' => 'Makanan Halal', 'harga' => 35000, 'umkm' => 'UMKM Dapur Contoh'],
        ];

        $umkm = [
            ['nama' => 'UMKM Berkah Contoh', 'bidang' => 'Kuliner halal', 'lokasi' => 'Ponorogo (contoh)', 'keterangan' => 'Olahan kurma dan camilan sehat bersertifikat halal.'],
            ['nama' => 'UMKM Batik Contoh', 'bidang' => 'Fashion & kriya', 'lokasi' => 'Madiun (contoh)', 'keterangan' => 'Batik tulis dan busana muslim produksi rumahan.'],
            ['nama' => 'UMKM Kopi Contoh', 'bidang' => 'Pertanian & minuman', 'lokasi' => 'Magetan (contoh)', 'keterangan' => 'Kopi sangrai dari petani lokal dengan skema bagi hasil.'],
            ['nama' => 'UMKM Dapur Contoh', 'bidang' => 'Kuliner halal', 'lokasi' => 'Ponorogo (contoh)', 'keterangan' => 'Sambal dan lauk kemasan untuk kantin kampus.'],
        ];

        return view('pasar.index', compact('produk', 'umkm'));
    }
}
