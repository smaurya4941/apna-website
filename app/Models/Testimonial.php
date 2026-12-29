<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'client_name',
        'company_name',
        'designation',
        'photo',
        'feedback',
        'rating',
        'project_type',
        'is_featured',
        'is_hidden',
        'date',
        'sort_order',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_hidden' => 'boolean',
            'is_sample' => 'boolean',
            'date' => 'date',
        ];
    }

    /** Samples may fill the page while we collect reviews, but they do not count: not for search engines, not for the rating. */
    public function scopeReal(Builder $query): void
    {
        $query->where('is_hidden', false)->where('is_sample', false);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
