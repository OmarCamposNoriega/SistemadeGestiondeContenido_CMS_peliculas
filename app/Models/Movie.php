<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'description', 'genre', 'director', 'year', 'image'];

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function averageRating()
    {
        return round($this->reviews()->avg('rating'), 1) ?? 0;
    }
}
