<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\Initials;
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

    /** Profile links a member can have, in display order. */
    public const NETWORKS = [
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'x' => 'X (Twitter)',
        'youtube' => 'YouTube',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'website' => 'Website',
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

    public function initials(): string
    {
        return Initials::of($this->name);
    }
}
