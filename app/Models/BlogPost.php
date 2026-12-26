<?php

namespace App\Models;

use App\Support\SafeHtml;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title', 'slug', 'blog_category_id', 'author_id',
        'featured_image', 'excerpt', 'content',
        'meta_title', 'meta_description', 'og_image', 'status', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /** Editors write HTML, so it is cleaned before it reaches a browser. */
    protected function safeContent(): Attribute
    {
        return Attribute::get(fn () => SafeHtml::clean($this->content));
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
