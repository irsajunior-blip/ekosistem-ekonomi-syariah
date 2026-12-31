<?php
namespace App\Http\Controllers;

use App\Support\DatabaseSetup;
use App\Support\SponsorContact;
use App\Support\SponsorNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Kerja sama & sponsor halal: penjelasan kemitraan berbayar tanpa
 * paket harga dan formulir pengajuan resmi. Nilai serta bentuk kerja
 * sama dibahas langsung sesuai pengajuan dan kesepakatan kedua pihak.
 * Pengajuan tersimpan di dashboard pemilik (ID Unique : 1) dan
 * diberitahukan kepadanya melalui email bila pengirim email aktif.
 */
class KerjasamaController extends Controller
{
    /** Bentuk kerja sama yang dapat diajukan, tanpa paket dan harga. */
    public const JENIS = [
        'Ruang sponsor berlabel',
        'Profil UMKM / lembaga',
        'Program bersama',
        'Pendampingan / pelatihan',
        'Lainnya',
    ];

    public function index()
    {
        return view('kerja-sama.index', [
            'jenisKerjaSama' => self::JENIS,
            'kontakEmail' => SponsorContact::email(),
            'kontakWhatsapp' => SponsorContact::whatsappDisplay(),
            'kontakWhatsappUrl' => SponsorContact::whatsappUrl(),
        ]);
    }

    public function store(Request $request)
    {
        // Honeypot anti-bot: kolom tersembunyi harus kosong.
        if (filled($request->input('website'))) {
            return back()->with('status', 'Terima kasih, pengajuan Anda kami terima.');
        }
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'usaha' => ['required', 'string', 'max:150'],
            'kontak' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'in:' . implode(',', self::JENIS)],
            'pesan' => ['nullable', 'string', 'max:1000'],
            'setuju' => ['accepted'],
        ], [
            'setuju.accepted' => 'Anda perlu menyetujui kebijakan iklan halal kami.',
        ]);

        if (!DatabaseSetup::ensure()) {
            return back()->withInput()->withErrors(['nama' => 'Pengajuan belum dapat disimpan saat ini. Silakan coba lagi beberapa saat.']);
        }

        $pengajuan = [
            'nama' => trim($data['nama']),
            'usaha' => trim($data['usaha']),
            'kontak' => trim($data['kontak']),
            'jenis' => $data['jenis'],
            'pesan' => isset($data['pesan']) ? trim($data['pesan']) : null,
        ];

        DB::table('kerjasama_pengajuan')->insert([
            'nama' => $pengajuan['nama'],
            'usaha' => $pengajuan['usaha'],
            'kontak' => $pengajuan['kontak'],
            // Kolom lama dipertahankan untuk data historis; isinya kini
            // bentuk kerja sama yang diajukan, bukan paket harga.
            'paket' => $pengajuan['jenis'],
            'pesan' => $pengajuan['pesan'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pemberitahuan email tidak boleh menggagalkan pengajuan yang
        // sudah tersimpan; dashboard pemilik tetap menjadi catatan resmi.
        SponsorNotification::notifyOwner($pengajuan);

        return back()->with('status', 'Pengajuan kerja sama Anda diterima. Kami akan menghubungi Anda melalui kontak yang Anda cantumkan untuk membahas bentuk dan kesepakatan kerja samanya.');
    }
}
