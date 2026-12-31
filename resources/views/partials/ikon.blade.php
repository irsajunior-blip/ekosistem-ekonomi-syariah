{{-- Ikon garis orisinal (SVG inline, zamrud + aksen emas).
     Pemakaian: @include('partials.ikon', ['nama' => 'keuangan'])
     Nama tersedia: keuangan, ziswaf, pasar, lembaga, edukasi,
     kalkulator, beranda, akun, kembali. Warna mengikuti color elemen induk. --}}
<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false">
@switch($nama ?? '')
    @case('keuangan')
        {{-- Gedung bank: atap segitiga, kolom, alas --}}
        <path d="M3 9.5 12 4l9 5.5"/>
        <path d="M4.5 9.5h15"/>
        <path d="M6.5 12.5v5M10.2 12.5v5M13.8 12.5v5M17.5 12.5v5"/>
        <path d="M4 20.5h16M5.5 17.5h13"/>
        <circle class="isi-emas" cx="12" cy="8" r="1.15"/>
        @break
    @case('ziswaf')
        {{-- Dua tangan menengadah dengan hati di atasnya --}}
        <path class="emas" d="M12 10.6c-2.6-1.9-3.9-3.2-3.9-4.7 0-1.1.8-1.9 1.9-1.9.8 0 1.6.5 2 1.2.4-.7 1.2-1.2 2-1.2 1.1 0 1.9.8 1.9 1.9 0 1.5-1.3 2.8-3.9 4.7Z"/>
        <path d="M3.5 13.2c2.4 4 5.1 6 8.5 6s6.1-2 8.5-6"/>
        <path d="M3.5 13.2 5.8 12M20.5 13.2 18.2 12"/>
        @break
    @case('pasar')
        {{-- Tas belanja dengan tanda centang halal --}}
        <path d="M5.8 8h12.4l-1.1 12.2a1 1 0 0 1-1 .8H7.9a1 1 0 0 1-1-.8L5.8 8Z"/>
        <path d="M9 10.5V6.8a3 3 0 0 1 6 0v3.7"/>
        <path class="emas" d="m9.4 15.2 1.9 1.9 3.4-3.9"/>
        @break
    @case('lembaga')
        {{-- Gugus gedung lembaga --}}
        <path d="M4 21V9.5A1.5 1.5 0 0 1 5.5 8h4A1.5 1.5 0 0 1 11 9.5V21"/>
        <path d="M11 21V5.5A1.5 1.5 0 0 1 12.5 4h5A1.5 1.5 0 0 1 19 5.5V21"/>
        <path d="M2.8 21h18.4"/>
        <path class="emas titik" d="M7.5 12h.01M7.5 15.5h.01M15 8.5h.01M15 12h.01M15 15.5h.01"/>
        @break
    @case('edukasi')
        {{-- Buku terbuka --}}
        <path d="M12 6.2C10 4.6 7.4 4 4 4v14.2c3.4 0 6 .6 8 2.2 2-1.6 4.6-2.2 8-2.2V4c-3.4 0-6 .6-8 2.2Z"/>
        <path d="M12 6.2v14.2"/>
        <path class="emas" d="M7 8.2c1.2 0 2.2.2 3 .6M14 8.8c.8-.4 1.8-.6 3-.6"/>
        @break
    @case('kalkulator')
        {{-- Kalkulator --}}
        <rect x="6" y="3" width="12" height="18" rx="2.2"/>
        <path class="emas" d="M9 7.2h6"/>
        <path class="titik" d="M9.2 11.4h.01M12 11.4h.01M14.8 11.4h.01M9.2 14.6h.01M12 14.6h.01M14.8 14.6h.01M9.2 17.8h.01M12 17.8h.01M14.8 17.8h.01"/>
        @break
    @case('beranda')
        {{-- Rumah --}}
        <path d="m4 11 8-6.8L20 11"/>
        <path d="M6.3 9.3V20a1 1 0 0 0 1 1h9.4a1 1 0 0 0 1-1V9.3"/>
        <path class="emas" d="M10 21v-5.2h4V21"/>
        @break
    @case('akun')
        {{-- Pengguna --}}
        <circle cx="12" cy="8" r="3.7"/>
        <path d="M4.8 20.4c1.5-3.3 4.1-5 7.2-5s5.7 1.7 7.2 5"/>
        @break
    @case('skor')
        <path d="M4 19.5h16"/>
        <path d="M6.5 19.5v-5M11 19.5V9M15.5 19.5v-8M20 19.5V6.5"/>
        <path class="emas" d="m6 11 4.5-3 4 2L19 5.5"/>
        @break
    @case('radar')
        <circle cx="12" cy="12" r="8.5"/>
        <circle cx="12" cy="12" r="4.5"/>
        <path class="emas" d="M12 12 18 6"/>
        <circle class="isi-emas" cx="12" cy="12" r="1.2"/>
        @break
    @case('jejak')
        <path d="M12 21s-6.5-5.4-6.5-10.3A6.5 6.5 0 0 1 12 4a6.5 6.5 0 0 1 6.5 6.7C18.5 15.6 12 21 12 21Z"/>
        <circle class="emas" cx="12" cy="10.5" r="2.4"/>
        @break
    @case('simulasi')
        <path d="M5 7.5h11M13 4l3.5 3.5L13 11"/>
        <path d="M19 16.5H8M11 13l-3.5 3.5L11 20"/>
        @break
    @case('tanya')
        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v9a1.5 1.5 0 0 1-1.5 1.5H10l-5 4v-4H5.5A1.5 1.5 0 0 1 4 14.5v-9Z"/>
        <path class="emas" d="M9.8 8.2c.3-1 1.2-1.6 2.2-1.6 1.2 0 2.1.8 2.1 1.8 0 1.4-2 1.6-2 3"/>
        <path class="titik" d="M12 13.6h.01"/>
        @break
    @case('faraid')
        <circle cx="9" cy="8" r="3.2"/>
        <path d="M3.5 20c1.2-3 3.1-4.5 5.5-4.5s4.3 1.5 5.5 4.5"/>
        <circle class="emas" cx="17" cy="9.5" r="2.5"/>
        <path d="M15.5 15.8c2.2.2 3.9 1.6 5 4.2"/>
        @break
    @case('kalender')
        <rect x="4" y="5.5" width="16" height="15" rx="2"/>
        <path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/>
        <path class="emas titik" d="M8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01"/>
        @break
    @case('sertifikasi')
        <circle cx="12" cy="10" r="6"/>
        <path class="emas" d="m9.3 10 2 2 3.6-3.9"/>
        <path d="m8.2 15-1.7 5 5.5-2.7 5.5 2.7-1.7-5"/>
        @break
    @case('umkm')
        <path d="M4.5 10.5 6 4.5h12l1.5 6"/>
        <path d="M4.5 10.5a2.8 2.8 0 0 0 5.5 0 2.8 2.8 0 0 0 5.5 0 2.8 2.8 0 0 0 4 2.2V20H4.5v-9.5Z"/>
        <path class="emas" d="M9.5 20v-4.5h5V20"/>
        @break
    @case('kerja-sama')
        <path d="m8.5 12.5 3 3a2.1 2.1 0 0 0 3 0l1.5-1.5"/>
        <path d="M11 7.5 13.5 5a2.4 2.4 0 0 1 3.4 0l2.1 2.1a2.4 2.4 0 0 1 0 3.4L16.5 13"/>
        <path d="M13 16.5 10.5 19a2.4 2.4 0 0 1-3.4 0L5 16.9a2.4 2.4 0 0 1 0-3.4L7.5 11"/>
        @break
    @case('tentang')
        <circle cx="9" cy="8.5" r="3.2"/>
        <path d="M3.5 19.5c.8-3 2.8-4.5 5.5-4.5s4.7 1.5 5.5 4.5"/>
        <circle cx="17" cy="9.5" r="2.4"/>
        <path class="emas" d="M16.2 15.2c2 .2 3.5 1.6 4.1 4"/>
        @break
    @default
        {{-- Bintang delapan sudut --}}
        <path d="M12 3l1.8 4.7L18.5 6l-1.7 4.7L21.5 12l-4.7 1.3L18.5 18l-4.7-1.7L12 21l-1.8-4.7L5.5 18l1.7-4.7L2.5 12l4.7-1.3L5.5 6l4.7 1.7L12 3Z"/>
        <circle class="isi-emas" cx="12" cy="12" r="1.4"/>
@endswitch
</svg>
