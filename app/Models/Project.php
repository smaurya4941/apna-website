<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use Publishable;

    protected $fillable = [
        'industry_id', 'title', 'slug', 'client_name', 'summary', 'problem', 'solution', 'features', 'results',
        'cover_image', 'live_url', 'completed_on', 'meta_title', 'meta_description', 'og_image',
        'sort_order', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'results' => 'array',
            'completed_on' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->cover_image));
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
