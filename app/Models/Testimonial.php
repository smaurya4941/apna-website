<?php

namespace App\Models;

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

    /** Samples may fill the page while we collect reviews, but search engines should not list them. */
    public static function anyReal(): bool
    {
        return static::query()->where('is_hidden', false)->where('is_sample', false)->exists();
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
