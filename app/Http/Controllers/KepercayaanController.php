<?php

namespace App\Http\Controllers;

use App\Data\Lembaga;
use App\Data\UmkmHalal;
use Illuminate\Http\Request;

/**
 * Lencana Terverifikasi dan Skor Kepercayaan.
 *
 * Skor di halaman ini BUKAN rating kualitas, bukan penilaian
 * kesyariahan, dan bukan jaminan status halal. Skor hanya mengukur
 * kelengkapan bukti verifikasi yang tercantum pada data situs ini,
 * dengan rubrik terbuka yang sama untuk semua entri:
 *
 *   - Sumber verifikasi tercantum ............ 30 poin
 *   - Tautan resmi/sumber yang dapat dibuka ... 25 poin
 *   - Tanggal tinjau/cek tercantum ............ 20 poin
 *   - Kelengkapan layanan/keterangan .......... 25 poin
 *
 * Untuk lembaga, kelengkapan layanan dihitung 5 poin per layanan
 * yang tercantum, maksimal 5 layanan. Untuk UMKM halal, keterangan
 * dihitung dari produk (10), status halal menurut sumber (10), dan
 * kecamatan/lokasi rinci (5). Rumus yang sama ditampilkan di halaman
 * agar pengunjung dapat memeriksa sendiri asal setiap angka.
 */
