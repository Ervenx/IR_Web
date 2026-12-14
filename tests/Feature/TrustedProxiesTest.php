<?php

namespace Tests\Feature;

use App\Support\TrustedProxies;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Server lab: Cloudflare Tunnel -> Traefik -> container. Semua request datang dari IP proxy, jadi tanpa
 * TRUSTED_PROXIES batas per IP (form kontak, login admin) berlaku untuk semua pengunjung sekaligus.
 */
class TrustedProxiesTest extends TestCase
{
    private const PROXY = '172.18.0.5';

    protected function tearDown(): void
    {
        TrustProxies::flushState();

        parent::tearDown();
    }

    private function contactFrom(string $clientIp)
    {
        return $this->withServerVariables(['REMOTE_ADDR' => self::PROXY])
            ->withHeaders(['X-Forwarded-For' => $clientIp, 'X-Forwarded-Proto' => 'https'])
            ->from('/')
            ->post(route('kontak.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'message' => 'Halo, saya ingin bertanya tentang open recruitment asisten.',
            ]);
    }

    public function test_contact_limit_is_per_visitor_behind_trusted_proxy(): void
    {
        Mail::fake();
        TrustedProxies::configure('10.0.0.0/8, 172.16.0.0/12,192.168.0.0/16,127.0.0.1');

        foreach (range(1, 3) as $i) {
            $this->contactFrom('203.0.113.10')->assertSessionHasNoErrors();
        }

        $this->contactFrom('203.0.113.10')->assertSessionHasErrors('contact');

        // Pengunjung lain lewat proxy yang sama tidak ikut terkena batas.
        $this->contactFrom('198.51.100.20')->assertSessionHasNoErrors();
        Mail::assertSentCount(4);
    }

    public function test_without_trusted_proxies_all_visitors_share_the_proxy_ip(): void
    {
        Mail::fake();
        TrustedProxies::configure(null);

        foreach (range(1, 3) as $i) {
            $this->contactFrom('203.0.113.'.$i)->assertSessionHasNoErrors();
        }

        $this->contactFrom('198.51.100.20')->assertSessionHasErrors('contact');
    }

    public function test_forwarded_https_and_client_ip_are_read_from_trusted_proxy(): void
    {
        TrustedProxies::configure('*');

        $this->withServerVariables(['REMOTE_ADDR' => self::PROXY])
            ->withHeaders(['X-Forwarded-For' => '203.0.113.10', 'X-Forwarded-Proto' => 'https'])
            ->get('/')
            ->assertOk()
            ->assertHeader('Strict-Transport-Security');

        $this->assertSame('203.0.113.10', request()->ip());
    }
}
