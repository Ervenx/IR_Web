<?php

namespace Tests\Feature\Admin;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCreatorTest extends TestCase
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
            'name' => 'Melysa Ramadiyanti',
            'batch_year' => 2022,
            'is_active' => '0',
            'photo' => UploadedFile::fake()->image('melysa.png', 600, 600),
        ], $overrides);
    }

    private function creatorWithPhoto(array $attributes = []): Creator
    {
        Storage::disk('public')->put('creators/lama.webp', 'x');

        return Creator::factory()->create(['photo' => 'creators/lama.webp', ...$attributes]);
    }

    public function test_index_lists_creators_with_short_status_and_total(): void
    {
        Creator::factory()->active()->create(['name' => 'Muh Bintang Putra Erfin', 'batch_year' => 2023]);
        Creator::factory()->inactive()->create(['name' => 'Fitto Marcelindo', 'batch_year' => 2021]);

        $this->get(route('admin.creators.index'))
            ->assertOk()
            ->assertSeeInOrder(['Tambah Creator', 'Muh Bintang Putra Erfin', 'Asisten Aktif IR 23', 'Fitto Marcelindo', 'Asisten IR 21'])
            ->assertSee('Total Creator: 2');
    }

    public function test_search_filters_by_name(): void
    {
        Creator::factory()->create(['name' => 'Alfian Riswandi']);
        Creator::factory()->create(['name' => 'Fitto Marcelindo']);

        $this->get(route('admin.creators.index', ['q' => 'alfian']))
            ->assertOk()
            ->assertSee('Alfian Riswandi')
            ->assertDontSee('Fitto Marcelindo');
    }

    public function test_create_form_shows_template_download(): void
    {
        $this->get(route('admin.creators.create'))
            ->assertOk()
            ->assertSee('Add New Creator')
            ->assertSee('templates/template-creator.jpg', false)
            ->assertSee('download', false);

        $this->assertFileExists(public_path('templates/template-creator.jpg'));
    }

    public function test_store_creates_creator_and_uploads_photo(): void
    {
        $response = $this->post(route('admin.creators.store'), $this->payload());

        $creator = Creator::sole();
        $response->assertRedirect(route('admin.creators.index'))
            ->assertSessionHas('status')
            ->assertSessionHas('highlight', $creator->id);

        $this->assertSame('Melysa Ramadiyanti', $creator->name);
        $this->assertSame(2022, $creator->batch_year);
        $this->assertFalse($creator->is_active);
        $this->assertStringStartsWith('creators/', $creator->photo);
        $this->assertNotSame('creators/melysa.png', $creator->photo, 'Nama file harus unik, bukan nama asli.');
        Storage::disk('public')->assertExists($creator->photo);
    }

    public function test_photo_is_required_on_create(): void
    {
        $this->post(route('admin.creators.store'), $this->payload(['photo' => null]))
            ->assertSessionHasErrors('photo');

        $this->assertSame(0, Creator::count());
    }

    public function test_validation_rules_and_old_input(): void
    {
        $this->from(route('admin.creators.create'))
            ->post(route('admin.creators.store'), $this->payload([
                'name' => str_repeat('a', 101),
                'batch_year' => now()->year + 1,
                'is_active' => 'mungkin',
            ]))
            ->assertRedirect(route('admin.creators.create'))
            ->assertSessionHasErrors(['name', 'batch_year', 'is_active'])
            ->assertSessionHasInput('batch_year', now()->year + 1);

        $this->post(route('admin.creators.store'), $this->payload(['batch_year' => 1999]))
            ->assertSessionHasErrors('batch_year');
    }

    public function test_photo_must_be_an_image_up_to_2mb(): void
    {
        $this->post(route('admin.creators.store'), $this->payload([
            'photo' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('photo');

        $this->post(route('admin.creators.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('besar.jpg')->size(2049),
        ]))->assertSessionHasErrors('photo');

        $this->post(route('admin.creators.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('foto.webp'),
        ]))->assertSessionHasNoErrors();
    }

    public function test_edit_form_is_prefilled(): void
    {
        $creator = $this->creatorWithPhoto(['name' => 'Michael Christia Putra', 'batch_year' => 2023]);

        $this->get(route('admin.creators.edit', $creator))
            ->assertOk()
            ->assertSee('value="Michael Christia Putra"', false)
            ->assertSee('Update Creator');
    }

    public function test_update_without_photo_keeps_old_photo(): void
    {
        $creator = $this->creatorWithPhoto(['name' => 'Nama Lama']);

        $this->put(route('admin.creators.update', $creator), $this->payload(['name' => 'Nama Baru', 'photo' => null]))
            ->assertRedirect(route('admin.creators.index'))
            ->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertSame('Nama Baru', $creator->name);
        $this->assertSame('creators/lama.webp', $creator->photo);
        Storage::disk('public')->assertExists('creators/lama.webp');
    }

    public function test_update_with_new_photo_deletes_old_file(): void
    {
        $creator = $this->creatorWithPhoto();

        $this->put(route('admin.creators.update', $creator), $this->payload())->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertNotSame('creators/lama.webp', $creator->photo);
        Storage::disk('public')->assertExists($creator->photo);
        Storage::disk('public')->assertMissing('creators/lama.webp');
    }

    public function test_destroy_deletes_creator_and_photo_but_keeps_works(): void
    {
        $creator = $this->creatorWithPhoto();
        $work = Work::factory()->create();
        $work->creators()->attach($creator);

        $this->delete(route('admin.creators.destroy', $creator))
            ->assertRedirect(route('admin.creators.index'))
            ->assertSessionHas('status');

        $this->assertModelMissing($creator);
        $this->assertModelExists($work);
        $this->assertDatabaseMissing('creator_work', ['creator_id' => $creator->id]);
        Storage::disk('public')->assertMissing('creators/lama.webp');
    }
}
