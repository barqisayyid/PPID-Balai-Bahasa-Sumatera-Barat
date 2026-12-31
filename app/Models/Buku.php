<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'slug',
        'penulis',
        'ilustrator',
        'penerbit',
        'dikeluarkan_oleh',
        'tahun',
        'isbn',
        'sinopsis',
        'sampul',
        'file_pdf',
        'tautan_eksternal',
        'jumlah_dibaca',
        'tampil',
    ];

    protected $casts = [
        'tampil' => 'boolean',
        'jumlah_dibaca' => 'integer',
    ];

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }

    public function getSampulUrlAttribute(): ?string
    {
        if (! $this->sampul) {
            return null;
        }

        if (Str::startsWith($this->sampul, ['http://', 'https://', '/'])) {
            return $this->sampul;
        }

        return asset('storage/' . ltrim($this->sampul, '/'));
    }

    public function hasLocalPdf(): bool
    {
        return filled($this->file_pdf) && Storage::disk('public')->exists($this->file_pdf);
    }

    public static function buatSlugUnik(string $judul, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($judul) ?: 'buku';
        $slug = $dasar;
        $urut = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$dasar}-{$urut}";
            $urut++;
        }

        return $slug;
    }
}
