<?php

namespace App\Support;

use Illuminate\Support\Str;

class Initials
{
    /** "Sachin Maurya" becomes "SM". Shown where there is no photo. */
    public static function of(string $name): string
    {
        $words = Str::of($name)->squish()->explode(' ');

        return Str::upper($words->only([0, $words->count() - 1])->map(fn ($word) => Str::substr($word, 0, 1))->join(''));
    }
}
