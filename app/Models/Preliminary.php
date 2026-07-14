<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preliminary extends Model
{
    use HasFactory;

    protected $fillable = [
        'volume_id',
        'cover_page',
        'issn',
        'editorial_board',
        'editorial',
        'table_of_contents',
        'info_page',
    ];

    protected $casts = [
        'cover_page' => 'json',
        'issn' => 'json',
        'editorial_board' => 'json',
        'editorial' => 'json',
        'table_of_contents' => 'json',
        'info_page' => 'json',
    ];

    public function volume()
    {
        return $this->belongsTo(Volume::class);
    }
}
