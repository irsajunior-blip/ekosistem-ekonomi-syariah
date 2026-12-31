<?php
namespace App\Support;

/** Login Google OAuth: aktif hanya bila kredensial dipasang pemilik. */
class GoogleAuth
{
    public static function configured(): bool
    {
        return self::clientId() !== '' && self::clientSecret() !== '';
    }

    /** Trim: tempelan dari JSON/konsol sering membawa spasi atau newline. */
    public static function clientId(): string
    {
        return trim((string) config('services.google.client_id'));
    }

    public static function clientSecret(): string
    {
        return trim((string) config('services.google.client_secret'));
    }

    public static function redirectUri(): string
    {
        return trim((string) config('services.google.redirect'));
    }
}
