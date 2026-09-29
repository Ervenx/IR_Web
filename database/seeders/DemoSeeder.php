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
        ['name' => 'Melysa Ramadiyanti', 'batch_year' => 2022, 'is_active' => false],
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
            // Frame "Isi Pencapaian Page" (node 129-162).
            'description' => "Tim Asisten Lab IR, Yakni Muh Bintang Putra Erfin pada masa semester genap tahun ajaran 2025/2026 membuat sebuah modul untuk mata kuliah data warehouse guna mengarsipkan dan memberlakukan panduan utama baik itu praktikum maupun teori dalam mata kuliah data warehouse.\n\nTentunya Modul ini dibimbing dan diarahkan langsung oleh Ibu Dine selaku Kepala Laboratorium IR dan Pengampu Mata Kuliah Data Warehouse agar menghasilkan output yang sesuai dengan Panduan Mata kuliah Tersebut",
            'creators' => ['Muh Bintang Putra Erfin'],
        ],
        [
            'title' => 'Modulisasi Blockchain',
            'year' => 2026,
            'category' => 'Publikasi',
            // Tidak ada frame detail di desain; memakai teks kartu Pencapaian.
            'description' => 'Tim Asisten Lab IR, Membuat Modul Blockchain',
            'creators' => ['Michael Christia Putra'],
        ],
        [
            'title' => 'LKTI Plan Protection',
            'year' => 2025,
            'category' => 'Perlombaan',
            // Frame "Isi Pencapaian Page" (node 129-315).
            'description' => "Tim Asisten Lab IR, Yakni Michael Christia Putra pada masa semester ganjil tahun ajaran 2025/2026 mengikuti Lomba LKTI Plan Protection Di Universitas Brawijaya pada Bulan Oktober 2025\n\nTentunya Michael tidak sendirian, bersama dengan 2 angkatan 22 dari Lab Information Retrieval yakni Alfian Riswandi dan Melysa Ramadiyanti, Mereka ber 3 melaksanakan Lomba Plan Protection Di Ub.",
            'creators' => ['Michael Christia Putra', 'Alfian Riswandi', 'Melysa Ramadiyanti'],
        ],
        [
            'title' => 'Student Research Challenge',
            'year' => 2025,
            'category' => 'Perlombaan',
            // Tidak ada frame detail di desain; memakai teks kartu Pencapaian.
            'description' => 'Tim Asisten Lab IR, Mengikuti SRC yang diadakan oleh ITPLN',
            'creators' => ['Fitto Marcelindo'],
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
