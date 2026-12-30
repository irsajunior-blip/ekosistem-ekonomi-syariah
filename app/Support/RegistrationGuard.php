<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Penjaga anti akun bodong untuk pendaftaran dan kirim ulang verifikasi.
 *
 * Berlapis: captcha hitungan sederhana, honeypot, waktu isi minimum,
 * blokir domain email sekali pakai, dan batas laju yang dicatat di
 * basis data (cache serverless tidak persisten antar-instance, jadi
 * RateLimiter berbasis cache saja tidak cukup di Vercel).
 */
class RegistrationGuard
{
    /** Detik minimum pengisian formulir pendaftaran (anti bot instan). */
    public const MIN_FILL_SECONDS = 3;

    /** Batas pendaftaran per alamat IP per jam. */
    public const MAX_REGISTER_PER_IP_HOUR = 5;

    /** Batas pendaftaran per alamat email per hari. */
    public const MAX_REGISTER_PER_EMAIL_DAY = 3;

    /** Jeda minimum kirim ulang email verifikasi (detik). */
    public const RESEND_COOLDOWN_SECONDS = 60;

    /** Batas kirim ulang email verifikasi per akun per hari. */
    public const MAX_RESEND_PER_DAY = 5;

    /** Domain email sekali pakai (disposable) yang umum dipakai akun bodong. */
    private const DISPOSABLE_DOMAINS = [
        '10minutemail.com', '10minutemail.net', '20minutemail.com', '33mail.com',
        'anonbox.net', 'burnermail.io', 'dispostable.com', 'dropmail.me',
        'emailondeck.com', 'fakeinbox.com', 'fakemail.net', 'getairmail.com',
        'getnada.com', 'grr.la', 'guerrillamail.biz', 'guerrillamail.com',
        'guerrillamail.de', 'guerrillamail.info', 'guerrillamail.net',
        'guerrillamail.org', 'guerrillamailblock.com', 'harakirimail.com',
        'inboxbear.com', 'inboxkitten.com', 'jetable.org', 'mail-temp.com',
        'mail.tm', 'mail7.io', 'mailcatch.com', 'maildrop.cc', 'mailinator.com',
        'mailinator.net', 'mailinator.org', 'mailnesia.com', 'mailnull.com',
        'mailsac.com', 'mintemail.com', 'moakt.com', 'mohmal.com',
        'mytemp.email', 'mytrashmail.com', 'nada.email', 'nada.ltd',
        'notsharingmy.info', 'nowmymail.com', 'pokemail.net', 'proxymail.eu',
        'rcpt.at', 'sharklasers.com', 'spam4.me', 'spambox.us', 'spamgourmet.com',
        'spaml.de', 'temp-mail.io', 'temp-mail.org', 'tempail.com',
        'tempemail.co', 'tempemail.net', 'tempinbox.com', 'tempmail.com',
        'tempmail.net', 'tempmailo.com', 'tempr.email', 'throwaway.email',
        'throwawaymail.com', 'tmail.com', 'trash-mail.com', 'trashmail.com',
        'trashmail.de', 'trashmail.net', 'trbvm.com',
        'vomoto.com', 'wegwerfmail.de', 'yopmail.com', 'yopmail.fr',
        'yopmail.net', 'yopmail.org', 'zainmax.net',
    ];

    public static function isDisposableEmail(string $email): bool
    {
        $domain = strtolower(trim((string) strrchr($email, '@'), '@'));

        return $domain !== '' && in_array($domain, self::DISPOSABLE_DOMAINS, true);
    }

    /**
     * Buat soal captcha hitungan baru, simpan jawabannya di sesi,
     * dan kembalikan teks soalnya untuk ditampilkan.
     */
    public static function newCaptcha(Request $request, string $key = 'register'): string
    {
        $a = random_int(2, 9);
        $b = random_int(2, 9);
        $request->session()->put("captcha_{$key}", [
            'answer' => $a + $b,
            'started_at' => time(),
        ]);

        return "{$a} + {$b}";
    }

    public static function captchaQuestion(Request $request, string $key = 'register'): ?string
    {
        // Soal hanya disimpan sebagai jawaban; teks soal dibuat ulang
        // bersamaan dengan jawaban baru agar selalu sinkron.
        return self::newCaptcha($request, $key);
    }

