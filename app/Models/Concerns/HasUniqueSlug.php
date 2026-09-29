<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Kolom `slug` selalu mengikuti kolom sumber (slugSource()) saat create dan saat sumbernya berubah,
 * dan dibuat unik dengan akhiran -2, -3, ... kalau sudah dipakai baris lain.
 */
trait HasUniqueSlug
{
    abstract protected function slugSource(): string;

    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function (self $model) {
            if (! $model->slug || $model->isDirty($model->slugSource())) {
                $model->slug = $model->uniqueSlug();
            }
        });
    }

    private function uniqueSlug(): string
    {
        $base = Str::slug((string) $this->getAttribute($this->slugSource())) ?: Str::singular($this->getTable());
        $slug = $base;

        $taken = fn (string $slug) => static::where('slug', $slug)
            ->when($this->exists, fn (Builder $query) => $query->whereKeyNot($this->getKey()))
            ->exists();

        for ($i = 2; $taken($slug); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
