<?php

namespace Tests\Feature;

use App\Http\Middleware\SecurityHeaders;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_blocks_admin_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeText('User-agent: *')
            ->assertSeeText('Disallow: /admin')
            ->assertSeeText('Sitemap: '.route('sitemap'));
    }

    public function test_sitemap_lists_public_pages_and_every_work(): void
    {
        $works = Work::factory()->withCreators(1)->count(3)->create();

        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml harus XML yang valid');

        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }

        foreach ([route('home'), route('belajar'), route('struktur'), route('pencapaian.index')] as $url) {
            $this->assertContains($url, $locs);
        }
        foreach ($works as $work) {
            $this->assertContains(route('pencapaian.show', $work), $locs);
        }
        $this->assertEmpty(array_filter($locs, fn ($loc) => str_contains($loc, '/admin')));
    }

    public function test_unknown_url_shows_styled_404_with_public_layout(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada')->assertNotFound();

        $response->assertSee('<title>Halaman Tidak Ditemukan · Laboratorium Information Retrieval</title>', false)
            ->assertSee('<meta name="robots" content="noindex">', false)
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('id="kontak"', false)
            ->assertDontSee('rel="canonical"', false);

        // Route::fallback menjalankan middleware web, jadi form Contact Us punya token CSRF.
        $this->assertMatchesRegularExpression('/name="_token" value="[^"]+"/', $response->getContent());
    }

    public function test_missing_work_uses_the_same_404_page(): void
    {
        $this->get('/pencapaian/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    #[DataProvider('minimalErrors')]
    public function test_other_error_pages_are_styled(int $status, string $title): void
    {
        Route::get('/_uji-error', fn () => abort($status));

        $this->get('/_uji-error')
            ->assertStatus($status)
            ->assertSee($title)
            ->assertSee('Error '.$status)
            ->assertSee('Kembali ke Home')
            ->assertSee('<meta name="robots" content="noindex">', false);
    }

    public static function minimalErrors(): array
    {
        return [
            '419' => [419, 'Sesi kedaluwarsa'],
            '429' => [429, 'Terlalu banyak permintaan'],
            '500' => [500, 'Terjadi kesalahan di server'],
        ];
    }

    public function test_admin_pages_are_noindex(): void
    {
        $this->get('/admin/login')->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->actingAs(User::factory()->create())
            ->get('/admin/creators')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_public_pages_have_canonical_and_open_graph(): void
    {
        $work = Work::factory()->withCreators(1)->create();

        $this->get('/')
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/og-default.jpg').'">', false)
            ->assertDontSee('name="robots"', false);

        $this->get('/pencapaian?sort=creator&page=1')
            ->assertSee('<link rel="canonical" href="'.e(route('pencapaian.index', ['sort' => 'creator'])).'">', false)
            ->assertSee('<title>Creator Pencapaian · ', false);

        $this->get(route('pencapaian.show', $work))
            ->assertSee('<link rel="canonical" href="'.route('pencapaian.show', $work).'">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:title" content="'.e($work->title).' · ', false);
    }

    public function test_every_public_page_has_a_unique_title_and_description(): void
    {
        $work = Work::factory()->withCreators(1)->create();
        $urls = ['/', '/belajar', '/struktur', '/pencapaian', '/pencapaian?sort=creator', route('pencapaian.show', $work)];

        $titles = $descriptions = [];
        foreach ($urls as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/', $html, $title);
            preg_match('/<meta name="description" content="(.*?)">/', $html, $description);
            $titles[] = $title[1];
            $descriptions[] = $description[1];
        }

        $this->assertSame($titles, array_unique($titles));
        $this->assertSame($descriptions, array_unique($descriptions));
    }

    public function test_security_headers_are_sent_on_pages_and_errors(): void
    {
        foreach (['/', '/admin/login', '/halaman-yang-tidak-ada'] as $url) {
            $response = $this->get($url);

            foreach (SecurityHeaders::HEADERS as $name => $value) {
                $response->assertHeader($name, $value);
            }
            $response->assertHeaderMissing('Strict-Transport-Security');
        }
    }

    public function test_hsts_only_over_https(): void
    {
        $this->get('https://localhost/robots.txt')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_favicon_and_manifest_files_exist(): void
    {
        foreach (['favicon.ico', 'favicon-32x32.png', 'apple-touch-icon.png', 'icon-192.png', 'icon-512.png', 'site.webmanifest', 'images/og-default.jpg'] as $file) {
            $this->assertFileExists(public_path($file));
        }

        $this->get('/')->assertSee('<link rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'">', false);
    }
}
