{{-- Logo fix Ekosistem Syariah: satu-satunya acuan lockup brand.
     Ikon kubah emas + nama + subjudul, bentuk dan teks sama persis
     di header, footer, dan halaman masuk/daftar. Jangan buat varian
     brand lain; ubah di sini saja bila perlu.
     Parameter: $ukuran = 'kecil'|'sedang'|'besar', $tema = 'gelap'|'terang'. --}}
@php
    $ukuran = $ukuran ?? 'sedang';
    $tema = $tema ?? 'gelap';
    $sisi = ['kecil' => 28, 'sedang' => 44, 'besar' => 48][$ukuran] ?? 44;
@endphp
<span class="logo-lockup logo-{{ $ukuran }} logo-tema-{{ $tema }}">
    <img src="{{ asset('logo.svg') }}" alt="{{ \App\Support\Bahasa::t('logo.alt') }}" width="{{ $sisi }}" height="{{ $sisi }}">
    <span class="brand-text">
        <strong>Ekosistem <span>Syariah</span></strong>
        <small>{{ \App\Support\Bahasa::t('brand.small') }}</small>
    </span>
</span>
