<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicLayoutTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'home' => ['/', 'Home'],
            'belajar' => ['/belajar', 'Belajar'],
            'struktur' => ['/struktur', 'Struktur'],
            'pencapaian' => ['/pencapaian', 'Pencapaian'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_uses_public_layout_with_active_menu(string $url, string $label): void
    {
        $html = $this->get($url)->assertOk()
            ->assertSee('id="kontak"', false)
            ->assertSee('© 2026 Laboratorium Information Retrieval', false)
            ->getContent();

        // Menu aktif (desktop + mobile) di navbar hanya untuk halaman ini.
        $header = substr($html, strpos($html, '<header'), strpos($html, '</header>') - strpos($html, '<header'));
        preg_match_all('/aria-current="page"[^>]*>\s*([^<]+?)\s*</', $header, $matches);
        $this->assertSame([$label, $label], $matches[1]);
    }

    public function test_login_button_opens_external_url(): void
    {
        config(['lab.external_login_url' => 'https://login.example.test']);

        $this->get('/')->assertSee('href="https://login.example.test"', false);
    }
}
