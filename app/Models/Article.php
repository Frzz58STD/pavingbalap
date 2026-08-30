<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'thumbnail',
        'status',
        'is_featured',
        'views',
        'tags',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views'       => 'integer',
    ];

    /**
     * Hitung Estimasi Waktu Baca (dalam Menit)
     * Contoh pemanggilan di Blade: {{ $article->reading_time }} menit baca
     */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / 200); // Rata-rata kecepatan baca 200 kata/menit
        return max(1, $minutes);
    }

    /**
     * Parse tags menjadi array
     */
    public function getTagsArrayAttribute(): array
    {
        return $this->tags ? array_map('trim', explode(',', $this->tags)) : [];
    }
}