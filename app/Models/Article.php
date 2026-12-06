<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_id',
        'title',
        'authors',
        'author_email',
        'institution',
        'abstract',
        'keywords',
        'page_start',
        'page_end',
        'pdf_path',
        'preview_path',
        'download_count',
        'published_at',
        'is_published',
    ];

    protected $attributes = [
        'download_count' => 0,
        'is_published' => false,
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'authors' => 'json',
        'keywords' => 'json',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            // Ensure is_published is always a boolean before inserting
            if (isset($article->is_published)) {
                $article->is_published = (bool) $article->is_published;
            }
            if ($article->is_published && empty($article->published_at)) {
                $article->published_at = now();
            }
        });

        static::updating(function ($article) {
            // Ensure is_published is always a boolean before updating
            if (isset($article->is_published)) {
                $article->is_published = (bool) $article->is_published;
            }
            if ($article->is_published && empty($article->published_at)) {
                $article->published_at = now();
            }
        });
    }

    /**
     * Scope a query to only include published articles (PostgreSQL & SQLite compatible).
     */
    public function scopePublished($query)
    {
        if ($query->getConnection()->getDriverName() === 'pgsql') {
            return $query->whereRaw('articles.is_published IS TRUE');
        }

        return $query->where('articles.is_published', true);
    }

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function volume()
    {
        return $this->hasOneThrough(Volume::class, Issue::class, 'id', 'id', 'issue_id', 'volume_id');
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function relatedArticles($limit = 5)
    {
        return Article::where('issue_id', $this->issue_id)
            ->where('id', '!=', $this->id)
            ->published()
            ->limit($limit)
            ->get();
    }

    public function getAuthorsArray()
    {
        if (is_array($this->authors)) {
            return $this->authors;
        }
        
        return array_map('trim', explode(',', $this->authors ?? ''));
    }

    public function getKeywordsArray()
    {
        if (is_array($this->keywords)) {
            return $this->keywords;
        }
        
        return array_map('trim', explode(',', $this->keywords ?? ''));
    }

    public function incrementDownloadCount()
    {
        $this->increment('download_count');
    }

    /**
     * Set the is_published attribute.
     * Ensures the value is always a boolean for PostgreSQL compatibility.
     */
    public function setIsPublishedAttribute($value)
    {
        $this->attributes['is_published'] = (bool) $value;
    }

}
