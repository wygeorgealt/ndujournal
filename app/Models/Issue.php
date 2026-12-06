<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'volume_id',
        'issue_number',
        'publication_date',
        'is_current',
    ];

    protected $casts = [
        'publication_date' => 'date',
        'is_current' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Issue $issue) {
            if ($issue->is_current) {
                static::where('id', '!=', $issue->id ?? 0)->update(['is_current' => false]);
            }
        });
    }

    /**
     * Scope a query to only include the current issue (PostgreSQL & SQLite compatible).
     */
    public function scopeCurrent($query)
    {
        if ($query->getConnection()->getDriverName() === 'pgsql') {
            return $query->whereRaw('is_current IS TRUE');
        }

        return $query->where('is_current', true);
    }

    public function volume()
    {
        return $this->belongsTo(Volume::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles()
    {
        return $this->hasMany(Article::class)->published();
    }
}
