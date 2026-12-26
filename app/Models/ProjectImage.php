<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    protected $fillable = ['project_id', 'path', 'alt_text', 'sort_order'];

    protected function url(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->path));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
