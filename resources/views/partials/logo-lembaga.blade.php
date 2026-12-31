{{-- Logo resmi lembaga dari domain resminya, dengan fallback monogram
     otomatis bila logo belum terverifikasi atau gambar gagal dimuat. --}}
<div class="logo-lembaga logo-{{ $l['slug'] }} {{ ($besar ?? false) ? 'logo-lembaga-lg' : '' }} {{ empty($l['logo']) ? 'tanpa-logo' : '' }}"
     @if(!empty($l['logo_gelap'])) style="background:var(--zamrud-900)" @endif>
    @if(!empty($l['logo']))
        <img src="{{ str_starts_with((string) $l['logo'], 'data:') ? route('lembaga.logo', $l['slug']) : $l['logo'] }}" alt="Logo {{ $l['singkatan'] }}" loading="{{ ($besar ?? false) ? 'eager' : 'lazy' }}" decoding="async" referrerpolicy="no-referrer"
             onerror="this.remove();this.parentElement.classList.add('tanpa-logo')"
             onload="if(this.naturalWidth<=1&&this.naturalHeight<=1){this.remove();this.parentElement.classList.add('tanpa-logo')}">
    @endif
    @php($panjangSingkatan = mb_strlen($l['nama']))
    <span class="monogram {{ $panjangSingkatan <= 3 ? 'monogram-pendek' : ($panjangSingkatan <= 7 ? 'monogram-sedang' : ($panjangSingkatan <= 11 ? 'monogram-panjang' : 'monogram-sangat-panjang')) }}" aria-hidden="true">{{ $l['nama'] }}</span>
</div>
