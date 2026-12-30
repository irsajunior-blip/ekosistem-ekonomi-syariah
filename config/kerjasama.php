<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Kontak kemitraan berbayar
    |--------------------------------------------------------------------------
    |
    | Diisi pemilik melalui Environment Variables Vercel. Bila kosong,
    | halaman kerja sama hanya menampilkan formulir pengajuan resmi dan
    | tidak mengarang alamat email atau nomor WhatsApp.
    |
    */
    'contact_email' => env('SPONSOR_CONTACT_EMAIL'),
    'contact_whatsapp' => env('SPONSOR_CONTACT_WHATSAPP'),
];
