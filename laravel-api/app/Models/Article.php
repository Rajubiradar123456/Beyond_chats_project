<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'content',
        'url',
        'published_date',
        'is_updated',
        'original_article_id',
        'references'
    ];

    protected $casts = [
        'published_date' => 'datetime',
        'is_updated' => 'boolean',
        'references' => 'array'
    ];

    public function originalArticle()
    {
        return $this->belongsTo(Article::class, 'original_article_id');
    }

    public function updatedVersions()
    {
        return $this->hasMany(Article::class, 'original_article_id');
    }
}