<?php

namespace App\Models;

use App\Models\Concerns\HasPhoto;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Work extends Model
{
    /** @use HasFactory<\Database\Factories\WorkFactory> */
    use HasFactory, HasPhoto, HasUniqueSlug;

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

    /**
     * Slug mengikuti judul (lihat HasUniqueSlug).
     */
    protected function slugSource(): string
    {
        return 'title';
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
}
