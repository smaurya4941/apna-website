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

    /** Tags of the blog. A post gets a tag when it uses the word; the tag opens a search for it. */
    public const TOPICS = [
        'Laravel', 'React', 'MySQL', 'WordPress', 'API', 'CRM', 'ERP', 'Dashboard', 'Report', 'Invoice',
        'Hosting', 'Backup', 'Security', 'SEO', 'Google', 'Mobile', 'Website', 'Pricing', 'Subscription',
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
        $words = preg_split('/\s+/u', $this->plainText(), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words ?: []) / 200));
    }

    /** The text without HTML. Tags become spaces, so the last word of a paragraph does not join the next one. */
    public function plainText(): string
    {
        return trim(html_entity_decode(strip_tags(str_replace('<', ' <', $this->content)), ENT_QUOTES | ENT_HTML5));
    }

    /**
     * Topics this post writes about: words from TOPICS that it uses at least twice, the most used first.
     *
     * @return list<string>
     */
    public function topics(int $limit = 3): array
    {
        $text = $this->title.' '.$this->plainText();

        return collect(self::TOPICS)
            ->mapWithKeys(fn (string $topic) => [$topic => preg_match_all('/(?<![\pL\pN])'.preg_quote($topic, '/').'(s|es)?(?![\pL\pN])/iu', $text)])
            ->filter(fn ($count) => $count >= 2)
            ->sortDesc()
            ->keys()
            ->take($limit)
            ->all();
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
