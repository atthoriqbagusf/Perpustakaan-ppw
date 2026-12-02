<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'books';
    protected $fillable = ['judul', 'penulis', 'harga', 'tgl_terbit'];
    protected $casts = ['tgl_terbit' => 'date'];
    use HasFactory;

    public function images(): HasMany
    {
        return $this->hasMany(BukuImage::class);
    }

        public function photos(): HasMany
    {
        return $this->images();
    }

    public function getFotoAttribute(): ?string
    {
        $first = $this->images->sortBy('id')->first();
        return $first ? $first->thumbnail_path : null;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

        protected static function booted(): void
    {
        static::saving(function (Buku $buku) {
            if (empty($buku->buku_seo) || $buku->isDirty('judul')) {
                $buku->buku_seo = static::uniqueSeo($buku->judul, $buku->id);
            }
        });
    }

    public static function uniqueSeo(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'buku';
        $slug = $base; $i = 2;

        while (static::where('buku_seo', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

}


