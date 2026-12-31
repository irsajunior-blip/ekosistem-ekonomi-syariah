<?php

namespace App\Http\Controllers;

use App\Data\Harian;
use App\Data\JejakLokal;
use App\Data\Lembaga;
use App\Data\MateriEdukasi;
use App\Data\UmkmHalal;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\JsonResponse;

/**
 * Data Terbuka Ekosistem Ekonomi Syariah.
 *
 * Halaman ini membuka statistik agregat dan daftar publik yang
 * memang sudah tampil di portal: lembaga per kategori, UMKM halal
 * per wilayah, Jejak Ponorogo dan Madiun per wilayah dan kategori,
 * jumlah materi edukasi, serta harga emas dan penanggalan hari ini
 * dari Harian. Seluruh angka dihitung langsung dari kelas data
 * portal (Lembaga, UmkmHalal, JejakLokal, MateriEdukasi, Harian)
 * setiap kali halaman dibuka atau berkas JSON diunduh, sehingga
 * tidak ada angka yang diketik terpisah dari sumbernya.
 *
 * Data pribadi anggota tidak pernah disertakan: tidak ada nama,
 * surel, nomor telepon, alamat, maupun riwayat perhitungan milik
 * pengguna. Setiap dataset mencantumkan sumber dan tanggal
 * tinjaunya agar dapat diverifikasi kembali ke sumber resmi.
 */
class DataTerbukaController extends Controller
{
    public function index()
    {
        return view('data-terbuka.index', [
            'data' => $this->kumpulkan(),
        ]);
    }

