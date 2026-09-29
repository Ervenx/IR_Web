<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_all_sections_with_anchor_ids(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSeeInOrder([
            'id="hero"', 'id="visi-misi"', 'id="program"', 'id="mata-kuliah"', 'id="tools"', 'id="kontak"',
        ], false);

        $response
            ->assertSee('<title>Home · Laboratorium Information Retrieval</title>', false)
            ->assertSee('<meta name="description" content="'.e(config('home.meta.description')).'">', false);
    }

    public function test_hero_buttons_link_to_contact_and_program(): void
    {
        $this->get('/')
            ->assertSee('<a href="#kontak"', false)
            ->assertSee('<a href="#program"', false)
            ->assertSee('Contact Us')
            ->assertSee('See Our Programs')
            ->assertSee('fetchpriority="high"', false);
    }

    public function test_visi_and_all_misi_are_shown(): void
    {
        $response = $this->get('/');

        $response->assertSee(config('home.visi_misi.visi'));
        foreach (config('home.visi_misi.misi') as $misi) {
            $response->assertSee($misi);
        }
        $response->assertSeeInOrder(['01', '02', '03', '04', '05']);
    }

    public function test_all_programs_are_shown_with_accessible_tabs(): void
    {
        $response = $this->get('/');

        $programs = config('home.program.items');
        $this->assertCount(5, $programs);

        foreach ($programs as $i => $program) {
            $response->assertSee($program['name'])
                ->assertSee($program['description'])
                ->assertSee('aria-controls="program-panel-'.$i.'"', false);
        }

        // Praktikum aktif secara default.
        $response->assertSee('id="program-tab-0" x-ref="tab0"', false)
            ->assertSeeInOrder(['id="program-tab-0"', 'aria-selected="true"'], false);
    }

    public function test_program_active_style_is_only_bound_by_alpine(): void
    {
        $page = $this->get('/')->getContent();
        $start = strpos($page, 'id="program"');
        $html = substr($page, $start, strpos($page, 'id="mata-kuliah"') - $start);

        // Kelas aktif di atribut class statis tidak dicabut Alpine, sehingga Praktikum tetap
        // terlihat aktif setelah program lain dipilih. Gradasi hanya boleh ada di :class.
        preg_match_all('/\sclass="([^"]*)"/', $html, $matches);
        foreach ($matches[1] as $class) {
            $this->assertStringNotContainsString('to-[#1D5069]', $class);
        }
    }

    public function test_all_courses_are_shown_with_existing_icons(): void
    {
        $response = $this->get('/');

        $courses = config('home.mata_kuliah.items');
        $this->assertCount(8, $courses);

        foreach ($courses as $course) {
            $response->assertSee($course['name'])->assertSee($course['description']);
            $this->assertFileExists(public_path("images/home/courses/{$course['icon']}.svg"));
        }
    }

    public function test_all_tools_are_shown_with_logo_alt(): void
    {
        $response = $this->get('/');

        foreach (config('home.tools.items') as $tool) {
            $response->assertSee($tool['tags'])
                ->assertSee('alt="'.e($tool['name']).'"', false);
            $this->assertFileExists(public_path($tool['logo']));
        }
    }

    public function test_images_referenced_by_config_exist(): void
    {
        $this->assertFileExists(public_path(config('home.hero.image')));

        foreach (config('home.hero.partners') as $partner) {
            $this->assertFileExists(public_path($partner['image']));
        }
        foreach (config('home.program.items') as $program) {
            foreach ($program['photos'] as $photo) {
                $this->assertFileExists(public_path($photo));
            }
        }
    }

    public function test_each_program_has_its_own_photo(): void
    {
        $photos = collect(config('home.program.items'))->pluck('photos')->flatten();

        $this->assertCount(5, $photos->unique());

        $response = $this->get('/');
        foreach ($photos as $photo) {
            $response->assertSee(asset($photo), false);
        }
    }

    public function test_temporary_setup_page_is_gone(): void
    {
        $this->assertFileDoesNotExist(resource_path('views/setup.blade.php'));
        $this->get('/_setup')->assertNotFound();
        $this->get('/setup')->assertNotFound();
    }
}
