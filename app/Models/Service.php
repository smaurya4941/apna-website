<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{
    use Publishable;

    protected $fillable = [
        'service_category_id', 'title', 'slug', 'summary', 'body', 'template', 'icon', 'benefits',
        'base_price', 'base_weeks', 'meta_title', 'meta_description', 'og_image',
        'sort_order', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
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
        return once(fn () => static::query()->published()->ordered()->get());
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

    /**
     * Hand-built pages an editor can choose from.
     *
     * @return array<string, string>
     */
    public static function templates(): array
    {
        return collect(glob(resource_path('views/pages/services/*.blade.php')) ?: [])
            ->map(fn (string $file) => basename($file, '.blade.php'))
            ->reject(fn (string $name) => in_array($name, ['index', 'show'], true))
            ->mapWithKeys(fn (string $name) => [$name => strlen($name) <= 3 ? Str::upper($name) : Str::headline($name)])
            ->all();
    }

    public function hasEstimate(): bool
    {
        return $this->base_price !== null && $this->base_weeks !== null;
    }

    /** The hand-built page for this service, or the standard one. */
    public function viewName(): string
    {
        $custom = "pages.services.{$this->template}";

        return $this->template && view()->exists($custom) ? $custom : 'pages.services.show';
    }
}
