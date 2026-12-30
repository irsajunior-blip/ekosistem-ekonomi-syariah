{{-- Slot sponsor berlabel jelas. Kosong = ajakan sponsor pertama yang profesional. --}}
<aside class="sponsor" aria-label="{{ \App\Support\Bahasa::t('sponsor.aria') }}">
  <span class="sponsor-label">{{ \App\Support\Bahasa::t('sponsor.label') }}</span>
  <div class="sponsor-isi">
    <div>
      <p class="sponsor-judul">{{ \App\Support\Bahasa::t('sponsor.title') }}</p>
      <p class="sponsor-teks">{{ \App\Support\Bahasa::t('sponsor.text') }}</p>
    </div>
    <a class="btn btn-gold" href="{{ route('kerja-sama.index') }}">{{ \App\Support\Bahasa::t('sponsor.cta') }}</a>
  </div>
</aside>
