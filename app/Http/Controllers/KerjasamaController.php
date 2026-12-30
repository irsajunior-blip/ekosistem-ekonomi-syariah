<?php
namespace App\Http\Controllers;

use App\Support\DatabaseSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Kerja sama & sponsor halal: halaman media kit dan formulir
 * pengajuan. Pengajuan tersimpan dan tampil di dashboard pengelola
 * (ID Anggota 1). Kebijakan: hanya produk/layanan halal.
 */
class KerjasamaController extends Controller
{
    public function index()
    {
        return view('kerja-sama.index');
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
            'paket' => ['required', 'in:UMKM Lokal,Lembaga & Brand,Sponsor Utama,Lainnya'],
            'pesan' => ['nullable', 'string', 'max:1000'],
            'setuju' => ['accepted'],
        ], [
            'setuju.accepted' => 'Anda perlu menyetujui kebijakan iklan halal kami.',
        ]);

        if (!DatabaseSetup::ensure()) {
            return back()->withInput()->withErrors(['nama' => 'Pengajuan belum dapat disimpan saat ini. Silakan coba lagi beberapa saat.']);
        }
        DB::table('kerjasama_pengajuan')->insert([
            'nama' => trim($data['nama']),
            'usaha' => trim($data['usaha']),
            'kontak' => trim($data['kontak']),
            'paket' => $data['paket'],
            'pesan' => isset($data['pesan']) ? trim($data['pesan']) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('status', 'Pengajuan kerja sama Anda diterima. Kami akan menghubungi Anda melalui kontak yang Anda cantumkan.');
    }
}
