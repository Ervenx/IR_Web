<?php

namespace Tests\Feature;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_creates_user_that_can_log_in(): void
    {
        config(['lab.admin.email' => 'admin@lab.test', 'lab.admin.password' => 'rahasia-123']);

        $this->seed(AdminSeeder::class);

        $this->assertTrue(Auth::attempt(['email' => 'admin@lab.test', 'password' => 'rahasia-123']));
        $this->assertFalse(Auth::attempt(['email' => 'admin@lab.test', 'password' => 'salah']));
    }

    public function test_admin_seeder_updates_existing_user_instead_of_duplicating(): void
    {
        config(['lab.admin.email' => 'admin@lab.test', 'lab.admin.password' => 'lama']);
        $this->seed(AdminSeeder::class);

        config(['lab.admin.password' => 'baru']);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@lab.test')->count());
        $this->assertTrue(Auth::attempt(['email' => 'admin@lab.test', 'password' => 'baru']));
    }

    public function test_admin_seeder_fails_clearly_without_env(): void
    {
        config(['lab.admin.email' => null, 'lab.admin.password' => '']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi');

        $this->seed(AdminSeeder::class);
    }

    public function test_demo_seeder_is_idempotent_and_copies_photos(): void
    {
        Storage::fake('public');

        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(5, Creator::count());
        $this->assertSame(4, Work::count());
        $this->assertSame(1, Work::where('slug', 'modulisasi-data-warehouse')->count());

        $dw = Work::where('slug', 'modulisasi-data-warehouse')->first();
        $this->assertSame(['Muh Bintang Putra Erfin'], $dw->creators->pluck('name')->all());
        $this->assertStringContainsString("\n\nTentunya Modul ini", $dw->description);

        $this->assertEqualsCanonicalizing(
            ['Michael Christia Putra', 'Alfian Riswandi', 'Melysa Ramadiyanti'],
            Work::where('slug', 'lkti-plan-protection')->first()->creators->pluck('name')->all(),
        );

        Work::with('creators')->get()->each(fn (Work $work) => $this->assertNotEmpty($work->creators, "{$work->title} tanpa creator"));

        Creator::all()->each(fn (Creator $c) => Storage::disk('public')->assertExists($c->photo));
        Work::all()->each(fn (Work $w) => Storage::disk('public')->assertExists($w->photo));

        $this->assertSame(
            ['Modulisasi Data Warehouse', 'Modulisasi Blockchain', 'LKTI Plan Protection', 'Student Research Challenge'],
            Work::newestFirst()->pluck('title')->all(),
        );

        // Urutan kartu di frame Pencapaian Creator (202-60).
        $this->assertSame(
            ['Muh Bintang Putra Erfin', 'Michael Christia Putra', 'Alfian Riswandi', 'Melysa Ramadiyanti', 'Fitto Marcelindo'],
            Creator::newestFirst()->pluck('name')->all(),
        );
    }
}
