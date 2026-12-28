<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use Publishable;

    protected $fillable = [
        'service_category_id', 'title', 'slug', 'headline', 'summary', 'intro', 'body', 'icon', 'benefits', 'features', 'process',
        'base_price', 'base_weeks', 'meta_title', 'meta_description', 'og_image',
        'sort_order', 'is_featured', 'is_published',
    ];

    public const STANDARD_PROCESS = [
        ['title' => 'Understand', 'text' => 'We discuss your goals, users and current way of working, then agree on the scope and cost before work starts.'],
        ['title' => 'Design', 'text' => 'You review the main screens or a prototype, so changes are made while they are still easy.'],
        ['title' => 'Build and test', 'text' => 'We build in stages, show you progress along the way and test on real devices.'],
        ['title' => 'Launch and support', 'text' => 'We put it live, show your team how to use it and stay available for fixes and improvements.'],
    ];

    /** Photos on the service pages, by category address. */
    private const GALLERIES = [
        'web-development' => ['images/blog/common-website-mistakes-businesses-make.webp', 'images/blog/laravel-vs-mern-for-business-applications.webp', 'images/about/desk.webp'],
        'mobile-apps' => ['images/blog/why-every-business-needs-a-website-in-2026.webp', 'images/blog/common-website-mistakes-businesses-make.webp', 'images/about/desk.webp'],
        'desktop-custom-software' => ['images/blog/crm-vs-erp-explained.webp', 'images/blog/benefits-of-admin-dashboards.webp', 'images/about/desk.webp'],
        'seo' => ['images/blog/seo-basics-for-local-businesses.webp', 'images/blog/benefits-of-admin-dashboards.webp', 'images/blog/why-fast-hosting-matters-for-seo.webp'],
        'digital-marketing' => ['images/blog/crm-vs-erp-explained.webp', 'images/blog/seo-basics-for-local-businesses.webp', 'images/about/expect.webp'],
    ];

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'features' => 'array',
            'process' => 'array',
            'base_price' => 'integer',
            'base_weeks' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Every published service, loaded once per request (header, footer and page share it).
     *
     * @return Collection<int, self>
     */
    public static function listed(): Collection
    {
        return once(fn () => static::query()->published()->ordered()->with('category')->get());
    }

    /**
     * The published services by category, in category order. Each category has its "services" loaded.
     *
     * @return Collection<int, ServiceCategory>
     */
    public static function grouped(): Collection
    {
        $groups = static::listed()->groupBy('service_category_id')
            ->map(fn (Collection $services) => (clone $services->first()->category)->setRelation('services', $services));

        return Collection::make($groups->sortBy('sort_order')->values());
    }

    /**
     * Other services, those in the same category first.
     *
     * @return Collection<int, self>
     */
    public function related(int $limit = 3): Collection
    {
        return static::listed()
            ->where('id', '!=', $this->id)
            ->sortBy(fn (self $service) => $service->service_category_id === $this->service_category_id ? 0 : 1)
            ->take($limit)
            ->values();
    }

    /** The wide photo on the service page: a file named after its address, or a general one. */
    public function picture(): string
    {
        $file = "images/services/{$this->slug}.webp";

        return is_file(public_path($file)) ? $file : 'images/services/default.webp';
    }

    /**
     * Three photos that suit the service category.
     *
     * @return list<string>
     */
    public function gallery(): array
    {
        return self::GALLERIES[$this->category?->slug] ?? self::GALLERIES['desktop-custom-software'];
    }

    public function hasEstimate(): bool
    {
        return $this->base_price !== null && $this->base_weeks !== null;
    }

    /**
     * How we work on this service, or the standard steps when it has none of its own.
     *
     * @return list<array{title: string, text?: ?string}>
     */
    public function processSteps(): array
    {
        return $this->process ?: self::STANDARD_PROCESS;
    }
}
