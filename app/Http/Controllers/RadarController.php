<?php

namespace App\Http\Controllers;

use App\Data\Harian;
use App\Data\MateriEdukasi;
use App\Data\RadarInfo;
use Illuminate\Http\Request;

/**
 * Radar Syariah Harian.
 *
 * Ringkasan hari ini dihitung dari data harian terverifikasi
 * (app/Data/harian.json): harga emas Antam, nisab zakat mal
 * setara 85 gram emas, dan nisab zakat penghasilan per bulan
 * (nisab tahunan dibagi 12, kadar 2,5%). Di bawahnya, arsip
 * fatwa DSN-MUI dan info halal BPJPH dari RadarInfo dapat
 * ditelusuri dengan pencarian kata kunci, filter jenis, dan
 * urutan tanggal. Setiap item terhubung ke materi edukasi
 * terkait; tidak ada berita atau fatwa di luar data terverifikasi
 * tersebut.
 */
class RadarController extends Controller
{
    /** Nisab zakat mal setara 85 gram emas. */
    private const NISAB_GRAM_EMAS = 85;

    /** Kadar zakat mal dan penghasilan: 2,5%. */
    private const KADAR_ZAKAT = 0.025;

    public function index(Request $request)
    {
        $hargaEmas = Harian::hargaEmas();
        $nisabMal = $hargaEmas ? $hargaEmas * self::NISAB_GRAM_EMAS : null;
        $nisabPenghasilanBulanan = $nisabMal ? $nisabMal / 12 : null;

        // --- Penelusuran arsip fatwa & info halal ---
        $kataKunci = trim((string) $request->query('q', ''));
        if (mb_strlen($kataKunci) > 100) {
            $kataKunci = mb_substr($kataKunci, 0, 100);
        }
        $jenis = (string) $request->query('jenis', 'semua');
        if (! in_array($jenis, ['semua', 'fatwa', 'halal'], true)) {
            $jenis = 'semua';
        }
        $urutan = (string) $request->query('urutan', 'terbaru');
        if (! in_array($urutan, ['terbaru', 'terlama'], true)) {
            $urutan = 'terbaru';
        }

        $arsip = RadarInfo::arsip();
        $totalArsip = count($arsip);

        if ($jenis !== 'semua') {
            $arsip = array_values(array_filter(
                $arsip,
                fn ($item) => $item['jenis'] === $jenis
            ));
        }

        if ($kataKunci !== '') {
            $jarum = mb_strtolower($kataKunci);
            $arsip = array_values(array_filter($arsip, function ($item) use ($jarum) {
                $teks = mb_strtolower(implode(' ', [
                    $item['judul'],
                    $item['ringkasan'],
                    $item['nomor'] ?? '',
                    $item['jenis_label'],
                ]));

                return str_contains($teks, $jarum);
            }));
        }

        if ($urutan === 'terlama') {
            usort($arsip, fn ($a, $b) => strcmp($a['tanggal_iso'], $b['tanggal_iso']));
        }
        // Urutan 'terbaru' adalah urutan bawaan RadarInfo::arsip().

        // Judul materi edukasi untuk tautan pendalaman tiap item.
        $judulMateri = [];
        foreach (MateriEdukasi::all() as $materi) {
            $judulMateri[$materi['slug']] = $materi['judul'];
        }

        return view('radar.index', [
            'hargaEmas' => $hargaEmas,
            'nisab' => $nisabMal,
            'nisabPenghasilanBulanan' => $nisabPenghasilanBulanan,
            'zakatPenghasilanMinimal' => $nisabPenghasilanBulanan
                ? $nisabPenghasilanBulanan * self::KADAR_ZAKAT
                : null,
            'arsip' => $arsip,
            'totalArsip' => $totalArsip,
            'kataKunci' => $kataKunci,
            'jenis' => $jenis,
            'urutan' => $urutan,
            'judulMateri' => $judulMateri,
            'tanggalAkses' => RadarInfo::TANGGAL_AKSES,
        ]);
    }
}
