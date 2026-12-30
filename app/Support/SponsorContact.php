<?php

namespace App\Support;

/**
 * Kontak langsung kemitraan berbayar dari konfigurasi pemilik.
 * Nilai yang tidak valid dianggap belum diatur agar halaman tidak
 * menampilkan alamat atau nomor yang keliru.
 */
class SponsorContact
{
    public static function email(): ?string
    {
        $email = trim((string) config('kerjasama.contact_email', ''));

        return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)
            ? $email
            : null;
    }

    public static function whatsappDisplay(): ?string
    {
        $raw = trim((string) config('kerjasama.contact_whatsapp', ''));

        return self::whatsappDigits() ? $raw : null;
    }

    public static function whatsappUrl(): ?string
    {
        $digits = self::whatsappDigits();
        if (!$digits) {
            return null;
        }

        $pesan = rawurlencode('Assalamu\'alaikum, saya ingin mengajukan kemitraan berbayar dengan Ekosistem Ekonomi Syariah.');

        return 'https://wa.me/' . $digits . '?text=' . $pesan;
    }

    private static function whatsappDigits(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) config('kerjasama.contact_whatsapp', ''));
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return preg_match('/^[1-9][0-9]{8,14}$/', $digits) ? $digits : null;
    }
}
