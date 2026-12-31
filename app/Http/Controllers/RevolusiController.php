<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

/**
 * Hub Sembilan Ide Revolusi Ekosistem Ekonomi Syariah.
 *
 * Halaman ini merangkum sembilan pengembangan besar portal dalam
 * satu tempat: kepercayaan, peta, cek halal, kalender dan
 * pengingat haul personal, kelas, peluang, data terbuka, tanya
 * syariah berdalil, serta UMKM naik kelas.
 *
 * Status tiap fitur ditentukan dari keberadaan rutenya saat
 * halaman dibuka: fitur yang rutenya sudah terdaftar ditandai
 * tersedia dan dapat dibuka, sedangkan yang belum terdaftar
 * ditandai sedang disiapkan tanpa tautan. Dengan cara ini hub
 * tidak pernah menjanjikan halaman yang belum ada, dan statusnya
 * berubah sendiri begitu fitur berikutnya selesai diintegrasikan.
 */
class RevolusiController extends Controller
{
    public function index()
    {
        $ide = [
            [
                'route' => 'kepercayaan.index',
                'ikon' => 'sertifikasi',
                'judul' => 'Pusat Kepercayaan',
                'ringkasan' => 'Cara portal ini menjaga kejujuran data: sumber resmi tiap lembaga, tanggal tinjau terakhir, dan panduan memeriksa legalitas lembaga keuangan melalui direktori OJK serta status halal melalui BPJPH.',
                'catatan' => 'Portal ini tidak menerbitkan izin atau sertifikat; keputusan resmi tetap berada pada regulator dan lembaga berwenang.',
            ],
            [
                'route' => 'peta.index',
                'ikon' => 'jejak',
                'judul' => 'Peta Ekosistem',
                'ringkasan' => 'Sebaran Jejak Ponorogo dan Madiun dalam satu pandangan wilayah dan kategori, dari perbankan syariah dan BMT sampai UMKM halal, pendidikan, dan masjid, agar layanan syariah terdekat mudah ditemukan.',
                'catatan' => 'Alamat mengikuti sumber verifikasinya; sebelum berkunjung, cek kembali melalui tautan resmi lembaga.',
            ],
            [
                'route' => 'cek-halal.index',
                'ikon' => 'pasar',
                'judul' => 'Cek Halal',
                'ringkasan' => 'Panduan memeriksa status halal produk dan UMKM secara benar, termasuk membaca status sertifikat pada direktori UMKM halal Ponorogo dan Madiun beserta tahun dan sumber klaimnya.',
                'catatan' => 'Pemeriksaan akhir dan keberlakuan sertifikat halal tetap melalui kanal resmi BPJPH; halaman ini membantu membaca dan menelusurinya.',
            ],
            [
                'route' => 'kalender.index',
                'ikon' => 'kalender',
                'judul' => 'Kalender & Pengingat Haul Personal',
                'ringkasan' => 'Penanggalan Hijriah dan hari penting Islam, dilengkapi pengingat haul zakat personal: tanggal mulai haul dan nilai harta dicatat agar jatuh tempo zakat tahun berikutnya tidak terlewat.',
                'catatan' => 'Tanggal Hijriah memakai hisab tabular untuk perencanaan; penetapan resmi awal Ramadan, Syawal, dan Zulhijah mengikuti pemerintah melalui Kementerian Agama.',
            ],
            [
                'route' => 'kelas.index',
                'ikon' => 'edukasi',
                'judul' => 'Kelas Syariah',
                'ringkasan' => 'Jalur belajar bertahap dari materi edukasi berdalil portal ini, disusun berurutan dari prinsip dasar dan akad sampai zakat, wakaf, dan pasar modal syariah, agar belajarnya runtut dan tidak melompat-lompat.',
                'catatan' => 'Materi kelas berasal dari materi edukasi terkurasi yang sama dengan dalil dan rujukannya; bukan program sertifikasi resmi.',
            ],
            [
                'route' => 'peluang.index',
                'ikon' => 'kerja-sama',
                'judul' => 'Peluang Syariah',
                'ringkasan' => 'Ruang kurasi peluang usaha, kemitraan, dan kolaborasi di ekosistem ekonomi syariah yang sumbernya dapat diverifikasi, agar pelaku usaha dan masyarakat bertemu pada kesempatan yang jelas asal-usulnya.',
                'catatan' => 'Setiap peluang perlu diperiksa kembali ke penyelenggara resminya sebelum mengambil keputusan; portal ini tidak menjamin hasil usaha.',
            ],
            [
                'route' => 'data-terbuka.index',
                'ikon' => 'skor',
                'judul' => 'Data Terbuka',
                'ringkasan' => 'Statistik agregat dan daftar publik portal yang dapat diunduh sebagai JSON: lembaga per kategori, UMKM halal per wilayah, Jejak Ponorogo dan Madiun, materi edukasi, serta harga emas dan penanggalan hari ini, lengkap dengan sumber dan tanggal tinjau.',
                'catatan' => 'Hanya data publik dan agregat yang dibuka; data pribadi anggota tidak pernah disertakan.',
            ],
            [
                'route' => 'tanya.index',
                'ikon' => 'tanya',
                'judul' => 'Tanya Syariah Berdalil',
                'ringkasan' => 'Asisten tanya jawab yang mencocokkan pertanyaan dengan materi edukasi terkurasi portal ini, lalu menampilkan jawaban beserta dalil Al-Qur\'an, hadis, atau fatwa DSN-MUI dan sumbernya.',
                'catatan' => 'Jawaban berasal sepenuhnya dari basis materi portal dan bukan fatwa personal; untuk persoalan khusus, konsultasikan dengan ulama atau lembaga fatwa setempat.',
            ],
            [
                'route' => 'umkm-naik-kelas.index',
                'ikon' => 'umkm',
                'judul' => 'UMKM Naik Kelas',
                'ringkasan' => 'Pendampingan langkah demi langkah bagi UMKM menuju sertifikasi halal, kesiapan pembiayaan syariah, dan pemasaran yang lebih luas, berangkat dari direktori UMKM halal dan panduan sertifikasi yang sudah ada di portal ini.',
                'catatan' => 'Sertifikasi halal diterbitkan BPJPH dan pembiayaan diputuskan lembaga keuangan; halaman ini membantu menyiapkan langkah dan dokumennya.',
            ],
        ];

        foreach ($ide as &$item) {
            $item['tersedia'] = Route::has($item['route']);
            $item['url'] = $item['tersedia'] ? route($item['route']) : null;
            $item['status'] = $item['tersedia']
                ? 'Sudah tersedia'
                : 'Sedang disiapkan';
        }
        unset($item);

        return view('revolusi.index', [
            'ide' => $ide,
            'totalIde' => count($ide),
            'totalTersedia' => count(array_filter($ide, fn ($item) => $item['tersedia'])),
        ]);
    }
}
