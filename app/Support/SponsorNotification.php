<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Pemberitahuan email kepada pemilik portal (ID Unique : 1) setiap ada
 * pengajuan kemitraan. Kegagalan email tidak membatalkan pengajuan:
 * data tetap tersimpan dan tampil di dashboard pemilik.
 */
class SponsorNotification
{
    /** @param array{nama:string,usaha:string,kontak:string,jenis:string,pesan:?string} $pengajuan */
    public static function notifyOwner(array $pengajuan): bool
    {
        try {
            if (!EmailVerification::configured()) {
                return false;
            }

            $owner = DB::table('users')
                ->where('member_no', 1)
                ->first(['name', 'email']);
            if (!$owner || !filter_var($owner->email, FILTER_VALIDATE_EMAIL)) {
                return false;
            }

            $dashboardUrl = rtrim((string) config('app.url', ''), '/') . '/dashboard';
            $subject = 'Pengajuan kemitraan baru — Ekosistem Ekonomi Syariah';
            $pesan = trim((string) ($pengajuan['pesan'] ?? ''));
            $text = "Assalamu'alaikum {$owner->name},\n\n"
                . "Ada pengajuan kemitraan baru yang masuk melalui halaman Kerja Sama.\n\n"
                . "Nama: {$pengajuan['nama']}\n"
                . "Usaha/Lembaga: {$pengajuan['usaha']}\n"
                . "Kontak pengaju: {$pengajuan['kontak']}\n"
                . "Bentuk kerja sama: {$pengajuan['jenis']}\n"
                . ($pesan !== '' ? "Pesan: {$pesan}\n" : '')
                . "\nPengajuan ini juga tersimpan di dashboard Anda:\n{$dashboardUrl}\n\n"
                . 'Ekosistem Ekonomi Syariah';
            $html = '<p>Assalamu\'alaikum ' . e($owner->name) . ',</p>'
                . '<p>Ada pengajuan kemitraan baru yang masuk melalui halaman Kerja Sama.</p>'
                . '<ul>'
                . '<li><strong>Nama:</strong> ' . e($pengajuan['nama']) . '</li>'
                . '<li><strong>Usaha/Lembaga:</strong> ' . e($pengajuan['usaha']) . '</li>'
                . '<li><strong>Kontak pengaju:</strong> ' . e($pengajuan['kontak']) . '</li>'
                . '<li><strong>Bentuk kerja sama:</strong> ' . e($pengajuan['jenis']) . '</li>'
                . ($pesan !== '' ? '<li><strong>Pesan:</strong> ' . nl2br(e($pesan)) . '</li>' : '')
                . '</ul>'
                . '<p>Pengajuan ini juga tersimpan di dashboard Anda:</p>'
                . '<p><a href="' . e($dashboardUrl) . '" style="display:inline-block;padding:12px 22px;background:#0b5d3b;color:#ffffff;'
                . 'text-decoration:none;border-radius:999px;font-weight:bold">Buka Dashboard</a></p>';

            $replyTo = filter_var($pengajuan['kontak'], FILTER_VALIDATE_EMAIL)
                ? $pengajuan['kontak']
                : null;

            return EmailVerification::sendMessage(
                $owner->email,
                $owner->name,
                $subject,
                $text,
                $html,
                $replyTo
            );
        } catch (\Throwable $e) {
            Log::warning('Pemberitahuan pengajuan kemitraan gagal', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
