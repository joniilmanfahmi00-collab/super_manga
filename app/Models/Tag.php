<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Tag extends Model
{

    use HasUuids;

    // Tambihkeun 2 baris ieu A:
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'name', 'slug'];

    // Relasi Balik ka Manga
    public function mangas()
    {
        return $this->belongsToMany(Manga::class);
    }
}
