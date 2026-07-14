<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volume extends Model
{
    use HasFactory;

    protected $fillable = [
        'volume_number',
        'year',
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function articles()
    {
        return $this->hasManyThrough(Article::class, Issue::class);
    }

    public function preliminary()
    {
        return $this->hasOne(Preliminary::class);
    }
}
