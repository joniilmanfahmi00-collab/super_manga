<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    use HasUuids; // Wajib kanggo ngaktifkeun UUID otomatis

    protected $fillable = ['id', 'title', 'slug', 'author', 'description', 'cover_url', 'status'];

    // Relasi One-to-Many ka Chapters
    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    // Relasi Many-to-Many ka Tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function getJetpackCoverAttribute()
    {
        if (!$this->cover_url) {
            return null;
        }

        // Hapus 'http://' atanapi 'https://' teras tambihkeun proxy Jetpack
        $cleanUrl = preg_replace('#^https?://#', '', $this->cover_url);
        
        return "https://i2.wp.com/{$cleanUrl}";
    }
}