<article class="card lembaga-card">
    <div class="lembaga-head">
        @include('partials.logo-lembaga', ['l' => $l])
        <div>
            <span class="badge">{{ $kategoriList[$l['kategori']] ?? $l['kategori'] }}</span>
            <h3>{{ $l['nama'] }}</h3>
        </div>
    </div>
    <p>{{ $l['peran'] }}</p>
    <ul class="layanan">
        @foreach(array_slice($l['layanan'], 0, 3) as $layanan)<li>{{ $layanan }}</li>@endforeach
    </ul>
    <p class="diiksa">Ditinjau dari sumber resmi · {{ $l['diperiksa'] ?? \App\Data\Lembaga::TANGGAL_AKSES }}</p>
    <div class="card-actions">
        <a class="card-link" href="{{ route('lembaga.show', $l['slug']) }}">Profil lembaga →</a>
        <a class="card-link eksternal" href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">{{ $l['url_label'] ?? 'Situs resmi' }} ↗</a>
    </div>
</article>
