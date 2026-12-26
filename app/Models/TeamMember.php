<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use Publishable;

    protected $fillable = [
        'name', 'slug', 'designation', 'photo', 'bio', 'social_links',
        'meta_title', 'meta_description', 'og_image', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->photo));
    }
}
