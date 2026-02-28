<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class film extends Model
{
    /** @use HasFactory<\Database\Factories\FilmFactory> */
    use HasFactory;

    protected $fillable = [
        "title",
        "description",
        "imagePage",
        "genre_id"
    ];

    public function genre() {
        return  $this->belongsTo(genre::class);
    }
}
