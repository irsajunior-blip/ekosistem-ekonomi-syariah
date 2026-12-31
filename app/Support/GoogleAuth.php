<?php
namespace App\Support;

/** Login Google OAuth: aktif hanya bila kredensial dipasang pemilik. */
class GoogleAuth
{
    public static function configured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    public static function redirectUri(): string
    {
        return (string) config('services.google.redirect');
    }
}
