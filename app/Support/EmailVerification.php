<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

/**
 * Pengiriman tautan verifikasi email.
 *
 * Dua jalur yang didukung, dipilih dari environment:
 *  1. Resend API  — RESEND_API_KEY (+ MAIL_FROM_ADDRESS/MAIL_FROM_NAME).
 *  2. SMTP        — MAIL_MAILER=smtp + MAIL_HOST/MAIL_PORT/MAIL_USERNAME/
 *                   MAIL_PASSWORD/MAIL_FROM_ADDRESS.
 *
 * Bila keduanya belum dikonfigurasi, configured() bernilai false dan
 * pemanggil wajib jujur ke pengguna bahwa email belum terkirim; akun
 * tetap berstatus belum terverifikasi dan dashboard tetap terkunci.
 */
class EmailVerification
{
    /** Masa berlaku tautan verifikasi (menit). */
    public const LINK_MINUTES = 60;

    public static function configured(): bool
    {
        return self::resendConfigured() || self::smtpConfigured();
    }

    public static function resendConfigured(): bool
    {
        return (bool) env('RESEND_API_KEY');
    }

    public static function smtpConfigured(): bool
    {
        if (env('MAIL_MAILER') !== 'smtp') {
            return false;
        }
        $from = (string) env('MAIL_FROM_ADDRESS', '');

        return (bool) env('MAIL_HOST')
            && (bool) env('MAIL_USERNAME')
            && (bool) env('MAIL_PASSWORD')
            && $from !== ''
            && !str_ends_with(strtolower($from), '@example.com');
    }

    public static function fromAddress(): string
    {
        $from = trim((string) env('MAIL_FROM_ADDRESS', ''));
        if ($from !== '') {
            return $from;
        }

        // Alamat pengirim bawaan Resend; hanya dapat mengirim ke email
        // pemilik akun Resend sampai domain sendiri terverifikasi.
        return 'onboarding@resend.dev';
    }

    public static function fromName(): string
    {
        return trim((string) env('MAIL_FROM_NAME', '')) ?: 'Ekosistem Ekonomi Syariah';
    }

    /** Tautan verifikasi bertanda tangan yang kedaluwarsa. */
    public static function verificationUrl(User $user): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(self::LINK_MINUTES),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );
    }

    /**
     * Kirim email verifikasi. Mengembalikan true hanya bila penyedia
     * email menerima kiriman; false bila belum dikonfigurasi/gagal.
     */
    public static function send(User $user): bool
    {
        if (!self::configured() || $user->hasVerifiedEmail()) {
            return false;
        }

        $url = self::verificationUrl($user);
        $labelId = $user->memberIdLabel();
        $subject = 'Verifikasi email akun Ekosistem Ekonomi Syariah';
        $text = "Assalamu'alaikum {$user->name},\n\n"
            . "Terima kasih sudah mendaftar di Ekosistem Ekonomi Syariah. "
            . ($labelId ? "ID Anda adalah {$labelId}. " : '')
            . "Untuk mengaktifkan dashboard pribadi Anda, verifikasi alamat email ini melalui tautan berikut:\n\n"
            . $url . "\n\n"
            . 'Tautan berlaku ' . self::LINK_MINUTES . " menit. "
            . "Bila Anda tidak merasa mendaftar, abaikan email ini; akun yang belum terverifikasi akan dihapus otomatis.\n\n"
            . 'Ekosistem Ekonomi Syariah';
        $html = '<p>Assalamu\'alaikum ' . e($user->name) . ',</p>'
            . '<p>Terima kasih sudah mendaftar di <strong>Ekosistem Ekonomi Syariah</strong>. '
            . ($labelId ? 'ID Anda adalah <strong>' . e($labelId) . '</strong>. ' : '')
            . 'Untuk mengaktifkan dashboard pribadi Anda, verifikasi alamat email ini:</p>'
            . '<p><a href="' . e($url) . '" style="display:inline-block;padding:12px 22px;background:#0b5d3b;color:#ffffff;'
            . 'text-decoration:none;border-radius:999px;font-weight:bold">Verifikasi Email Saya</a></p>'
            . '<p>Tautan berlaku ' . self::LINK_MINUTES . ' menit. Bila tombol tidak bekerja, salin alamat ini ke browser:<br>'
            . '<a href="' . e($url) . '">' . e($url) . '</a></p>'
            . '<p>Bila Anda tidak merasa mendaftar, abaikan email ini; akun yang belum terverifikasi akan dihapus otomatis.</p>';

        return self::sendMessage($user->email, $user->name, $subject, $text, $html);
    }

    /**
     * Kirim email melalui Resend atau SMTP yang sudah dikonfigurasi.
     * Mengembalikan true hanya bila penyedia menerima kiriman.
     */
    public static function sendMessage(
        string $to,
        ?string $toName,
        string $subject,
        string $text,
        string $html,
        ?string $replyTo = null
    ): bool {
        if (!self::configured() || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            if (self::resendConfigured()) {
                $payload = [
                    'from' => self::fromName() . ' <' . self::fromAddress() . '>',
                    'to' => [$to],
                    'subject' => $subject,
                    'html' => $html,
                    'text' => $text,
                ];
                if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                    $payload['reply_to'] = $replyTo;
                }

                $response = Http::withToken((string) env('RESEND_API_KEY'))
                    ->acceptJson()
                    ->timeout(15)
                    ->post('https://api.resend.com/emails', $payload);

                if (!$response->successful()) {
                    Log::warning('Kirim email via Resend gagal', [
                        'status' => $response->status(),
                    ]);

                    return false;
                }

                return true;
            }

            Mail::raw($text, function ($message) use ($to, $toName, $subject, $html, $replyTo) {
                $message->to($to, $toName)
                    ->from(self::fromAddress(), self::fromName())
                    ->subject($subject)
                    ->html($html);
                if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
                    $message->replyTo($replyTo);
                }
            });

            return true;
        } catch (\Throwable $e) {
            Log::warning('Kirim email gagal', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
