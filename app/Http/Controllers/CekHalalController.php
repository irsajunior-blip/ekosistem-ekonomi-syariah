<?php

namespace App\Http\Controllers;

use App\Data\UmkmHalal;
use Illuminate\Http\Request;

/**
 * Cek Halal: pencarian nama usaha dan produk pada data UMKM halal
 * lokal Ponorogo dan Madiun yang sudah terverifikasi di situs ini.
 *
 * Status halal yang ditampilkan ditulis persis mengikuti sumber
 * verifikasinya, lengkap dengan nama sumber, tautan, dan tanggal
 * cek. Halaman ini tidak mengarang status dan tidak menggantikan
 * pemeriksaan sertifikat resmi: keberlakuan sertifikat saat ini
 * dicek melalui kanal resmi BPJPH di https://bpjph.halal.go.id/.
 * Produk yang tidak ditemukan di data lokal bukan berarti tidak
 * halal; data lokal situs ini memang terbatas pada UMKM
 * Ponorogo dan Madiun yang sumbernya dapat diverifikasi.
 */
class CekHalalController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $wilayah = (string) $request->query('wilayah', '');
        if (!in_array($wilayah, UmkmHalal::WILAYAH, true)) {
            $wilayah = '';
        }

        $dicari = $q !== '' || $wilayah !== '';
        $hasil = [];

        if ($dicari) {
            $hasil = UmkmHalal::all();

            if ($wilayah !== '') {
                $hasil = array_values(array_filter(
                    $hasil,
                    fn ($e) => $e['wilayah'] === $wilayah
                ));
            }
            if ($q !== '') {
                $kata = preg_split('/\s+/', mb_strtolower($q));
                $hasil = array_values(array_filter($hasil, function ($e) use ($kata) {
                    $teks = mb_strtolower(
                        $e['nama'] . ' ' . $e['produk'] . ' ' . $e['wilayah']
                        . ' ' . ($e['kecamatan'] ?? '')
                    );
                    foreach ($kata as $k) {
                        if (!str_contains($teks, $k)) {
                            return false;
                        }
                    }
                    return true;
                }));
            }
        }

        return view('cek-halal.index', [
            'hasil' => $hasil,
            'total' => count(UmkmHalal::all()),
            'q' => $q,
            'wilayah' => $wilayah,
            'wilayahList' => UmkmHalal::WILAYAH,
            'dicari' => $dicari,
            'contoh' => ['sate', 'dawet', 'sambal pecel', 'roti', 'jamu', 'keripik pisang'],
        ]);
    }
}
