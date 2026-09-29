<?php

namespace App\Models;

use App\Models\Concerns\HasPhoto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Work extends Model
{
    /** @use HasFactory<\Database\Factories\WorkFactory> */
    use HasFactory, HasPhoto;

    protected $fillable = [
        'title',
        'description',
        'category',
        'year',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Slug selalu mengikuti judul (saat create dan saat judul diubah).
        static::saving(function (Work $work) {
            if (! $work->slug || $work->isDirty('title')) {
                $work->slug = $work->uniqueSlug();
            }
        });
    }

    /**
     * /pencapaian/{slug}
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function creators(): BelongsToMany
    {
        return $this->belongsToMany(Creator::class);
    }

    /**
     * Tahun terbaru dulu, lalu yang paling baru dibuat.
     */
    public function scopeNewestFirst(Builder $query): void
    {
        $query->orderByDesc('year')->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Tahun dipecah dua baris untuk kartu: 2026 -> ['20', '26'].
     *
     * @return Attribute<array{0: string, 1: string}, never>
     */
    protected function yearLines(): Attribute
    {
        return Attribute::get(fn () => str_split(str_pad((string) $this->year, 4, '0', STR_PAD_LEFT), 2));
    }

    /**
     * Slug dari judul, ditambah -2, -3, ... kalau sudah dipakai work lain.
     */
    private function uniqueSlug(): string
    {
        $base = Str::slug($this->title) ?: 'work';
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