    /**
     * Periksa captcha + honeypot + waktu isi minimum.
     * Mengembalikan pesan kesalahan, atau null bila lolos.
     */
    public static function checkForm(Request $request, string $key = 'register', bool $enforceMinTime = true): ?string
    {
        // Honeypot: kolom tersembunyi yang hanya diisi bot.
        if (trim((string) $request->input('website', '')) !== '') {
            return 'Pendaftaran tidak dapat diproses. Muat ulang halaman lalu coba lagi.';
        }

        $captcha = $request->session()->get("captcha_{$key}");
        if (!is_array($captcha) || !isset($captcha['answer'], $captcha['started_at'])) {
            return 'Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.';
        }

        $elapsed = time() - (int) $captcha['started_at'];
        if ($elapsed > 7200) {
            return 'Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.';
        }
        if ($enforceMinTime && $elapsed < self::MIN_FILL_SECONDS) {
            return 'Formulir terisi terlalu cepat. Periksa kembali isian Anda lalu kirim ulang.';
        }

        $answer = $request->input('captcha');
        if (!is_numeric($answer) || (int) $answer !== (int) $captcha['answer']) {
            return 'Jawaban hitungan pengaman belum tepat. Coba lagi.';
        }

        return null;
    }

    public static function clearCaptcha(Request $request, string $key = 'register'): void
    {
        $request->session()->forget("captcha_{$key}");
    }

    /**
     * Batas laju pendaftaran berbasis basis data.
     * Mengembalikan pesan kesalahan bila batas terlampaui, null bila boleh.
     */
    public static function registerRateLimitError(Request $request, string $email): ?string
    {
        try {
            $ipCount = DB::table('auth_attempts')
                ->where('key_hash', self::keyHash('register_ip:' . $request->ip()))
                ->where('created_at', '>=', now()->subHour())
                ->count();
            if ($ipCount >= self::MAX_REGISTER_PER_IP_HOUR) {
                return 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi dalam satu jam.';
            }

            $emailCount = DB::table('auth_attempts')
                ->where('key_hash', self::keyHash('register_email:' . strtolower($email)))
                ->where('created_at', '>=', now()->subDay())
                ->count();
            if ($emailCount >= self::MAX_REGISTER_PER_EMAIL_DAY) {
                return 'Alamat email ini sudah terlalu sering didaftarkan hari ini. Masuk dengan akun yang ada atau coba lagi besok.';
            }
        } catch (\Throwable $e) {
            // Basis data tidak terbaca: gagal aman, jangan buka pendaftaran.
            return 'Layanan akun sedang tidak tersedia sesaat. Seluruh fitur portal tetap dapat digunakan tanpa masuk.';
        }

        return null;
    }

    public static function recordRegisterAttempt(Request $request, string $email): void
    {
        try {
            $now = now();
            DB::table('auth_attempts')->insert([
                ['key_hash' => self::keyHash('register_ip:' . $request->ip()), 'created_at' => $now],
                ['key_hash' => self::keyHash('register_email:' . strtolower($email)), 'created_at' => $now],
            ]);
        } catch (\Throwable $e) {
            // Pencatatan gagal tidak menggagalkan pendaftaran yang sah;
            // batas laju berikutnya tetap dihitung dari catatan yang ada.
        }
    }

    /**
     * Batas laju kirim ulang email verifikasi per akun.
     * Mengembalikan pesan kesalahan bila harus menunggu, null bila boleh.
     */
    public static function resendRateLimitError(int $userId): ?string
    {
        try {
            $last = DB::table('email_verification_sends')
                ->where('user_id', $userId)
                ->orderByDesc('created_at')
                ->first();
            if ($last && (time() - strtotime((string) $last->created_at)) < self::RESEND_COOLDOWN_SECONDS) {
                return 'Email verifikasi baru saja dikirim. Tunggu satu menit sebelum meminta kiriman berikutnya, dan periksa folder spam/promosi.';
            }

            $today = DB::table('email_verification_sends')
                ->where('user_id', $userId)
                ->where('created_at', '>=', now()->subDay())
                ->count();
            if ($today >= self::MAX_RESEND_PER_DAY) {
                return 'Batas kirim ulang hari ini sudah tercapai. Coba lagi besok, atau ganti alamat email Anda di bawah ini.';
            }
        } catch (\Throwable $e) {
            return 'Layanan akun sedang tidak tersedia sesaat. Coba lagi beberapa saat.';
        }

        return null;
    }

    public static function recordVerificationSend(int $userId): void
    {
        try {
            DB::table('email_verification_sends')->insert([
                'user_id' => $userId,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Abaikan: email sudah terkirim, pencatatan hanya untuk batas laju.
        }
    }

    private static function keyHash(string $key): string
    {
        return hash('sha256', $key);
    }
}
