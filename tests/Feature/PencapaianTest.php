<?php

namespace Tests\Feature;

use App\Http\Controllers\PencapaianController;
use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PencapaianTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_sort_is_work(): void
    {
        Work::factory()->create(['title' => 'Modulisasi Data Warehouse']);
        Creator::factory()->create(['name' => 'Fitto Marcelindo']);

        $this->get('/pencapaian')
            ->assertOk()
            ->assertSee('Achievement Section')
            ->assertSee('Modulisasi Data Warehouse')
            ->assertDontSee('Fitto Marcelindo')
            ->assertSee('href="'.route('pencapaian.index', ['sort' => 'work']).'" aria-current="page"', false);
    }

    public function test_sort_creator_lists_creators(): void
    {
        Work::factory()->create(['title' => 'Modulisasi Data Warehouse']);
        Creator::factory()->active()->create(['name' => 'Muh Bintang Putra Erfin', 'batch_year' => 2023]);

        $this->get('/pencapaian?sort=creator')
            ->assertOk()
            ->assertSee('Muh Bintang Putra Erfin')
            ->assertSee('Asisten Aktif IR 2023')
            ->assertDontSee('Modulisasi Data Warehouse')
            ->assertSee('href="'.route('pencapaian.index', ['sort' => 'creator']).'" aria-current="page"', false);
    }

    public function test_unknown_sort_falls_back_to_work(): void
    {
        Work::factory()->create(['title' => 'Modulisasi Blockchain']);

        $this->get('/pencapaian?sort=acak')->assertOk()->assertSee('Modulisasi Blockchain');
    }

    public function test_works_are_ordered_newest_first(): void
    {
        Work::factory()->create(['title' => 'Karya 2024', 'year' => 2024]);
        Work::factory()->create(['title' => 'Karya 2026', 'year' => 2026]);
        Work::factory()->create(['title' => 'Karya 2025', 'year' => 2025]);

        $this->get('/pencapaian')->assertSeeInOrder(['Karya 2026', 'Karya 2025', 'Karya 2024']);
    }

    public function test_creators_are_ordered_by_newest_batch_with_work_count(): void
    {
        $old = Creator::factory()->create(['name' => 'Angkatan Lama', 'batch_year' => 2021]);
        $new = Creator::factory()->create(['name' => 'Angkatan Baru', 'batch_year' => 2023]);
        Work::factory()->count(3)->create()->each(fn (Work $work) => $work->creators()->attach($new));
        Work::factory()->create()->creators()->attach($old);

        $this->get('/pencapaian?sort=creator')
            ->assertSeeInOrder(['Angkatan Baru', 'Asisten', 'Angkatan Lama'])
            ->assertSeeInOrder(['3 Karya', 'Angkatan Baru'])
            ->assertSeeInOrder(['1 Karya', 'Angkatan Lama']);
    }

    public function test_work_pagination_keeps_sort_and_shows_nav_only_when_needed(): void
    {
        Work::factory()->count(PencapaianController::WORKS_PER_PAGE)->create();
        $this->get('/pencapaian?sort=work')->assertDontSee('Navigasi halaman');

        Work::factory()->create();
        $this->get('/pencapaian?sort=work')
            ->assertSee('Navigasi halaman')
            ->assertSee('sort=work&amp;page=2', false);

        $this->get('/pencapaian?sort=work&page=2')->assertOk()->assertSeeInOrder(['aria-current="page"', '>2</span>'], false);
    }

    public function test_creator_pagination_keeps_sort(): void
    {
        Creator::factory()->count(PencapaianController::CREATORS_PER_PAGE + 1)->create();

        $this->get('/pencapaian?sort=creator')->assertSee('sort=creator&amp;page=2', false);
    }

    public function test_detail_page_shows_work_with_all_creators(): void
    {
        $work = Work::factory()->create([
            'title' => 'LKTI Plan Protection',
            'category' => 'Perlombaan',
            'year' => 2025,
            'description' => "Paragraf pertama.\n\nParagraf kedua.",
        ]);
        $a = Creator::factory()->create(['name' => 'Michael Christia Putra']);
        $b = Creator::factory()->create(['name' => 'Alfian Riswandi']);
        $work->creators()->attach([$a->id, $b->id]);

        $this->get('/pencapaian/lkti-plan-protection')
            ->assertOk()
            ->assertSee('<title>LKTI Plan Protection · Laboratorium Information Retrieval</title>', false)
            ->assertSee('<meta name="description" content="Paragraf pertama. Paragraf kedua.">', false)
            ->assertSee('Perlombaan')
            ->assertSee('<p>Paragraf pertama.</p>', false)
            ->assertSee('<p>Paragraf kedua.</p>', false)
            ->assertSee('title="Michael Christia Putra"', false)
            ->assertSee('alt="Alfian Riswandi"', false)
            ->assertSee(e(route('pencapaian.index', ['sort' => 'work', 'creator' => $b->slug])), false);
    }

    public function test_detail_back_link_returns_to_previous_list_when_possible(): void
    {
        Work::factory()->create(['title' => 'Karya']);

        $this->get('/pencapaian/karya')->assertSee('href="'.route('pencapaian.index', ['sort' => 'work']).'"', false);

        $previous = route('pencapaian.index', ['sort' => 'work', 'page' => 2]);
        $this->from($previous)->get('/pencapaian/karya')->assertSee('href="'.e($previous).'"', false);
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/pencapaian/tidak-ada')->assertNotFound();
    }

    public function test_description_html_is_escaped(): void
    {
        Work::factory()->create(['title' => 'Aman', 'description' => "<script>alert(1)</script>\nBaris <b>dua</b>"]);

        $this->get('/pencapaian/aman')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;<br />', false)
            ->assertSee('Baris &lt;b&gt;dua&lt;/b&gt;', false);
    }

    public function test_items_created_through_admin_appear_immediately(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.creators.store'), [
            'name' => 'Creator Baru', 'batch_year' => 2024, 'is_active' => '1',
            'photo' => UploadedFile::fake()->image('c.jpg'),
        ])->assertSessionHasNoErrors();

        $this->post(route('admin.works.store'), [
            'title' => 'Karya Baru Admin', 'description' => 'Deskripsi', 'category' => 'Publikasi', 'year' => 2026,
            'creators' => [Creator::where('name', 'Creator Baru')->value('id')],
            'photo' => UploadedFile::fake()->image('w.jpg'),
        ])->assertSessionHasNoErrors();

        $this->get('/pencapaian')->assertSee('Karya Baru Admin');
        $this->get('/pencapaian?sort=creator')->assertSee('Creator Baru')->assertSee('1 Karya');
        $this->get('/pencapaian/karya-baru-admin')->assertOk()->assertSee('alt="Creator Baru"', false);
    }

    public function test_creator_filter_shows_only_their_works_and_profile(): void
    {
        $creator = Creator::factory()->inactive()->create(['name' => 'Alfian Riswandi', 'batch_year' => 2022]);
        $other = Creator::factory()->create(['name' => 'Orang Lain']);
        Work::factory()->create(['title' => 'Karya Alfian'])->creators()->attach($creator);
        Work::factory()->create(['title' => 'Karya Bersama'])->creators()->attach([$creator->id, $other->id]);
        Work::factory()->create(['title' => 'Karya Orang Lain'])->creators()->attach($other);

        $this->get('/pencapaian?sort=work&creator=alfian-riswandi')
            ->assertOk()
            ->assertSee('<title>Karya Alfian Riswandi — Lab IR</title>', false)
            ->assertSee('Asisten IR 2022')
            ->assertSee('2 Karya')
            ->assertSee('Lihat Semua Karya')
            ->assertSee('Karya Alfian')
            ->assertSee('Karya Bersama')
            ->assertDontSee('Karya Orang Lain')
            // Tab Work tetap aktif walau ?sort=creator ikut dikirim.
            ->assertSee('href="'.route('pencapaian.index', ['sort' => 'work']).'" aria-current="page"', false);

        $this->get('/pencapaian?sort=creator&creator=alfian-riswandi')->assertSee('Karya Alfian')->assertDontSee('Karya Orang Lain');
    }

    public function test_creator_filter_pagination_keeps_creator(): void
    {
        $creator = Creator::factory()->create(['name' => 'Produktif']);
        Work::factory()->count(PencapaianController::WORKS_PER_PAGE + 1)->create()
            ->each(fn (Work $work) => $work->creators()->attach($creator));

        $this->get('/pencapaian?sort=work&creator=produktif')
            ->assertSee('sort=work&amp;creator=produktif&amp;page=2', false);
    }

    public function test_creator_without_works_shows_empty_message(): void
    {
        Creator::factory()->create(['name' => 'Belum Berkarya']);

        $this->get('/pencapaian?creator=belum-berkarya')
            ->assertOk()
            ->assertSee('Belum Berkarya')
            ->assertSee('0 Karya')
            ->assertSee('Belum ada karya dari creator ini.');
    }

    public function test_unknown_creator_slug_returns_404(): void
    {
        $this->get('/pencapaian?creator=tidak-ada')->assertNotFound();
    }

    public function test_empty_states(): void
    {
        $this->get('/pencapaian')->assertOk()->assertSee('Belum ada karya yang ditampilkan.');
        $this->get('/pencapaian?sort=creator')->assertOk()->assertSee('Belum ada creator yang ditampilkan.');
    }

    public function test_work_list_has_no_n_plus_one_queries(): void
    {
        Work::factory()->count(9)->create()->each(fn (Work $work) => $work->creators()->attach(Creator::factory()->create()));

        \DB::enableQueryLog();
        $this->get('/pencapaian')->assertOk();
        $queries = count(\DB::getQueryLog());

        $this->assertLessThanOrEqual(5, $queries, "Terlalu banyak query: {$queries}");
    }
}
