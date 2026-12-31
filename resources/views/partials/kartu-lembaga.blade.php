<article class="card lembaga-card">
    <div class="lembaga-head">
        @include('partials.logo-lembaga', ['l' => $l])
        <div>
            <h3>{{ $l['nama'] }}</h3>
            <span class="badge badge-kategori">{{ $kategoriList[$l['kategori']] ?? $l['kategori'] }}</span>
        </div>
    </div>
    <p>{{ $l['peran'] }}</p>
    <ul class="layanan">
        @foreach(array_slice($l['layanan'], 0, 3) as $layanan)<li>{{ $layanan }}</li>@endforeach
    </ul>
    <p class="diiksa">Ditinjau dari sumber resmi · {{ $l['diperiksa'] ?? \App\Data\Lembaga::TANGGAL_AKSES }}</p>
    <div class="card-actions">
        <a class="btn btn-primary" style="flex:1 1 auto" href="{{ route('lembaga.show', $l['slug']) }}">{{ \App\Support\Bahasa::t('card.profile') }}</a>
        <a class="btn btn-outline-dark" style="flex:1 1 auto" href="{{ $l['url'] }}" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">{{ ($l['url_label'] ?? null) === 'Kanal resmi' ? \App\Support\Bahasa::t('card.channel') : \App\Support\Bahasa::t('card.official') }}</a>
    </div>
</article>