class KepercayaanController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = Lembaga::KATEGORI + [
            'umkm-halal' => 'UMKM Halal Ponorogo dan Madiun',
        ];

        $kategori = (string) $request->query('kategori', '');
        if (!isset($kategoriList[$kategori])) {
            $kategori = '';
        }
        $q = trim((string) $request->query('q', ''));

        $semua = array_merge($this->entriLembaga(), $this->entriUmkm());

        $jumlahKategori = [];
        foreach ($semua as $e) {
            $jumlahKategori[$e['kategori']] = ($jumlahKategori[$e['kategori']] ?? 0) + 1;
        }

        $entri = $semua;
        if ($kategori !== '') {
            $entri = array_values(array_filter(
                $entri,
                fn ($e) => $e['kategori'] === $kategori
            ));
        }
        if ($q !== '') {
            $kata = preg_split('/\s+/', mb_strtolower($q));
            $entri = array_values(array_filter($entri, function ($e) use ($kata) {
                $teks = mb_strtolower(
                    $e['nama'] . ' ' . $e['jenis'] . ' ' . $e['kategori_label']
                    . ' ' . $e['keterangan'] . ' ' . $e['sumber']
                );
                foreach ($kata as $k) {
                    if (!str_contains($teks, $k)) {
                        return false;
                    }
                }
                return true;
            }));
        }

        usort($entri, function ($a, $b) {
            return [$b['skor'], mb_strtolower($a['nama'])]
                <=> [$a['skor'], mb_strtolower($b['nama'])];
        });

        $total = count($semua);
        $rataSkor = $total > 0
            ? array_sum(array_column($semua, 'skor')) / $total
            : 0;

        return view('kepercayaan.index', [
            'entri' => $entri,
            'total' => $total,
            'jumlahLembaga' => count(Lembaga::all()),
            'jumlahUmkm' => count(UmkmHalal::all()),
            'rataSkor' => $rataSkor,
            'jumlahLengkap' => count(array_filter(
                $semua,
                fn ($e) => $e['skor'] >= 90
            )),
            'kategoriList' => $kategoriList,
            'jumlahKategori' => $jumlahKategori,
            'kategori' => $kategori,
            'q' => $q,
            'adaFilter' => $q !== '' || $kategori !== '',
        ]);
    }

    private function entriLembaga(): array
    {
        return array_map(function (array $l) {
            $jumlahLayanan = count($l['layanan'] ?? []);
            $rincian = [
                'Sumber verifikasi tercantum' => [
                    'poin' => trim((string) ($l['sumber'] ?? '')) !== '' ? 30 : 0,
                    'maks' => 30,
                ],
                'Tautan resmi lembaga' => [
                    'poin' => $this->tautanValid($l['url'] ?? null) ? 25 : 0,
                    'maks' => 25,
                ],
                'Tanggal tinjau tercantum' => [
                    'poin' => trim((string) ($l['diperiksa'] ?? '')) !== '' ? 20 : 0,
                    'maks' => 20,
                ],
                'Kelengkapan layanan (' . $jumlahLayanan . ' layanan tercantum)' => [
                    'poin' => min($jumlahLayanan, 5) * 5,
                    'maks' => 25,
                ],
            ];
            $skor = array_sum(array_column($rincian, 'poin'));

            return [
                'nama' => $l['nama'],
                'jenis' => 'Lembaga',
                'kategori' => $l['kategori'],
                'kategori_label' => Lembaga::KATEGORI[$l['kategori']] ?? $l['kategori'],
                'keterangan' => $l['peran'],
                'sumber' => $l['sumber'] ?? '',
                'sumber_url' => null,
                'url_resmi' => $l['url'] ?? null,
                'tanggal' => $l['diperiksa'] ?? null,
                'rincian' => $rincian,
                'skor' => $skor,
                'lencana' => $this->lencana($skor),
                'tautan_profil' => route('lembaga.show', $l['slug']),
                'label_profil' => 'Lihat profil lembaga',
            ];
        }, Lembaga::all());
    }

    private function entriUmkm(): array
    {
        return array_map(function (array $u) {
            $keteranganPoin = 0;
            if (trim((string) ($u['produk'] ?? '')) !== '') {
                $keteranganPoin += 10;
            }
            if (trim((string) ($u['status_halal'] ?? '')) !== '') {
                $keteranganPoin += 10;
            }
            if (trim((string) ($u['kecamatan'] ?? '')) !== '') {
                $keteranganPoin += 5;
            }

            $rincian = [
                'Sumber verifikasi tercantum' => [
                    'poin' => trim((string) ($u['sumber_nama'] ?? '')) !== '' ? 30 : 0,
                    'maks' => 30,
                ],
                'Tautan sumber yang dapat dibuka' => [
                    'poin' => $this->tautanValid($u['sumber_url'] ?? null) ? 25 : 0,
                    'maks' => 25,
                ],
                'Tanggal cek tercantum' => [
                    'poin' => trim((string) ($u['dicek'] ?? '')) !== '' ? 20 : 0,
                    'maks' => 20,
                ],
                'Kelengkapan keterangan produk, status, dan lokasi' => [
                    'poin' => $keteranganPoin,
                    'maks' => 25,
                ],
            ];
            $skor = array_sum(array_column($rincian, 'poin'));

            return [
                'nama' => $u['nama'],
                'jenis' => 'UMKM Halal',
                'kategori' => 'umkm-halal',
                'kategori_label' => 'UMKM Halal Ponorogo dan Madiun',
                'keterangan' => $u['produk'] . ' · ' . $u['wilayah']
                    . (!empty($u['kecamatan']) ? ', ' . $u['kecamatan'] : ''),
                'sumber' => $u['sumber_nama'] ?? '',
                'sumber_url' => $u['sumber_url'] ?? null,
                'url_resmi' => null,
                'tanggal' => $u['dicek'] ?? null,
                'rincian' => $rincian,
                'skor' => $skor,
                'lencana' => $this->lencana($skor),
                'tautan_profil' => route('umkm-halal.index', ['q' => $u['nama']]),
                'label_profil' => 'Lihat di direktori UMKM',
            ];
        }, UmkmHalal::all());
    }

    private function tautanValid(?string $url): bool
    {
        if ($url === null || trim($url) === '') {
            return false;
        }
        if (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://')) {
            return false;
        }
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    private function lencana(int $skor): string
    {
        return match (true) {
            $skor >= 90 => 'Terverifikasi Lengkap',
            $skor >= 75 => 'Terverifikasi',
            $skor >= 60 => 'Terverifikasi Sebagian',
            default => 'Perlu Dilengkapi',
        };
    }
}
