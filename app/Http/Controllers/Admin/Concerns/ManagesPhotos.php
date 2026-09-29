<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Foto disimpan di disk public dengan nama unik (hash) di folder creators/ atau works/.
 */
trait ManagesPhotos
{
    protected function storePhoto(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, 'public');
    }

    protected function deletePhoto(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
