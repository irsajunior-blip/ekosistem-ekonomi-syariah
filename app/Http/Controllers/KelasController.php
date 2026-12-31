<?php

namespace App\Http\Controllers;

use App\Data\MateriEdukasi;

/**
 * Kelas & Komunitas Anggota.
 *
 * Kurikulum disusun dari materi edukasi yang sudah terbit di situs ini
 * (App\Data\MateriEdukasi), dikelompokkan bertahap dari fondasi sampai
 * penerapan masa kini. Tantangan 30 hari adalah panduan belajar mandiri
 * per pekan yang menunjuk materi dan fitur yang sudah ada (skor kesiapan,
 * tanya syariah). Komunitas terkurasi untuk anggota dibuka bertahap;
 * halaman ini tidak menjanjikan forum atau grup yang belum berjalan.
 */
class KelasController extends Controller
{
    public function index()
    {
        $materi = collect(MateriEdukasi::all())->keyBy('slug');

        $tahap = [
            [
                'nama' => 'Tahap 1 · Fondasi',
                'tujuan' => 'Memahami landasan dan batas-batas muamalah sebelum masuk ke akad.',
                'slug' => ['prinsip-dasar-ekonomi-syariah', 'larangan-riba-gharar-maysir'],
            ],
            [
                'nama' => 'Tahap 2 · Akad',
                'tujuan' => 'Mengenal akad-akad inti yang dipakai lembaga keuangan syariah sehari-hari.',
                'slug' => [
                    'akad-jual-beli-murabahah-salam-istishna',
                    'bagi-hasil-mudharabah-musyarakah',
                    'ijarah',
                    'wakalah-kafalah',
                    'rahn-qardh-wadiah',
                ],
            ],
            [
                'nama' => 'Tahap 3 · Zakat, Wakaf & Dana Sosial',
                'tujuan' => 'Memahami kewajiban dan instrumen berbagi dalam ekonomi syariah.',
                'slug' => ['zakat', 'infak-sedekah', 'wakaf'],
            ],
            [
                'nama' => 'Tahap 4 · Lembaga & Produk',
                'tujuan' => 'Melihat bagaimana akad diterapkan di perbankan, pasar modal, takaful, keuangan mikro, dan jaminan produk halal.',
                'slug' => [
                    'perbankan-syariah',
                    'pasar-modal-syariah',
                    'asuransi-syariah-takaful',
                    'keuangan-mikro-bmt',
                    'sertifikasi-halal',
                ],
            ],
            [
                'nama' => 'Tahap 5 · Penerapan Masa Kini',
                'tujuan' => 'Menilai layanan keuangan digital dan instrumen baru dengan kaidah yang sudah dipelajari.',
                'slug' => ['fintech-syariah', 'investasi-syariah-pemula', 'aset-kripto-syariah'],
            ],
        ];

        $terpakai = [];
        foreach ($tahap as &$t) {
            $t['materi'] = [];
            foreach ($t['slug'] as $slug) {
                if ($materi->has($slug)) {
                    $t['materi'][] = $materi->get($slug);
                    $terpakai[] = $slug;
                }
            }
            unset($t['slug']);
        }
        unset($t);

        // Materi baru yang belum dipetakan tetap tampil di tahap terakhir,
        // agar tidak ada materi terbit yang hilang dari kurikulum.
        $sisa = $materi->except($terpakai)->values()->all();
        if ($sisa !== []) {
            $tahap[array_key_last($tahap)]['materi'] = array_merge(
                $tahap[array_key_last($tahap)]['materi'],
                $sisa
            );
        }

        $tantangan = [
            [
                'pekan' => 'Pekan 1 · Hari 1 sampai 7',
                'judul' => 'Kenali fondasi dan posisi Anda',
                'langkah' => [
                    'Hitung skor kesiapan syariah Anda sebagai titik awal, lalu simpan hasilnya.',
                    'Baca dua materi Tahap 1: prinsip dasar dan larangan riba, gharar, serta maysir.',
                    'Catat satu kebiasaan keuangan yang ingin Anda perbaiki selama 30 hari ini.',
                ],
            ],
            [
                'pekan' => 'Pekan 2 · Hari 8 sampai 14',
                'judul' => 'Pahami akad yang Anda temui',
                'langkah' => [
                    'Baca materi Tahap 2 satu per hari, mulai dari akad jual beli sampai rahn, qardh, dan wadiah.',
                    'Periksa satu produk keuangan yang Anda pakai: akadnya apa, dan apakah syaratnya jelas sejak awal.',
                    'Bila ada istilah yang belum jelas, cari jawabannya melalui Tanya Syariah.',
                ],
            ],
            [
                'pekan' => 'Pekan 3 · Hari 15 sampai 21',
                'judul' => 'Tunaikan yang wajib, biasakan berbagi',
                'langkah' => [
                    'Baca materi zakat, infak dan sedekah, serta wakaf pada Tahap 3.',
                    'Hitung perkiraan zakat Anda dengan kalkulator zakat dan catat tanggal haulnya.',
                    'Tentukan satu kebiasaan berbagi yang sanggup Anda jaga, sekecil apa pun nominalnya.',
                ],
            ],
            [
                'pekan' => 'Pekan 4 · Hari 22 sampai 30',
                'judul' => 'Terapkan dan ukur kembali',
                'langkah' => [
                    'Baca materi Tahap 4 dan Tahap 5 sesuai kebutuhan: perbankan, pasar modal, takaful, BMT, sertifikasi halal, fintech, dan investasi.',
                    'Susun satu langkah nyata berikutnya, misalnya membuka rekening syariah atau memeriksa status halal produk yang Anda jual.',
                    'Hitung kembali skor kesiapan Anda pada hari ke-30 dan bandingkan dengan titik awal di Pekan 1.',
                ],
            ],
        ];

        return view('kelas.index', [
            'tahap' => $tahap,
            'tantangan' => $tantangan,
            'totalMateri' => $materi->count(),
        ]);
    }
}
