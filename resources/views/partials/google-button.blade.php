<style>
.google-masuk{display:grid;gap:10px;margin:0 0 18px}
.google-btn{display:flex;align-items:center;justify-content:center;gap:12px;min-height:52px;padding:12px 18px;
  border:1px solid #d8dee2;border-radius:10px;background:#fff;color:#1f2a24;font-weight:700;font-size:1rem;
  text-decoration:none;transition:border-color .15s ease,background .15s ease}
.google-btn:hover,.google-btn:focus-visible{border-color:#9db8a8;background:#f7faf8}
.google-btn svg{flex:none}
.google-pemisah{display:flex;align-items:center;gap:14px;color:var(--muted);font-size:.88rem}
.google-pemisah::before,.google-pemisah::after{content:"";flex:1;height:1px;background:#e2e8e4}
.google-segera{margin:0;text-align:center;color:var(--muted);font-size:.88rem}
</style>
<div class="google-masuk">
  <a class="google-btn" href="{{ route('google.redirect') }}">
    <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34.3 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34.3 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C36.9 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>
    <span>{{ \App\Support\Bahasa::t('auth.google') }}</span>
  </a>
  @unless(\App\Support\GoogleAuth::configured())
    <p class="google-segera">{{ \App\Support\Bahasa::t('auth.google_soon') }}</p>
  @endunless
  <div class="google-pemisah" aria-hidden="true"><span>{{ \App\Support\Bahasa::t('auth.or') }}</span></div>
</div>
