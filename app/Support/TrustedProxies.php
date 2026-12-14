<?php

namespace App\Support;

use Illuminate\Http\Middleware\TrustProxies;

/**
 * Di belakang reverse proxy (server lab: Cloudflare Tunnel, Traefik, lalu container), IP pengunjung dan skema
 * https hanya terbaca benar kalau proxy dipercaya. Tanpa itu semua pengunjung terbaca satu IP, sehingga batas
 * form kontak (3/menit per IP) dan login admin berlaku untuk semua orang sekaligus, dan HSTS tidak terkirim.
 *
 * Nilai dari config `app.trusted_proxies` (env TRUSTED_PROXIES): IP/rentang dipisah koma, atau `*` untuk semua.
 * Sama dengan cara project portal Lab IR.
 */
class TrustedProxies
{
    public static function configure(?string $proxies): void
    {
        $proxies = trim((string) $proxies);

        if ($proxies === '') {
            return;
        }

        TrustProxies::at($proxies === '*'
            ? '*'
            : array_values(array_filter(array_map('trim', explode(',', $proxies)))));
    }
}
