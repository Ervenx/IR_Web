<?php

namespace App\Models;

use App\Models\Concerns\HasPhoto;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Creator extends Model
{
    /** @use HasFactory<\Database\Factories\CreatorFactory> */
    use HasFactory, HasPhoto, HasUniqueSlug;

    protected $fillable = [
        'name',
        'batch_year',
        'is_active',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'batch_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Slug dipakai filter publik /pencapaian?creator={slug}. Route key tetap id (rute admin).
     */
    protected function slugSource(): string
    {
        return 'name';
    }

    public function works(): BelongsToMany
    {
        return $this->belongsToMany(Work::class);
    }

    /**
     * Angkatan terbaru dulu; angkatan sama mengikuti urutan ditambahkan (sesuai desain).
     */
    public function scopeNewestFirst(Builder $query): void
    {
        $query->orderByDesc('batch_year')->orderBy('id');
    }

    /**
     * Label halaman publik: "Asisten Aktif IR 2023" / "Asisten IR 2022".
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => $this->statusPrefix().' '.$this->batch_year);
    }

    /**
     * Label dashboard admin: "Asisten Aktif IR 23" / "Asisten IR 22".
     */
    protected function shortStatusLabel(): Attribute
    {
        return Attribute::get(fn () => $this->statusPrefix().' '.substr((string) $this->batch_year, -2));
    }

    private function statusPrefix(): string
    {
        return $this->is_active ? 'Asisten Aktif IR' : 'Asisten IR';
    }
}
