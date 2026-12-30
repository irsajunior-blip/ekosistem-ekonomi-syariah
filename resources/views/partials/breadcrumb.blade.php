{{--
    Breadcrumb + tombol kembali untuk halaman detail.

    Cara pakai (letakkan di awal @section('content'), sebelum judul halaman):

        @include('partials.breadcrumb', [
            'jejak' => [
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Lembaga', 'url' => route('lembaga.index')],
                ['label' => $l['nama'], 'url' => null],
            ],
            'kembali' => [
                'label' => 'Kembali ke daftar lembaga',
                'url' => route('lembaga.index'),
            ],
        ])

    Keterangan:
    - $jejak   : array item ['label' => string, 'url' => string|null].
                 Item TERAKHIR selalu dirender sebagai teks halaman saat ini
                 (aria-current="page"), walau 'url'-nya terisi. Item lain
                 tanpa 'url' dirender sebagai teks biasa.
    - $kembali : OPSIONAL. ['label' => string, 'url' => string] untuk tombol
                 kembali besar (min-height 52px, mudah disentuh di HP).
                 Hapus kunci ini bila tombol kembali tidak diperlukan;
                 breadcrumb tetap tampil sendiri.
    - Bila keduanya kosong, partial ini tidak merender apa pun.
    Gaya ada di public/css/app.css: .breadcrumb-wrap, .btn-kembali,
    .breadcrumb, .breadcrumb-pemisah.
--}}
@if(!empty($kembali['url']) || !empty($jejak))
    <div class="breadcrumb-wrap">
        @if(!empty($kembali['url']))
            <a class="btn-kembali" href="{{ $kembali['url'] }}">
                <span class="btn-kembali-ikon">@include('partials.ikon', ['nama' => 'kembali'])</span>
                <span>{{ $kembali['label'] ?? 'Kembali' }}</span>
            </a>
        @endif
        @if(!empty($jejak))
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol>
                    @foreach($jejak as $item)
                        <li>
                            @if(!$loop->first)
                                <span class="breadcrumb-pemisah" aria-hidden="true">@include('partials.ikon-panah', ['jenis' => 'chevron'])</span>
                            @endif
                            @if($loop->last)
                                <span aria-current="page">{{ $item['label'] ?? '' }}</span>
                            @elseif(!empty($item['url']))
                                <a href="{{ $item['url'] }}">{{ $item['label'] ?? '' }}</a>
                            @else
                                <span>{{ $item['label'] ?? '' }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
@endif
