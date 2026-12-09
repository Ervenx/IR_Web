<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Pindahkan data Pencapaian (Creator, Work, relasinya) dari file SQLite ke database aktif (mis. MySQL di
 * server). ID dipertahankan, jadi URL detail dan foto tetap cocok. Akun admin tidak ikut: buat dengan
 * AdminSeeder. Jalankan setelah "php artisan migrate --force".
 */
class ImportSqlite extends Command
{
    protected $signature = 'lab:import-sqlite
        {path : Path file SQLite sumber, mis. storage/import/database.sqlite}
        {--force : Kosongkan dulu data Creator/Work di database tujuan}';

    protected $description = 'Salin data Creator, Work, dan relasinya dari file SQLite ke database aktif';

    /** Urutan penting: tabel induk dulu, baru tabel pivot. */
    public const TABLES = ['creators', 'works', 'creator_work'];

    private const SOURCE = 'lab_import_source';

    public function handle(): int
    {
        $path = $this->resolvePath($this->argument('path'));
        if ($path === null) {
            return self::FAILURE;
        }

        config(['database.connections.'.self::SOURCE => [
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);
        $source = DB::connection(self::SOURCE);
        $target = DB::connection();

        if ($target->getDriverName() === 'sqlite' && realpath((string) $target->getDatabaseName()) === $path) {
            $this->error('File sumber sama dengan database tujuan. Arahkan DB_CONNECTION ke database baru (mis. MySQL).');

            return self::FAILURE;
        }

        foreach (self::TABLES as $table) {
            if (! $source->getSchemaBuilder()->hasTable($table)) {
                $this->error("Tabel \"{$table}\" tidak ada di file SQLite sumber.");

                return self::FAILURE;
            }
            if (! Schema::hasTable($table)) {
                $this->error("Tabel \"{$table}\" belum ada di database tujuan. Jalankan dulu: php artisan migrate --force");

                return self::FAILURE;
            }
        }

        $filled = collect(self::TABLES)->filter(fn ($table) => $target->table($table)->exists());
        if ($filled->isNotEmpty() && ! $this->option('force')) {
            $this->error('Database tujuan sudah berisi data ('.$filled->implode(', ').'). Ulangi dengan --force untuk menggantinya.');

            return self::FAILURE;
        }

        $this->info("Sumber : {$path}");
        $this->info('Tujuan : '.$target->getDriverName().' / '.$target->getDatabaseName());

        try {
            $counts = $target->transaction(function () use ($source, $target) {
                foreach (array_reverse(self::TABLES) as $table) {
                    $target->table($table)->delete();
                }

                $counts = [];
                foreach (self::TABLES as $table) {
                    $counts[$table] = $this->copyTable($source, $target, $table);
                }

                return $counts;
            });
        } catch (Throwable $e) {
            $this->error('Gagal, tidak ada data yang diubah: '.$e->getMessage());

            return self::FAILURE;
        } finally {
            DB::purge(self::SOURCE);
        }

        $this->table(['Tabel', 'Baris disalin'], collect($counts)->map(fn ($n, $t) => [$t, $n])->values()->all());
        $this->reportMissingPhotos($target);

        return self::SUCCESS;
    }

    private function resolvePath(string $path): ?string
    {
        $candidates = [$path, base_path($path)];
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $real = realpath($candidate);
                $header = (string) file_get_contents($real, false, null, 0, 16);
                if (! str_starts_with($header, 'SQLite format 3')) {
                    $this->error("Bukan file SQLite: {$real}");

                    return null;
                }

                return $real;
            }
        }

        $this->error("File tidak ditemukan: {$path}");

        return null;
    }

    /** Salin satu tabel, hanya kolom yang ada di kedua sisi, per 200 baris. */
    private function copyTable(Connection $source, Connection $target, string $table): int
    {
        $columns = array_values(array_intersect(
            $source->getSchemaBuilder()->getColumnListing($table),
            $target->getSchemaBuilder()->getColumnListing($table),
        ));
        $orderBy = in_array('id', $columns, true) ? ['id'] : $columns;

        $total = 0;
        $query = $source->table($table)->select($columns);
        foreach ($orderBy as $column) {
            $query->orderBy($column);
        }
        $query->chunk(200, function ($rows) use ($target, $table, &$total) {
            $target->table($table)->insert($rows->map(fn ($row) => (array) $row)->all());
            $total += $rows->count();
        });

        return $total;
    }

    /** Foto tidak ada di database; ingatkan kalau isi storage/app/public belum disalin. */
    private function reportMissingPhotos(Connection $target): void
    {
        $photos = $target->table('creators')->pluck('photo')
            ->merge($target->table('works')->pluck('photo'))
            ->filter();
        $missing = $photos->reject(fn ($photo) => Storage::disk('public')->exists($photo));

        if ($missing->isEmpty()) {
            $this->info("Semua {$photos->count()} foto ditemukan di storage/app/public.");

            return;
        }

        $this->warn("{$missing->count()} dari {$photos->count()} foto belum ada di storage/app/public. Salin folder storage/app/public/creators dan storage/app/public/works dari komputer lama, contoh:");
        foreach ($missing->take(5) as $photo) {
            $this->line("  - {$photo}");
        }
    }
}
