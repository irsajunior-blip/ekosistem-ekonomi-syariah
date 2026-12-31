<?php
namespace App\Http\Controllers;

use App\Data\JejakLokal;
use App\Data\Lembaga;
use App\Data\MateriEdukasi;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $halaman = [
            '/', '/lembaga', '/bandingkan-lembaga', '/keuangan-syariah', '/ziswaf', '/pasar-halal-umkm',
            '/edukasi', '/kalkulator-zakat', '/skor-kesiapan', '/radar-syariah',
            '/jejak-ponorogo-madiun', '/simulasi-akad', '/tanya-syariah',
            '/kalkulator-faraid', '/kalender-syariah', '/panduan-sertifikasi-halal',
            '/umkm-halal-ponorogo-madiun', '/tentang-kami', '/kerja-sama', '/revolusi', '/kepercayaan', '/peta-ekosistem', '/cek-halal', '/kelas-komunitas', '/peluang-syariah', '/data-terbuka', '/umkm-naik-kelas',
        ];
        foreach (Lembaga::all() as $l) {
            if (!empty($l['slug'])) $halaman[] = '/lembaga/' . $l['slug'];
        }
        foreach (MateriEdukasi::all() as $m) {
            if (!empty($m['slug'])) $halaman[] = '/edukasi/' . $m['slug'];
        }
        foreach (JejakLokal::semua() as $j) {
            if (!empty($j['slug'])) $halaman[] = '/jejak-ponorogo-madiun/' . $j['slug'];
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $terakhir = now('Asia/Jakarta')->toDateString();
        foreach (array_unique($halaman) as $path) {
            $prioritas = $path === '/' ? '1.0' : (substr_count(trim($path, '/'), '/') === 0 ? '0.8' : '0.6');
            $xml .= '  <url><loc>' . e(url($path)) . '</loc><lastmod>' . $terakhir . '</lastmod><changefreq>daily</changefreq><priority>' . $prioritas . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
