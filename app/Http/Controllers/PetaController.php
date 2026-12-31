<?php

namespace App\Http\Controllers;

use App\Data\JejakLokal;
use App\Data\UmkmHalal;
use Illuminate\Http\Request;

/**
 * Peta Ekosistem Hidup Ponorogo dan Madiun.
 *
 * Menggabungkan titik JejakLokal (lembaga, BMT, zakat-wakaf,
 * kampung halal, pendidikan, masjid) dengan direktori UMKM halal
 * lokal, dikelompokkan per wilayah. Halaman ini sengaja tidak
 * memakai CDN peta: setiap kartu menyediakan tautan rute Google
 * Maps dengan tujuan nama, alamat/kecamatan, dan wilayah entri,
 * agar pengunjung dapat membuka petunjuk arah di aplikasi peta
 * yang sudah mereka pakai. Alamat mengikuti sumber verifikasi
 * yang tercantum dan dapat berubah; konfirmasikan melalui kanal
 * resmi sebelum berkunjung.
 */
class PetaController extends Controller
{
    public function index(Request $request)
    {
        $wilayahList = JejakLokal::WILAYAH;
        $kategoriList = JejakLokal::KATEGORI;

        $wilayah = (string) $request->query('wilayah', '');
        if (!isset($wilayahList[$wilayah])) {
            $wilayah = '';
        }
        $kategori = (string) $request->query('kategori', '');
        if (!isset($kategoriList[$kategori])) {
            $kategori = '';
        }
        $q = trim((string) $request->query('q', ''));

        $semua = array_merge($this->titikJejak(), $this->titikUmkm());

        $jumlahWilayah = [];
        $jumlahKategori = [];
        foreach ($semua as $e) {
            $jumlahWilayah[$e['wilayah']] = ($jumlahWilayah[$e['wilayah']] ?? 0) + 1;
            $jumlahKategori[$e['kategori']] = ($jumlahKategori[$e['kategori']] ?? 0) + 1;
        }

        $entri = $semua;
        if ($wilayah !== '') {
            $entri = array_values(array_filter(
                $entri,
                fn ($e) => $e['wilayah'] === $wilayah
            ));
        }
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
                    $e['nama'] . ' ' . $e['alamat'] . ' ' . $e['keterangan']
                    . ' ' . $e['wilayah_label'] . ' ' . $e['kategori_label']
                    . ' ' . implode(' ', $e['layanan'])
                );
                foreach ($kata as $k) {
                    if (!str_contains($teks, $k)) {
                        return false;
                    }
                }
                return true;
            }));
        }

        usort($entri, fn ($a, $b) => mb_strtolower($a['nama']) <=> mb_strtolower($b['nama']));

        return view('peta.index', [
            'entri' => $entri,
            'total' => count($semua),
            'jumlahJejak' => count(JejakLokal::semua()),
            'jumlahUmkm' => count(UmkmHalal::all()),
            'wilayahList' => $wilayahList,
            'kategoriList' => $kategoriList,
            'jumlahWilayah' => $jumlahWilayah,
            'jumlahKategori' => $jumlahKategori,
            'wilayah' => $wilayah,
            'kategori' => $kategori,
            'q' => $q,
            'adaFilter' => $q !== '' || $wilayah !== '' || $kategori !== '',
        ]);
    }

    private function titikJejak(): array
    {
        return array_map(function (array $e) {
            $wilayahLabel = JejakLokal::WILAYAH[$e['wilayah']] ?? $e['wilayah'];

            return [
                'nama' => $e['nama'],
                'kategori' => $e['kategori'],
                'kategori_label' => JejakLokal::KATEGORI[$e['kategori']] ?? $e['kategori'],
                'wilayah' => $e['wilayah'],
                'wilayah_label' => $wilayahLabel,
                'alamat' => $e['alamat'],
                'keterangan' => $e['peran'],
                'layanan' => $e['layanan'] ?? [],
                'url_resmi' => $e['url'] ?? null,
                'sumber' => $e['sumber'] ?? '',
                'sumber_url' => $e['sumber_url'] ?? null,
                'tanggal' => $e['diperiksa'] ?? null,
                'tautan_profil' => route('jejak.show', $e['slug']),
                'rute_maps' => $this->ruteMaps($e['nama'], $e['alamat'], $wilayahLabel),
            ];
        }, JejakLokal::semua());
    }

    private function titikUmkm(): array
    {
        $kunciWilayah = [
            'Kabupaten Ponorogo' => 'ponorogo',
            'Kota Madiun' => 'kota-madiun',
            'Kabupaten Madiun' => 'kabupaten-madiun',
        ];

        return array_map(function (array $u) use ($kunciWilayah) {
            $alamat = !empty($u['kecamatan'])
                ? $u['kecamatan'] . ', ' . $u['wilayah']
                : $u['wilayah'];

            return [
                'nama' => $u['nama'],
                'kategori' => 'umkm-halal',
                'kategori_label' => JejakLokal::KATEGORI['umkm-halal'],
                'wilayah' => $kunciWilayah[$u['wilayah']] ?? 'ponorogo',
                'wilayah_label' => $u['wilayah'],
                'alamat' => $alamat,
                'keterangan' => $u['produk'] . '. Status halal: ' . $u['status_halal'],
                'layanan' => [$u['produk']],
                'url_resmi' => null,
                'sumber' => $u['sumber_nama'] ?? '',
                'sumber_url' => $u['sumber_url'] ?? null,
                'tanggal' => $u['dicek'] ?? null,
                'tautan_profil' => route('umkm-halal.index', ['q' => $u['nama']]),
                'rute_maps' => $this->ruteMaps($u['nama'], $alamat, $u['wilayah']),
            ];
        }, UmkmHalal::all());
    }

    /**
     * Tautan rute Google Maps: tujuan berupa nama entri, alamat
     * atau kecamatan, dan wilayahnya, persis seperti data sumber.
     */
    private function ruteMaps(string $nama, string $alamat, string $wilayah): string
    {
        $tujuan = trim($nama . ', ' . $alamat . ', ' . $wilayah);

        return 'https://www.google.com/maps/dir/?api=1&destination='
            . urlencode($tujuan);
    }
}
