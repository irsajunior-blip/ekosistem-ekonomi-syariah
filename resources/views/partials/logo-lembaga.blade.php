{{-- Logo resmi lembaga dari domain resminya, dengan fallback monogram
     otomatis bila logo belum terverifikasi atau gambar gagal dimuat. --}}
<div class="logo-lembaga {{ ($besar ?? false) ? 'logo-lembaga-lg' : '' }} {{ empty($l['logo']) ? 'tanpa-logo' : '' }}"
     @if(!empty($l['logo_gelap'])) style="background:var(--zamrud-900)" @endif>
    @if(!empty($l['logo']))
        <img src="{{ $l['logo'] }}" alt="Logo {{ $l['singkatan'] }}" loading="lazy"
             onerror="this.remove();this.parentElement.classList.add('tanpa-logo')">
    @endif
    <span class="monogram" aria-hidden="true">{{ $l['singkatan'] }}</span>
</div>
