<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Technology extends Model
{
    /** What we work with, by area. Shown on the Services page. */
    public const AREAS = [
        'Laravel' => ['Laravel', 'Livewire', 'Inertia', 'Forge', 'Vapor'],
        'Front end' => ['Vue.js', 'React', 'Tailwind CSS', 'Alpine.js'],
        'MERN stack' => ['MongoDB', 'Express', 'React', 'Node.js'],
        'Back end' => ['PHP', 'Node.js', 'Python', 'REST APIs', 'GraphQL'],
        'Databases' => ['MySQL', 'PostgreSQL', 'Redis', 'MongoDB'],
        'Tools and hosting' => ['Git', 'Docker', 'CI/CD', 'AWS', 'DigitalOcean'],
    ];

    protected $fillable = ['name', 'slug'];

    /**
     * Ids for the given names. Missing technologies are created.
     *
     * @param  array<int, string>  $names
     * @return array<int, int>
     */
    public static function idsFor(array $names): array
    {
        return collect($names)
            ->map(fn (string $name) => trim($name))
            ->map(fn (string $name) => [$name, Str::slug($name, dictionary: ['.' => '-', '+' => '-plus', '#' => '-sharp'])])
            ->filter(fn (array $item) => $item[1] !== '')
            ->map(fn (array $item) => static::query()->firstOrCreate(['slug' => $item[1]], ['name' => $item[0]])->id)
            ->unique()
            ->values()
            ->all();
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
