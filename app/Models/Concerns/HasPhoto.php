<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

/**
 * Kolom `photo` berisi path di disk `public`. `photo_url` memberi URL-nya,
 * atau gambar placeholder kalau path kosong atau file-nya tidak ada.
 */
trait HasPhoto
{
    public const PHOTO_PLACEHOLDER = 'images/placeholder-photo.svg';

    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            $disk = Storage::disk('public');

            return $this->photo && $disk->exists($this->photo)
                ? $disk->url($this->photo)
                : asset(self::PHOTO_PLACEHOLDER);
        });
    }
}
