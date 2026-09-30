<?php

namespace Tests\Feature;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pemeriksaan struktur HTML yang bisa diotomatiskan: satu h1, heading tidak melompat level,
 * landmark, tautan "Lewati ke konten", alt gambar, dan label form.
 * (Kontras warna dan urutan fokus keyboard dicek manual di browser.)
 */
class AccessibilityTest extends TestCase
{
    use RefreshDatabase;

    private function publicUrls(): array
    {
        $work = Work::factory()->withCreators(2)->create();
        $creator = $work->creators->first();

        return [
            '/', '/belajar', '/struktur', '/pencapaian', '/pencapaian?sort=creator',
            '/pencapaian?creator='.$creator->slug, route('pencapaian.show', $work), '/halaman-tidak-ada',
        ];
    }

    private function adminUrls(): array
    {
        $work = Work::factory()->withCreators(1)->create();
        $creator = Creator::first();

        return [
            '/admin/creators', '/admin/creators/create', "/admin/creators/{$creator->id}/edit",
            '/admin/works', '/admin/works/create', "/admin/works/{$work->id}/edit",
        ];
    }

    private function dom(string $html): DOMXPath
    {
        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?>'.$html);
        libxml_clear_errors();

        return new DOMXPath($doc);
    }

    private function assertAccessibleStructure(string $url, string $html, bool $public): void
    {
        $xpath = $this->dom($html);

        // Satu h1, heading tidak melompat (h2 -> h4). Elemen tersembunyi template Alpine ikut dihitung.
        $headings = [];
        foreach ($xpath->query('//h1|//h2|//h3|//h4|//h5|//h6') as $heading) {
            $headings[] = (int) substr($heading->nodeName, 1);
        }
        $this->assertSame(1, count(array_keys($headings, 1)), "{$url}: harus tepat satu h1");
        $this->assertSame(1, $headings[0], "{$url}: heading pertama harus h1");
        foreach ($headings as $i => $level) {
            if ($i > 0) {
                $this->assertLessThanOrEqual($headings[$i - 1] + 1, $level, "{$url}: heading melompat dari h{$headings[$i - 1]} ke h{$level}");
            }
        }

        // Landmark & skip link.
        $this->assertSame(1, $xpath->query('//main[@id="konten"]')->length, "{$url}: satu <main id=konten>");
        $this->assertGreaterThan(0, $xpath->query('//a[@href="#konten"]')->length, "{$url}: tautan Lewati ke konten");
        $this->assertSame('#konten', $xpath->query('//body//a')->item(0)?->getAttribute('href'), "{$url}: skip link harus tautan pertama");
        if ($public) {
            $this->assertGreaterThan(0, $xpath->query('//header')->length, "{$url}: <header>");
            $this->assertGreaterThan(0, $xpath->query('//nav')->length, "{$url}: <nav>");
            $this->assertSame(1, $xpath->query('//footer')->length, "{$url}: <footer>");
        }

        // Semua gambar punya atribut alt (boleh kosong untuk dekorasi).
        foreach ($xpath->query('//img') as $img) {
            $this->assertTrue($img->hasAttribute('alt'), "{$url}: <img src={$img->getAttribute('src')}> tanpa alt");
        }

        // Setiap field form punya label (field di <template> Alpine memakai :id/:for, dicek di browser).
        foreach ($xpath->query('(//input[not(@type="hidden") and not(@type="submit")]|//select|//textarea)[not(ancestor::template)]') as $field) {
            /** @var DOMElement $field */
            $id = $field->getAttribute('id');
            $labelled = $field->hasAttribute('aria-label') || $field->hasAttribute('aria-labelledby')
                || ($id !== '' && $xpath->query("//label[@for='{$id}']")->length > 0)
                || $xpath->query('ancestor::label', $field)->length > 0;
            $name = $field->getAttribute('name') ?: $id;
            $this->assertTrue($labelled, "{$url}: field {$field->nodeName} [{$name}] tanpa label");
        }

        // Tombol ikon harus punya nama yang bisa dibaca.
        foreach ($xpath->query('//button') as $button) {
            $text = trim($button->textContent);
            $this->assertTrue($text !== '' || $button->hasAttribute('aria-label') || $xpath->query('descendant-or-self::*[@x-text]', $button)->length > 0,
                "{$url}: tombol tanpa teks/aria-label: ".substr($button->ownerDocument->saveHTML($button), 0, 200));
        }
    }

    public function test_public_pages_have_accessible_structure(): void
    {
        foreach ($this->publicUrls() as $url) {
            $this->assertAccessibleStructure($url, $this->get($url)->getContent(), public: true);
        }
    }

    public function test_admin_pages_have_accessible_structure(): void
    {
        $this->assertAccessibleStructure('/admin/login', $this->get('/admin/login')->getContent(), public: false);

        $this->actingAs(User::factory()->create());
        foreach ($this->adminUrls() as $url) {
            $this->assertAccessibleStructure($url, $this->get($url)->getContent(), public: false);
        }
    }
}
