<article class="card lembaga-card">
    <div class="lembaga-head">
        <div class="monogram" aria-hidden="true">{{ $l['singkatan'] }}</div>
        <div>
            <span class="badge">{{ $kategoriList[$l['kategori']] ?? $l['kategori'] }}</span>
            <h3>{{ $l['nama'] }}</h3>
        </div>
    </div>
    <p>{{ $l['peran'] }}</p>
    <ul class="layanan">
        @foreach(array_slice($l['layanan'], 0, 3) as $layanan)<li>{{ $layanan }}</li>@endforeach
    </ul>
    <div class="card-actions">
        <a class="card-link" href="{{ route('lembaga.show', $l['slug']) }}">Profil lembaga →</a>
        <a class="card-link eksternal" href="{{ $l['url'] }}" target="_blank" rel="noopener">Situs resmi ↗</a>
    </div>
</article>
