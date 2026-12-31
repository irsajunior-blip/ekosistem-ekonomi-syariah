<?php
return [
    // Masuk dengan Google: isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET
    // di Environment Variables Vercel. Redirect URI yang didaftarkan di
    // Google Cloud Console harus persis sama dengan nilai redirect ini.
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', 'https://ekosistem-syariah.my.id/auth/google/callback'),
    ],
];
