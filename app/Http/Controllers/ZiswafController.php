<?php
namespace App\Http\Controllers;

class ZiswafController extends Controller
{
    public function index()
    {
        // DATA CONTOH (dummy), bukan program lembaga nyata.
        $program = [
            ['kategori' => 'Zakat', 'judul' => 'Zakat untuk Dhuafa Ponorogo (contoh)', 'deskripsi' => 'Penyaluran zakat mal dan fitrah kepada mustahik terdata.', 'terkumpul' => 75000000, 'target' => 100000000],
            ['kategori' => 'Infaq', 'judul' => 'Infaq Pendidikan Santri (contoh)', 'deskripsi' => 'Bantuan biaya pendidikan santri dan mahasiswa kurang mampu.', 'terkumpul' => 32000000, 'target' => 80000000],
            ['kategori' => 'Sedekah', 'judul' => 'Sedekah Pangan Keluarga (contoh)', 'deskripsi' => 'Paket pangan bulanan untuk keluarga prasejahtera.', 'terkumpul' => 18500000, 'target' => 25000000],
            ['kategori' => 'Wakaf', 'judul' => 'Wakaf Uang Produktif (contoh)', 'deskripsi' => 'Wakaf uang dikelola produktif, hasilnya untuk pendidikan dan kesehatan.', 'terkumpul' => 210000000, 'target' => 500000000],
            ['kategori' => 'Wakaf', 'judul' => 'Wakaf Sumur Air Bersih (contoh)', 'deskripsi' => 'Pembangunan sumur bor untuk desa rawan kekeringan.', 'terkumpul' => 45000000, 'target' => 60000000],
            ['kategori' => 'Infaq', 'judul' => 'Infaq Masjid & TPQ (contoh)', 'deskripsi' => 'Renovasi tempat wudu dan sarana belajar Al-Qur\'an.', 'terkumpul' => 12000000, 'target' => 40000000],
        ];

        foreach ($program as &$p) {
            $p['progres'] = $p['target'] > 0 ? min(100, round($p['terkumpul'] / $p['target'] * 100)) : 0;
        }

        return view('ziswaf.index', compact('program'));
    }
}
