<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Setiap Vite::asset('resources/...') di kode harus ada di manifest hasil `npm run build`, kalau tidak halaman
 * produksi gagal dengan ViteException. Pernah terjadi saat upgrade ke Vite 8 (glob gambar di app.js dibuang).
 * Dilewati kalau belum ada build (tes biasa memakai withoutVite).
 */
class ViteManifestTest extends TestCase
{
    public function test_every_vite_asset_is_in_the_build_manifest(): void
    {
        $manifestPath = public_path('build/manifest.json');

        if (! is_file($manifestPath)) {
            $this->markTestSkipped('public/build/manifest.json belum ada; jalankan npm run build.');
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        $paths = [];
        foreach ([resource_path('views'), app_path()] as $dir) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if (preg_match_all("/Vite::asset\\('([^']+)'\\)/", file_get_contents($file->getPathname()), $m)) {
                    array_push($paths, ...$m[1]);
                }
            }
        }

        $this->assertNotEmpty($paths);

        foreach (array_unique($paths) as $path) {
            $this->assertArrayHasKey($path, $manifest, "{$path} tidak ada di manifest Vite.");
        }
    }
}
