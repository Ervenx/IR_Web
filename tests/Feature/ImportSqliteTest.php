<?php

namespace Tests\Feature;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ImportSqliteTest extends TestCase
{
    use RefreshDatabase;

    private string $sourcePath;

    protected function setUp(): void
    {
        parent::setUp();

        // File SQLite sumber (seperti database/database.sqlite di laptop) dengan skema lengkap.
        $this->sourcePath = tempnam(sys_get_temp_dir(), 'labir').'.sqlite';
        touch($this->sourcePath);
        config(['database.connections.sumber' => [
            'driver' => 'sqlite', 'database' => $this->sourcePath, 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);
        Artisan::call('migrate', ['--database' => 'sumber', '--force' => true]);

        $source = DB::connection('sumber');
        $source->table('users')->insert(['name' => 'Admin lama', 'email' => 'admin@example.com', 'password' => 'x', 'created_at' => now(), 'updated_at' => now()]);
        $source->table('creators')->insert([
            ['id' => 3, 'name' => 'Michael Christia Putra', 'slug' => 'michael-christia-putra', 'batch_year' => 2023, 'is_active' => 1, 'photo' => 'creators/michael.webp', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'name' => 'Melysa Ramadiyanti', 'slug' => 'melysa-ramadiyanti', 'batch_year' => 2022, 'is_active' => 0, 'photo' => 'creators/melysa.webp', 'created_at' => now(), 'updated_at' => now()],
        ]);
        $source->table('works')->insert([
            'id' => 5, 'title' => 'LKTI Plan Protection', 'slug' => 'lkti-plan-protection', 'description' => "Paragraf satu.\n\nParagraf dua.",
            'category' => 'Perlombaan', 'year' => 2025, 'photo' => 'works/lkti.webp', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $source->table('creator_work')->insert([['creator_id' => 3, 'work_id' => 5], ['creator_id' => 7, 'work_id' => 5]]);
        DB::purge('sumber');
    }

    protected function tearDown(): void
    {
        DB::purge('sumber');
        @unlink($this->sourcePath);

        parent::tearDown();
    }

    public function test_copies_creators_works_and_relations_with_the_same_ids(): void
    {
        $this->artisan('lab:import-sqlite', ['path' => $this->sourcePath])
            ->expectsOutputToContain('foto belum ada')
            ->assertSuccessful();

        $this->assertSame([3, 7], Creator::orderBy('id')->pluck('id')->all());
        $this->assertFalse(Creator::find(7)->is_active);

        $work = Work::with('creators')->findOrFail(5);
        $this->assertSame('lkti-plan-protection', $work->slug);
        $this->assertSame("Paragraf satu.\n\nParagraf dua.", $work->description);
        $this->assertSame([3, 7], $work->creators->pluck('id')->sort()->values()->all());

        // Halaman publik langsung memakai data hasil impor.
        $this->get('/pencapaian/lkti-plan-protection')->assertOk()->assertSee('Melysa Ramadiyanti');

        // Akun admin tidak ikut disalin (dibuat dengan AdminSeeder).
        $this->assertSame(0, User::count());
    }

    public function test_refuses_to_overwrite_existing_data_without_force(): void
    {
        Creator::factory()->create();

        $this->artisan('lab:import-sqlite', ['path' => $this->sourcePath])
            ->expectsOutputToContain('--force')
            ->assertFailed();
        $this->assertSame(1, Creator::count());

        $this->artisan('lab:import-sqlite', ['path' => $this->sourcePath, '--force' => true])->assertSuccessful();
        $this->assertSame([3, 7], Creator::orderBy('id')->pluck('id')->all());
    }

    public function test_rejects_missing_or_non_sqlite_files(): void
    {
        $this->artisan('lab:import-sqlite', ['path' => 'tidak/ada.sqlite'])
            ->expectsOutputToContain('File tidak ditemukan')
            ->assertFailed();

        $text = tempnam(sys_get_temp_dir(), 'bukan');
        file_put_contents($text, 'ini bukan database');
        $this->artisan('lab:import-sqlite', ['path' => $text])
            ->expectsOutputToContain('Bukan file SQLite')
            ->assertFailed();
        unlink($text);
    }
}
