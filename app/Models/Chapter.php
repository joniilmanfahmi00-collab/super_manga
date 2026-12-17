<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasUuids;

    protected $fillable = ['id', 'manga_id', 'chapter_number', 'title', 'slug', 'images_data'];

    // Otomatis ngarobih string JSON janten array di Laravel
    protected $casts = [
        'images_data' => 'array',
    ];

    // Accessor kanggo sadaya gambar nganggo Jetpack
    public function getJetpackImagesAttribute()
    {
        $images = $this->images_data;

        if (!is_array($images) || empty($images)) {
            return [];
        }

        return array_map(function ($url) {
            $cleanUrl = preg_replace('#^https?://#', '', $url);
            return "https://i2.wp.com/{$cleanUrl}";
        }, $images);
    }

    // Relasi Balik ka Manga
    public function manga()
    {
        return $this->belongsTo(Manga::class);
    }
}