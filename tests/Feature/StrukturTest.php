<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrukturTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_renders_with_struktur_menu_active(): void
    {
        $html = $this->get('/struktur')
            ->assertOk()
            ->assertSee('<title>Struktur · Laboratorium Information Retrieval</title>', false)
            ->assertSee('<meta name="description" content="'.e(config('struktur.meta.description')).'">', false)
            ->assertSee('Struktur Kepengurusan Lab')
            ->assertSee('Tahun Ajaran 2025-2026')
            ->assertSee('Meet Our')
            ->getContent();

        $header = substr($html, strpos($html, '<header'), strpos($html, '</header>') - strpos($html, '<header'));
        preg_match_all('/aria-current="page"[^>]*>\s*([^<]+?)\s*</', $header, $matches);
        $this->assertSame(['Struktur', 'Struktur'], $matches[1]);
    }

    public function test_head_of_lab_and_all_nine_members_are_shown_with_positions(): void
    {
        $response = $this->get('/struktur');

        $response->assertSee('aria-label="Kepala Lab: Dine Tiara Kusuma, S.T., M.Kom"', false);

        $expected = [
            'Bendahara' => 'Hilda Maghfira Genansi',
            'Koor Lab' => 'Ahmad Zulfadli',
            'Sekretaris' => 'Jahraini Saputri',
            'Software 1' => 'Michael Christia Putra',
            'Hardware 1' => 'Rafi Daniswara Putra W.',
            'Media' => 'Suci Dwi Aprilia',
            'Software 2' => 'Muh Bintang Putra Erfin',
            'Hardware 2' => 'Rama Dinantiar',
            'Inventaris' => 'Zahra Windi Aulia',
        ];

        $this->assertSame($expected, collect(config('struktur.pengurus'))->pluck('name', 'position')->all());

        foreach ($expected as $position => $name) {
            $response->assertSee('aria-label="'.e("{$position}: {$name}").'"', false)
                ->assertSee('alt="'.e("{$name}, {$position}").'"', false);
        }

        // Urutan grid mengikuti desain (baris per baris).
        $response->assertSeeInOrder(array_values($expected));
    }

    public function test_period_label_comes_from_config(): void
    {
        config(['struktur.periode' => '26/27']);

        $this->get('/struktur')->assertSee('Periode 26/27');
    }

    public function test_all_photos_referenced_by_config_exist(): void
    {
        $photos = collect(config('struktur.pengurus'))->pluck('photo')
            ->merge(collect(config('struktur.new_members.members'))->pluck('photo'))
            ->push(config('struktur.kepala.photo'), config('struktur.tim.photo'));

        $this->assertCount(19, $photos->unique());
        foreach ($photos as $photo) {
            $this->assertFileExists(public_path($photo));
        }

        $this->assertFileExists(public_path('images/struktur/bingkai-bg.webp'));
        $this->assertFileExists(public_path('images/struktur/panel-tab.svg'));
    }

    public function test_footer_links_to_this_page(): void
    {
        $this->get('/')->assertSee('href="'.route('struktur').'"', false);
    }

    public function test_new_member_section_lists_eight_members_below_the_board(): void
    {
        $html = $this->get('/struktur')->assertOk()->getContent();
        $members = config('struktur.new_members.members');

        $this->assertCount(8, $members);
        $this->assertStringContainsString('>Our New Member</h2>', $html);

        // Bagian member baru berada setelah daftar pengurus.
        $section = substr($html, strpos($html, 'aria-labelledby="member-judul"'));
        $this->assertGreaterThan(strpos($html, 'aria-labelledby="pengurus-judul"'), strpos($html, 'aria-labelledby="member-judul"'));

        foreach ($members as $person) {
            $this->assertStringContainsString('aria-label="Member: '.e($person['name']).'"', $section);
            $this->assertStringContainsString(asset($person['photo']), $section);
        }
        $this->assertSame(8, substr_count($section, 'tabindex="0"'), 'Setiap kartu member bisa difokus (pop-up juga saat fokus keyboard)');
    }
}
