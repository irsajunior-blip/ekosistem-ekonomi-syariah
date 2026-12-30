<?php
// Entry point Vercel (runtime vercel-php): teruskan semua request ke Laravel.
// Filesystem Vercel read-only kecuali /tmp, jadi compiled Blade diarahkan ke sana.
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0777, true);
}
require __DIR__ . '/../public/index.php';
