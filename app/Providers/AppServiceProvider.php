<?php

namespace App\Providers;

use App\Support\TrustedProxies;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        TrustedProxies::configure(config('app.trusted_proxies'));

        // HTTPS diurus proxy (Cloudflare), container hanya menerima HTTP. Kalau proxy belum dipercaya, Laravel
        // mengira koneksinya HTTP dan membuat URL aset http:// yang diblokir browser (mixed content).
        // Ikuti skema APP_URL di produksi.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Form Contact Us: maksimal 3 kiriman per menit per IP. Saat lewat batas,
        // kembali ke form dengan pesan error alih-alih halaman 429.
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip())->response(function () {
                return redirect()->to(url()->previous().'#kontak')
                    ->withInput()
                    ->withErrors(['contact' => 'Terlalu banyak pesan terkirim. Coba lagi dalam satu menit.']);
            });
        });
    }
}
