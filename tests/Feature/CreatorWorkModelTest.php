<?php

namespace Tests\Feature;

use App\Models\Creator;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CreatorWorkModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_creators_and_works_are_many_to_many(): void
    {
        [$a, $b] = Creator::factory()->count(2)->create();
        [$w1, $w2] = Work::factory()->count(2)->create();

        $w1->creators()->attach([$a->id, $b->id]);
        $w2->creators()->attach($a->id);

        $this->assertEqualsCanonicalizing([$a->id, $b->id], $w1->creators->pluck('id')->all());
        $this->assertEqualsCanonicalizing([$w1->id, $w2->id], $a->works->pluck('id')->all());
        $this->assertSame([$w1->id], $b->works->pluck('id')->all());
    }

    public function test_slug_is_generated_from_title_and_kept_unique(): void
    {
        $first = Work::factory()->create(['title' => 'Modulisasi Data Warehouse']);
        $second = Work::factory()->create(['title' => 'Modulisasi Data Warehouse']);
        $third = Work::factory()->create(['title' => 'Modulisasi  Data  Warehouse!']);

        $this->assertSame('modulisasi-data-warehouse', $first->slug);
        $this->assertSame('modulisasi-data-warehouse-2', $second->slug);
        $this->assertSame('modulisasi-data-warehouse-3', $third->slug);
    }

    public function test_slug_follows_title_on_update_but_not_on_other_changes(): void
    {
        $taken = Work::factory()->create(['title' => 'LKTI Plan Protection']);
        $work = Work::factory()->create(['title' => 'Judul Lama']);

        $work->update(['description' => 'Deskripsi baru']);
        $this->assertSame('judul-lama', $work->fresh()->slug);

        $work->update(['title' => 'Judul Lama']);
        $this->assertSame('judul-lama', $work->fresh()->slug, 'Menyimpan ulang judul yang sama tidak menambah akhiran.');

        $work->update(['title' => 'LKTI Plan Protection']);
        $this->assertSame('lkti-plan-protection-2', $work->fresh()->slug);
        $this->assertSame('lkti-plan-protection', $taken->fresh()->slug);
    }

    public function test_creator_slug_is_generated_from_name_and_kept_unique(): void
    {
        $first = Creator::factory()->create(['name' => 'Melysa Ramadiyanti']);
        $second = Creator::factory()->create(['name' => 'Melysa Ramadiyanti']);

        $this->assertSame('melysa-ramadiyanti', $first->slug);
        $this->assertSame('melysa-ramadiyanti-2', $second->slug);

        $second->update(['name' => 'Melysa Baru']);
        $this->assertSame('melysa-baru', $second->fresh()->slug);

        // Route key creator tetap id (rute admin memakai id).
        $this->assertSame($first->id, $first->getRouteKey());
    }

    public function test_slug_is_the_route_key(): void
    {
        $work = Work::factory()->create(['title' => 'Student Research Challenge']);

        $this->assertSame('student-research-challenge', $work->getRouteKey());
    }

    public function test_deleting_creator_keeps_work_and_removes_pivot_rows(): void
    {
        $creator = Creator::factory()->create();
        $other = Creator::factory()->create();
        $work = Work::factory()->create();
        $work->creators()->attach([$creator->id, $other->id]);

        $creator->delete();

        $this->assertModelExists($work);
        $this->assertDatabaseMissing('creator_work', ['creator_id' => $creator->id]);
        $this->assertSame([$other->id], $work->fresh()->creators->pluck('id')->all());
    }

    public function test_deleting_work_keeps_creators_and_removes_pivot_rows(): void
    {
        $creator = Creator::factory()->create();
        $work = Work::factory()->create();
        $work->creators()->attach($creator->id);

        $work->delete();

        $this->assertModelExists($creator);
        $this->assertSame(0, DB::table('creator_work')->where('work_id', $work->id)->count());
    }

    public function test_status_labels_in_long_and_short_format(): void
    {
        $active = Creator::factory()->active()->make(['batch_year' => 2023]);
        $inactive = Creator::factory()->inactive()->make(['batch_year' => 2022]);

        $this->assertSame('Asisten Aktif IR 2023', $active->status_label);
        $this->assertSame('Asisten Aktif IR 23', $active->short_status_label);
        $this->assertSame('Asisten IR 2022', $inactive->status_label);
        $this->assertSame('Asisten IR 22', $inactive->short_status_label);
    }

    public function test_year_is_split_into_two_lines(): void
    {
        $this->assertSame(['20', '26'], Work::factory()->make(['year' => 2026])->year_lines);
    }

    public function test_photo_url_uses_storage_or_falls_back_to_placeholder(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('creators/ada.webp', 'x');

        $withFile = Creator::factory()->make(['photo' => 'creators/ada.webp']);
        $missing = Creator::factory()->make(['photo' => 'creators/tidak-ada.webp']);

        $this->assertSame(Storage::disk('public')->url('creators/ada.webp'), $withFile->photo_url);
        $this->assertSame(asset(Creator::PHOTO_PLACEHOLDER), $missing->photo_url);
        $this->assertFileExists(public_path(Creator::PHOTO_PLACEHOLDER));
    }

    public function test_newest_first_scopes(): void
    {
        $old = Work::factory()->create(['year' => 2024]);
        $newYearOlderRow = Work::factory()->create(['year' => 2026, 'created_at' => now()->subDay()]);
        $newYearNewerRow = Work::factory()->create(['year' => 2026, 'created_at' => now()]);

        $this->assertSame(
            [$newYearNewerRow->id, $newYearOlderRow->id, $old->id],
            Work::newestFirst()->pluck('id')->all(),
        );

        $c2021 = Creator::factory()->create(['batch_year' => 2021]);
        $c2023 = Creator::factory()->create(['batch_year' => 2023]);
        $c2022 = Creator::factory()->create(['batch_year' => 2022]);

        $this->assertSame([$c2023->id, $c2022->id, $c2021->id], Creator::newestFirst()->pluck('id')->all());
    }
}
