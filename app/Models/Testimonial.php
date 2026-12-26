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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
