<?php
namespace App\Providers;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void
    {
        // Domain resmi portal. Di produksi semua URL absolut (canonical,
        // og:url, sitemap, JSON-LD, tautan email) memakai domain ini,
        // termasuk bila halaman dibuka lewat www atau alamat vercel.app lama.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
            URL::forceRootUrl('https://ekosistem-syariah.my.id');
        }
    }
}
