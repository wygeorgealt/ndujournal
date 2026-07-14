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
        });

        static::updating(function ($article) {
            // Ensure is_published is always a boolean before updating
            if (isset($article->is_published)) {
                $article->is_published = (bool) $article->is_published;
            }
        });
    }

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function volume()
    {
        return $this->belongsToThrough(Volume::class, Issue::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    public function relatedArticles($limit = 5)
    {
        return Article::where('issue_id', $this->issue_id)
            ->where('id', '!=', $this->id)
            ->whereRaw('is_published IS TRUE')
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
