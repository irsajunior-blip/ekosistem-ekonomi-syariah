<?php
namespace App\Support;

class Seo
{
    public static function deskripsi(): string
    {
        $rute = request()->route()?->getName() ?? '';
        $peta = [
            'home' => 'Portal ekosistem ekonomi syariah Indonesia: direktori lembaga resmi, keuangan syariah, ZISWAF, pasar halal dan UMKM, kalkulator zakat, serta edukasi berdalil.',
            'lembaga.index' => 'Direktori 50 lembaga ekosistem ekonomi syariah Indonesia dari regulator, perbankan, ZISWAF, halal, pasar modal, fintech, dan takaful, ditinjau dari sumber resmi.',
            'keuangan.index' => 'Lembaga keuangan syariah Indonesia: bank syariah, BMT, pegadaian syariah, fintech syariah, dan asuransi syariah berizin, beserta simulasi murabahah.',
            'ziswaf.index' => 'Zakat, infak, sedekah, dan wakaf melalui BAZNAS, LAZNAS, dan Badan Wakaf Indonesia, lengkap dengan program dan kanal resmi.',
            'pasar.index' => 'Pasar halal dan UMKM Indonesia: sertifikasi halal BPJPH, fatwa halal MUI, panduan halal UMKM, dan direktori UMKM halal.',
            'edukasi.index' => 'Materi edukasi ekonomi syariah berdalil dari sumber valid: akad, zakat, wakaf, perbankan, pasar modal, halal, dan fintech syariah.',
            'zakat.index' => 'Kalkulator zakat mal, penghasilan, dan perdagangan dengan nisab 85 gram emas dan harga emas Antam terkini.',
            'skor.index' => 'Ukur kesiapan keuangan syariah Anda dalam sepuluh aspek dan terima peta jalan personal langkah berikutnya.',
            'radar.index' => 'Radar syariah harian: harga emas Antam, nisab zakat, tanggal Hijriah, fatwa DSN-MUI, dan informasi halal terbaru.',
            'jejak.index' => 'Jejak ekonomi syariah Ponorogo dan Madiun: BMT, perbankan syariah, zakat, kampung halal, pesantren, dan kampus.',
            'simulasi.index' => 'Simulasi akad syariah interaktif: murabahah, wadiah, mudharabah, musyarakah, dan ijarah, lengkap dengan penjelasan dan dalilnya.',
            'tanya.index' => 'Tanya syariah berdalil: jawaban dari materi terkurasi disertai dalil ayat, hadis, atau fatwa beserta sumbernya.',
            'faraid.index' => 'Kalkulator faraid pembagian waris Islam untuk ahli waris inti, lengkap kaidah dalil QS An-Nisa dan ringkasan siap salin.',
            'kalender.index' => 'Kalender syariah: tanggal Hijriah hari ini, hitung mundur Ramadan dan hari raya, serta pengingat haul zakat.',
            'halal.panduan' => 'Panduan sertifikasi halal UMKM: alur self declare dan reguler BPJPH, kriteria, tarif layanan resmi, dan checklist dokumen.',
            'umkm-halal.index' => 'Direktori UMKM dan produk halal Ponorogo dan Madiun dari sumber publik resmi, lengkap status halal dan sumber verifikasi per entri.',
            'tentang.index' => 'Mengenal Ekosistem Syariah, Ekonomi Syariah Indonesia: portal yang tumbuh dari Ponorogo, fokus melayani Indonesia, dan menjadi acuan bagi pembaca global.',
            'kerja-sama.index' => 'Kerja sama dan kemitraan Ekosistem Ekonomi Syariah untuk brand dan lembaga halal, dibahas berdasarkan pengajuan dan disepakati bersama.',
            'revolusi.index' => 'Sembilan layanan Ekosistem Syariah Indonesia: skor kepercayaan lembaga, peta ekosistem, cek halal, kelas komunitas, peluang syariah, dan data terbuka.',
            'kepercayaan.index' => 'Lencana terverifikasi dan skor kepercayaan 50 lembaga serta 26 UMKM halal, dinilai transparan dari sumber resmi dan tanggal tinjauan.',
            'peta.index' => 'Peta ekosistem syariah Ponorogo dan Madiun: BMT, bank syariah, zakat, kampung halal, pesantren, kampus, dan UMKM halal beserta rutenya.',
            'cek-halal.index' => 'Cek halal UMKM Ponorogo dan Madiun dengan status persis sumber resmi, plus tautan pemeriksaan sertifikat halal BPJPH.',
            'kelas.index' => 'Kelas ekonomi syariah dan komunitas anggota: kurikulum 18 materi berdalil dan tantangan belajar 30 hari.',
            'peluang.index' => 'Direktori peluang syariah dari kanal resmi lembaga: karier, kemitraan, dan program ekonomi syariah Indonesia.',
            'data-terbuka.index' => 'Data terbuka ekosistem ekonomi syariah Indonesia: direktori lembaga, UMKM halal, dan jejak Ponorogo Madiun dalam format JSON.',
            'umkm-naik-kelas.index' => 'Program UMKM naik kelas: pendampingan sertifikasi halal dan promosi UMKM Ponorogo Madiun tanpa paket harga.',
            'login' => 'Masuk ke akun Ekosistem Ekonomi Syariah untuk dashboard, riwayat zakat, skor kesiapan, dan pengingat haul.',
            'register' => 'Daftar akun Ekosistem Ekonomi Syariah dengan email terverifikasi untuk menyimpan riwayat zakat, skor kesiapan, dan pengingat haul.',
        ];
        if (isset($peta[$rute])) return $peta[$rute];
        $slug = (string) (request()->route()?->parameter('slug') ?? '');
        if ($rute === 'lembaga.show' && $slug !== '') {
            $l = \App\Data\Lembaga::find($slug);
            if ($l) return mb_substr(($l['nama'] ?? '') . ' — ' . ($l['deskripsi'] ?? 'Profil lembaga ekosistem ekonomi syariah Indonesia dari sumber resmi.'), 0, 300);
        }
        if ($rute === 'edukasi.show' && $slug !== '') {
            foreach (\App\Data\MateriEdukasi::all() as $m) {
                if (($m['slug'] ?? '') === $slug) return mb_substr(($m['judul'] ?? '') . ': ' . ($m['ringkasan'] ?? ''), 0, 300);
            }
        }
        if ($rute === 'jejak.show' && $slug !== '') {
            $j = \App\Data\JejakLokal::find($slug);
            if ($j) return mb_substr(($j['nama'] ?? '') . ' — ' . ($j['deskripsi'] ?? $j['ringkasan'] ?? 'Jejak ekonomi syariah Ponorogo dan Madiun.'), 0, 300);
        }
        return Bahasa::t('meta.desc');
    }

    public static function kanonik(): string
    {
        return url(request()->path() === '/' ? '/' : '/' . trim(request()->path(), '/'));
    }

    public static function noindex(): bool
    {
        $rute = request()->route()?->getName() ?? '';
        return in_array($rute, ['dashboard', 'akun.profil', 'akun.pengaturan', 'verification.notice'], true);
    }
}
