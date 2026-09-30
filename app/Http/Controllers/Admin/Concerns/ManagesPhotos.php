<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Foto disimpan di disk public dengan nama unik di folder creators/ atau works/.
 * Diperkecil (maks. 1200 px) dan dikonversi ke WebP; kalau gagal, file asli disimpan apa adanya.
 */
trait ManagesPhotos
{
    protected function storePhoto(UploadedFile $file, string $folder): string
    {
        $webp = ImageOptimizer::toWebp($file);

        if ($webp === null) {
            return $file->store($folder, 'public');
        }

        $path = ImageOptimizer::path($folder);
        Storage::disk('public')->put($path, $webp);

        return $path;
    }

    protected function deletePhoto(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
