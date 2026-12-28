<?php

namespace App\Models;

use App\Support\SafeHtml;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    #[Scope]
    protected function published(Builder $query): void
    {
        // A scheduled post appears at its time, even if the server's scheduled tasks are late.
        $query->where(fn (Builder $live) => $live
            ->where('status', 'Published')
            ->orWhere(fn (Builder $due) => $due->where('status', 'Scheduled')->where('published_at', '<=', now())));
    }

    /** Whether visitors can see this post: the same rule as the published scope. */
    public function isLive(): bool
    {
        return $this->status === 'Published' || ($this->status === 'Scheduled' && $this->published_at?->isPast());
    }

    /** The writer's name, or null for the shared "Admin" login: the company is the author then. */
    public function authorName(): ?string
    {
        $name = trim((string) $this->author?->name);

        return $name === '' || Str::lower($name) === 'admin' ? null : $name;
    }

    /** Short text for search results, link previews and cards. */
    public function searchDescription(): string
    {
        return $this->meta_description ?: ($this->excerpt ?: Str::limit(Str::squish(strip_tags($this->content)), 150));
    }

    /** The post's own picture, or one of ours: named after the post, else one of two general ones. */
    public function picture(): string
    {
        $ours = "images/blog/{$this->slug}.webp";

        return $this->featured_image ?: (is_file(public_path($ours)) ? $ours : 'images/home/article-'.(2 - $this->id % 2).'.webp');
    }

    /** Time to read the post, at about 200 words a minute. */
    public function readingMinutes(): int
    {
        // Tags become spaces, so the last word of a paragraph does not join the next one.
        $words = preg_split('/\s+/u', trim(html_entity_decode(strip_tags(str_replace('<', ' <', $this->content)))), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words ?: []) / 200));
    }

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