    /**
     * Unduhan JSON data terbuka.
     *
     * Isinya sama persis dengan yang diringkas di halaman Data
     * Terbuka, ditambah daftar publik per entri (nama, kategori
     * atau wilayah, tautan resmi, dan sumber verifikasi) agar
     * mudah dipakai ulang untuk riset, jurnalisme data, dan
     * pengembangan layanan lain dengan atribusi yang layak.
     */
    public function json(): JsonResponse
    {
        $data = $this->kumpulkan();
        $namaBerkas = 'data-terbuka-ekosistem-syariah-'
            . Harian::hariIni()->format('Y-m-d') . '.json';

        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="' . $namaBerkas . '"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Seluruh dataset terbuka dalam satu struktur, dipakai bersama
     * oleh halaman ringkasan dan unduhan JSON agar keduanya tidak
     * pernah berbeda angka.
     */
    private function kumpulkan(): array
    {
        $lembaga = Lembaga::all();
        $umkm = UmkmHalal::all();
        $jejak = JejakLokal::all();
        $materi = MateriEdukasi::all();
        $sumberEmas = Harian::sumberEmas();
        $tanggalHarga = Harian::tanggalHarga();

        return [
            'meta' => [
                'judul' => 'Data Terbuka Ekosistem Ekonomi Syariah',
                'portal' => 'Ekosistem Ekonomi Syariah (ekosistem-syariah.my.id)',
                'dibuat_pada' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))
                    ->format(DateTimeImmutable::ATOM),
                'tanggal_masehi' => Harian::tanggalMasehi(),
                'tanggal_hijriah' => Harian::tanggalHijriahTeks(),
                'catatan_privasi' => 'Dataset ini hanya berisi statistik agregat dan daftar publik yang sudah tampil di portal. Data pribadi anggota, seperti nama, surel, nomor telepon, alamat, dan riwayat perhitungan, tidak disertakan.',
                'catatan_penggunaan' => 'Silakan memakai ulang data ini untuk riset, pendidikan, dan pengembangan layanan dengan mencantumkan atribusi Ekosistem Ekonomi Syariah beserta sumber asli tiap dataset. Status dan keberlakuan sertifikat halal tetap perlu dicek melalui kanal resmi BPJPH, dan legalitas lembaga keuangan melalui direktori resmi OJK.',
            ],
            'ringkasan' => [
                'total_lembaga' => count($lembaga),
                'total_umkm_halal' => count($umkm),
                'total_jejak_lokal' => count($jejak),
                'total_materi_edukasi' => count($materi),
            ],
            'lembaga' => [
                'total' => count($lembaga),
                'per_kategori' => $this->hitungPerKunci(
                    $lembaga,
                    'kategori',
                    Lembaga::KATEGORI
                ),
                'sumber' => 'Situs resmi tiap lembaga; nama, peran, layanan, dan tautan resmi diverifikasi satu per satu.',
                'tanggal_tinjau' => Lembaga::TANGGAL_AKSES,
                'daftar' => array_map(fn (array $l) => [
                    'slug' => $l['slug'],
                    'nama' => $l['nama'],
                    'singkatan' => $l['singkatan'] ?? null,
                    'kategori' => $l['kategori'],
                    'kategori_label' => Lembaga::KATEGORI[$l['kategori']] ?? $l['kategori'],
                    'peran' => $l['peran'] ?? null,
                    'url_resmi' => $l['url'] ?? null,
                    'sumber' => $l['sumber'] ?? null,
                    'diperiksa' => $l['diperiksa'] ?? Lembaga::TANGGAL_AKSES,
                ], $lembaga),
            ],
            'umkm_halal' => [
                'total' => count($umkm),
                'per_wilayah' => $this->hitungPerWilayahUmkm($umkm),
                'sumber' => 'Publikasi resmi pemerintah daerah, data dinas terkait, serta penelitian dan jurnal kampus; status halal ditulis mengikuti tahun dan klaim sumbernya.',
                'tanggal_tinjau' => $this->tanggalDicekUmkm($umkm),
                'catatan' => 'Keberlakuan sertifikat halal saat ini perlu dicek melalui kanal resmi BPJPH sebelum dijadikan jaminan.',
                'daftar' => array_map(fn (array $u) => [
                    'nama' => $u['nama'],
                    'produk' => $u['produk'] ?? null,
                    'wilayah' => $u['wilayah'],
                    'kecamatan' => ($u['kecamatan'] ?? '') !== '' ? $u['kecamatan'] : null,
                    'status_halal' => $u['status_halal'] ?? null,
                    'sumber_nama' => $u['sumber_nama'] ?? null,
                    'sumber_url' => $u['sumber_url'] ?? null,
                    'dicek' => $u['dicek'] ?? null,
                ], $umkm),
            ],
            'jejak_lokal' => [
                'total' => count($jejak),
                'per_wilayah' => $this->hitungPerKunci(
                    $jejak,
                    'wilayah',
                    JejakLokal::WILAYAH
                ),
                'per_kategori' => $this->hitungPerKunci(
                    $jejak,
                    'kategori',
                    JejakLokal::KATEGORI
                ),
                'sumber' => 'Sumber resmi dan terpercaya untuk tiap entri di Kabupaten Ponorogo, Kota Madiun, dan Kabupaten Madiun; alamat ditulis persis seperti pada sumbernya.',
                'tanggal_tinjau' => JejakLokal::TANGGAL_AKSES,
                'tanggal_pembaruan' => JejakLokal::TANGGAL_PEMBARUAN,
                'catatan' => 'Alamat kantor dapat berubah; sebelum berkunjung, cek kembali melalui tautan resmi lembaga.',
                'daftar' => array_map(fn (array $j) => [
                    'slug' => $j['slug'],
                    'nama' => $j['nama'],
                    'singkatan' => $j['singkatan'] ?? null,
                    'kategori' => $j['kategori'],
                    'kategori_label' => JejakLokal::KATEGORI[$j['kategori']] ?? $j['kategori'],
                    'wilayah' => $j['wilayah'],
                    'wilayah_label' => JejakLokal::WILAYAH[$j['wilayah']] ?? $j['wilayah'],
                    'alamat' => $j['alamat'] ?? null,
                    'url_resmi' => $j['url'] ?? null,
                    'sumber' => $j['sumber'] ?? null,
                    'sumber_url' => $j['sumber_url'] ?? null,
                    'diperiksa' => $j['diperiksa'] ?? JejakLokal::TANGGAL_AKSES,
                ], $jejak),
            ],
            'materi_edukasi' => [
                'total' => count($materi),
                'sumber' => 'Materi terkurasi portal dengan dalil Al-Qur\'an, hadis, dan fatwa DSN-MUI yang dicantumkan pada tiap materi beserta rujukannya.',
                'daftar' => array_map(fn (array $m) => [
                    'slug' => $m['slug'],
                    'judul' => $m['judul'],
                    'ringkasan' => $m['ringkasan'] ?? null,
                ], $materi),
            ],
            'harian' => [
                'tanggal_masehi' => Harian::tanggalMasehi(),
                'tanggal_hijriah' => Harian::tanggalHijriahTeks(),
                'catatan_hijriah' => 'Penanggalan Hijriah memakai hisab tabular; penetapan resmi awal bulan mengikuti pemerintah melalui Kementerian Agama.',
                'harga_emas_per_gram' => Harian::hargaEmas(),
                'harga_emas_teks' => Harian::hargaEmasTeks(),
                'satuan_harga_emas' => 'Rp/gram (harga dasar emas batangan Antam 1 gram, belum termasuk pajak)',
                'tanggal_harga' => $tanggalHarga?->format('Y-m-d'),
                'tanggal_harga_teks' => Harian::tanggalHargaTeks(),
                'harga_adalah_hari_ini' => Harian::hargaEmasHariIni(),
                'sumber_harga_emas' => $sumberEmas['nama'],
                'sumber_harga_emas_url' => $sumberEmas['url'],
                'diperbarui_teks' => Harian::diperbaruiTeks(),
            ],
        ];
    }

    /**
     * Menghitung jumlah entri per nilai kunci (misalnya kategori
     * atau wilayah berkunci slug), mengikuti urutan label resmi
     * yang diberikan. Nilai di luar daftar label tetap dihitung
     * dan diletakkan di akhir agar tidak ada entri yang hilang
     * dari statistik.
     *
     * @param  array<int, array<string, mixed>>  $entri
     * @param  array<string, string>  $label  slug => label tampilan
     * @return array<int, array{kunci: string, label: string, jumlah: int}>
     */
    private function hitungPerKunci(array $entri, string $kunci, array $label): array
    {
        $jumlah = [];
        foreach ($entri as $item) {
            $nilai = (string) ($item[$kunci] ?? '');
            if ($nilai === '') {
                continue;
            }
            $jumlah[$nilai] = ($jumlah[$nilai] ?? 0) + 1;
        }

        $hasil = [];
        foreach ($label as $slug => $nama) {
            $hasil[] = [
                'kunci' => $slug,
                'label' => $nama,
                'jumlah' => $jumlah[$slug] ?? 0,
            ];
            unset($jumlah[$slug]);
        }
        foreach ($jumlah as $slug => $total) {
            $hasil[] = [
                'kunci' => $slug,
                'label' => $slug,
                'jumlah' => $total,
            ];
        }

        return $hasil;
    }

    /**
     * UMKM halal menyimpan wilayah sebagai label langsung
     * (misalnya "Kabupaten Ponorogo"), bukan slug, sehingga
     * penghitungannya mengikuti daftar UmkmHalal::WILAYAH.
     *
     * @param  array<int, array<string, mixed>>  $umkm
     * @return array<int, array{kunci: string, label: string, jumlah: int}>
     */
    private function hitungPerWilayahUmkm(array $umkm): array
    {
        $label = [];
        foreach (UmkmHalal::WILAYAH as $wilayah) {
            $label[$wilayah] = $wilayah;
        }

        return $this->hitungPerKunci($umkm, 'wilayah', $label);
    }

    /**
     * Tanggal pemeriksaan UMKM tercatat per entri pada kunci
     * 'dicek'; yang ditampilkan adalah daftar tanggal uniknya
     * persis seperti tertulis pada data.
     *
     * @param  array<int, array<string, mixed>>  $umkm
     */
    private function tanggalDicekUmkm(array $umkm): ?string
    {
        $tanggal = [];
        foreach ($umkm as $item) {
            $dicek = trim((string) ($item['dicek'] ?? ''));
            if ($dicek !== '' && ! in_array($dicek, $tanggal, true)) {
                $tanggal[] = $dicek;
            }
        }

        return $tanggal === [] ? null : implode('; ', $tanggal);
    }
}
