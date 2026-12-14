<?php

namespace Tests\Feature\Admin;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Js;
use Tests\TestCase;

class AdminWorkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'LKTI Plan Protection',
            'description' => "Paragraf pertama.\n\nParagraf kedua.",
            'category' => 'Perlombaan',
            'year' => 2025,
            'creators' => [],
            'photo' => UploadedFile::fake()->image('lomba.jpg', 800, 720),
        ], $overrides);
    }

    private function workWithPhoto(array $attributes = []): Work
    {
        Storage::disk('public')->put('works/lama.webp', 'x');

        return Work::factory()->create(['photo' => 'works/lama.webp', ...$attributes]);
    }

    public function test_index_lists_works_with_year_title_description_and_total(): void
    {
        Work::factory()->create(['title' => 'Modulisasi Data Warehouse', 'year' => 2026, 'description' => 'Tim Asisten Lab IR, Membuat Modul']);

        $this->get(route('admin.works.index'))
            ->assertOk()
            ->assertSeeInOrder(['Tambah Product', '20', '26', 'Modulisasi Data Warehouse', 'Tim Asisten Lab IR, Membuat Modul'])
            ->assertSee('Total Product: 1');
    }

    public function test_search_matches_title_or_category(): void
    {
        Work::factory()->create(['title' => 'Modulisasi Blockchain', 'category' => 'Publikasi']);
        Work::factory()->create(['title' => 'Student Research Challenge', 'category' => 'Perlombaan']);

        $this->get(route('admin.works.index', ['q' => 'blockchain']))
            ->assertSee('Modulisasi Blockchain')->assertDontSee('Student Research Challenge');

        $this->get(route('admin.works.index', ['q' => 'perlombaan']))
            ->assertSee('Student Research Challenge')->assertDontSee('Modulisasi Blockchain');
    }

    public function test_admin_routes_bind_work_by_id(): void
    {
        $work = $this->workWithPhoto(['title' => 'Judul Dengan Slug']);

        $this->assertSame(url("/admin/works/{$work->id}/edit"), route('admin.works.edit', $work));
        $this->get("/admin/works/{$work->id}/edit")->assertOk()->assertSee('Update Product');
        $this->get('/admin/works/judul-dengan-slug/edit')->assertNotFound();
    }

    public function test_create_form_lists_creators_categories_and_template(): void
    {
        Creator::factory()->create(['name' => 'Fitto Marcelindo']);
        Work::factory()->create(['category' => 'Publikasi']);

        $this->get(route('admin.works.create'))
            ->assertOk()
            ->assertSee('Fitto Marcelindo')
            ->assertSee('<option value="Publikasi">', false)
            ->assertSee('templates/template-work.jpg', false)
            ->assertSee('Add New Product')
            ->assertDontSee('Add New Creator');

        $this->assertFileExists(public_path('templates/template-work.jpg'));
    }

    public function test_store_creates_work_with_multiple_creators(): void
    {
        [$a, $b, $c] = Creator::factory()->count(3)->create();

        $this->post(route('admin.works.store'), $this->payload(['creators' => [$a->id, $b->id, $c->id], 'multiple' => '1']))
            ->assertRedirect(route('admin.works.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $work = Work::sole();
        $this->assertSame('lkti-plan-protection', $work->slug);
        $this->assertSame("Paragraf pertama.\n\nParagraf kedua.", $work->description);
        $this->assertEqualsCanonicalizing([$a->id, $b->id, $c->id], $work->creators->pluck('id')->all());
        Storage::disk('public')->assertExists($work->photo);
        $this->assertStringStartsWith('works/', $work->photo);
    }

    public function test_empty_creator_dropdowns_are_ignored(): void
    {
        $creator = Creator::factory()->create();

        $this->post(route('admin.works.store'), $this->payload(['creators' => [$creator->id, '', null]]))
            ->assertSessionHasNoErrors();

        $this->assertSame([$creator->id], Work::sole()->creators->pluck('id')->all());
    }

    public function test_at_least_one_creator_is_required(): void
    {
        $this->post(route('admin.works.store'), $this->payload(['creators' => ['', '']]))
            ->assertSessionHasErrors('creators');

        $this->assertSame(0, Work::count());
    }

    public function test_duplicate_or_unknown_creators_are_rejected(): void
    {
        $creator = Creator::factory()->create();

        $this->post(route('admin.works.store'), $this->payload(['creators' => [$creator->id, $creator->id]]))
            ->assertSessionHasErrors(['creators.0', 'creators.1']);

        $this->post(route('admin.works.store'), $this->payload(['creators' => [$creator->id, 999]]))
            ->assertSessionHasErrors('creators.1');

        $this->assertSame(0, Work::count());
    }

    public function test_old_input_keeps_dynamic_creator_dropdowns(): void
    {
        [$a, $b] = Creator::factory()->count(2)->create();

        // Tanpa assertSessionHasErrors di sini: dengan sesi JSON (Laravel 13), assertion itu mengubah error bag
        // di memori sehingga request berikutnya dalam tes yang sama kehilangan pesan error. Pesan error
        // diperiksa langsung di halaman yang dirender ulang.
        $this->from(route('admin.works.create'))
            ->post(route('admin.works.store'), $this->payload(['title' => '', 'creators' => [$a->id, '', $b->id], 'multiple' => '1']))
            ->assertRedirect(route('admin.works.create'));

        // Form yang dirender ulang mengisi creatorPicker dengan pilihan sebelumnya (dropdown kosong dibuang).
        $this->get(route('admin.works.create'))
            ->assertSee('creatorPicker('.Js::from([$a->id, $b->id]), false)
            ->assertSee('Judul Product wajib diisi.');
    }

    public function test_validation_rules(): void
    {
        $creator = Creator::factory()->create();

        $this->post(route('admin.works.store'), $this->payload([
            'title' => str_repeat('a', 151),
            'description' => '',
            'category' => str_repeat('k', 51),
            'year' => now()->year + 2,
            'creators' => [$creator->id],
            'photo' => UploadedFile::fake()->create('bukan-gambar.txt', 10, 'text/plain'),
        ]))->assertSessionHasErrors(['title', 'description', 'category', 'year', 'photo']);

        $this->post(route('admin.works.store'), $this->payload(['year' => now()->year + 1, 'creators' => [$creator->id]]))
            ->assertSessionHasNoErrors();
    }

    public function test_edit_prefills_linked_creators(): void
    {
        [$a, $b] = Creator::factory()->count(2)->create();
        $work = $this->workWithPhoto();
        $work->creators()->attach([$a->id, $b->id]);

        $html = $this->get(route('admin.works.edit', $work))->assertOk()->getContent();

        $this->assertTrue(
            str_contains($html, 'creatorPicker('.Js::from([$a->id, $b->id]))
            || str_contains($html, 'creatorPicker('.Js::from([$b->id, $a->id])),
            'Dropdown creator harus terisi creator yang terhubung.',
        );
    }

    public function test_update_syncs_creators_and_keeps_photo_when_empty(): void
    {
        [$a, $b, $c] = Creator::factory()->count(3)->create();
        $work = $this->workWithPhoto(['title' => 'Judul Lama']);
        $work->creators()->attach([$a->id, $b->id]);

        $this->put(route('admin.works.update', $work), $this->payload(['title' => 'Judul Baru', 'creators' => [$c->id], 'photo' => null]))
            ->assertRedirect(route('admin.works.index'))
            ->assertSessionHasNoErrors();

        $work->refresh();
        $this->assertSame('Judul Baru', $work->title);
        $this->assertSame('judul-baru', $work->slug);
        $this->assertSame([$c->id], $work->creators->pluck('id')->all());
        $this->assertSame('works/lama.webp', $work->photo);
        Storage::disk('public')->assertExists('works/lama.webp');
    }

    public function test_update_with_new_photo_deletes_old_file(): void
    {
        $creator = Creator::factory()->create();
        $work = $this->workWithPhoto();

        $this->put(route('admin.works.update', $work), $this->payload(['creators' => [$creator->id]]))->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('works/lama.webp');
        Storage::disk('public')->assertExists($work->refresh()->photo);
    }

    public function test_destroy_deletes_work_photo_and_pivot_but_keeps_creators(): void
    {
        $creator = Creator::factory()->create();
        $work = $this->workWithPhoto();
        $work->creators()->attach($creator);

        $this->delete(route('admin.works.destroy', $work))
            ->assertRedirect(route('admin.works.index'));

        $this->assertModelMissing($work);
        $this->assertModelExists($creator);
        $this->assertDatabaseMissing('creator_work', ['work_id' => $work->id]);
        Storage::disk('public')->assertMissing('works/lama.webp');
    }
}
