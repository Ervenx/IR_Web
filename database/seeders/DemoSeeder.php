<?php

namespace Database\Seeders;

use App\Models\Creator;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data contoh dari desain Figma. Aman dijalankan ulang: dicocokkan lewat nama/judul
 * (updateOrCreate) dan relasi di-sync, jadi tidak ada duplikasi.
 *
 * Foto diambil dari database/seeders/images/{creators,works}/<slug>.webp
 * lalu disalin ke disk public dengan path yang sama.
 */
class DemoSeeder extends Seeder
{
    private const CREATORS = [
        ['name' => 'Muh Bintang Putra Erfin', 'batch_year' => 2023, 'is_active' => true],
        ['name' => 'Michael Christia Putra', 'batch_year' => 2023, 'is_active' => true],
        ['name' => 'Alfian Riswandi', 'batch_year' => 2022, 'is_active' => false],
        ['name' => 'Fitto Marcelindo', 'batch_year' => 2021, 'is_active' => false],
        ['name' => 'Melysa Ramayana', 'batch_year' => 2022, 'is_active' => false],
    ];

    /**
     * Urutan sesuai tampilan di desain (kiri ke kanan). Disimpan terbalik supaya
     * yang pertama punya created_at/id terbaru dan tampil paling depan saat tahunnya sama.
     */
    private const WORKS = [
        [
            'title' => 'Modulisasi Data Warehouse',
            'year' => 2026,
            'category' => 'Publikasi',
            // TODO: ganti dengan deskripsi lengkap dari frame "Isi Pencapaian Page" (node 129-162).
            'description' => 'Tim Asisten Lab IR, Membuat Modul Data Warehouse',
            'creators' => ['Muh Bintang Putra Erfin'],
        ],
        [
            'title' => 'Modulisasi Blockchain',
            'year' => 2026,
            'category' => 'Publikasi',
            // TODO: ganti dengan deskripsi lengkap dari frame "Isi Pencapaian Page" (node 129-315).
            'description' => 'Tim Asisten Lab IR, Membuat Modul Blockchain',
            'creators' => ['Michael Christia Putra'],
        ],
        [
            'title' => 'LKTI Plan Protection',
            'year' => 2025,
            'category' => 'Perlombaan',
            'description' => 'Tim Asisten Lab IR, Mengikuti Lomba di Universitas Brawijaya',
            'creators' => ['Alfian Riswandi'],
        ],
        [
            'title' => 'Student Research Challenge',
            'year' => 2025,
            'category' => 'Perlombaan',
            'description' => 'Tim Asisten Lab IR, Mengikuti SRC yang diadakan oleh ITPLN',
            'creators' => ['Melysa Ramayana', 'Fitto Marcelindo'],
        ],
    ];

    public function run(): void
    {
        $creators = collect(self::CREATORS)->mapWithKeys(function (array $data) {
            $creator = Creator::updateOrCreate(
                ['name' => $data['name']],
                [...$data, 'photo' => $this->copyPhoto('creators', $data['name'])],
            );

            return [$creator->name => $creator];
        });

        foreach (array_reverse(self::WORKS) as $data) {
            $work = Work::updateOrCreate(
                ['title' => $data['title']],
                [
                    ...collect($data)->except('creators')->all(),
                    'photo' => $this->copyPhoto('works', $data['title']),
                ],
            );

            $work->creators()->sync($creators->only($data['creators'])->pluck('id'));
        }

        $this->command?->info('Demo: '.count(self::CREATORS).' creator, '.count(self::WORKS).' work.');
    }

    /**
     * Salin foto contoh ke disk public dan kembalikan path-nya (mis. "creators/alfian-riswandi.webp").
     */
    private function copyPhoto(string $folder, string $name): string
    {
        $file = Str::slug($name).'.webp';
        $source = database_path("seeders/images/{$folder}/{$file}");
        $path = "{$folder}/{$file}";

        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }
}
