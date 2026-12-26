<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Str;

trait CleansContentInput
{
    /** An empty address is made from the title. */
    protected function prepareSlug(): void
    {
        $slug = $this->input('slug') ?: $this->input('title');

        $this->merge(['slug' => is_string($slug) ? Str::slug($slug) : null]);
    }

    /** Drops the empty rows of a repeating text field. */
    protected function prepareTextList(string $key): void
    {
        $values = $this->input($key, []);

        $this->merge([$key => is_array($values)
            ? array_values(array_filter($values, fn ($value) => filled($value)))
            : $values]);
    }

    /** Drops the empty rows of a repeating title and text field. */
    protected function prepareTitledList(string $key): void
    {
        $rows = $this->input($key, []);

        $this->merge([$key => is_array($rows)
            ? array_values(array_filter(
                $rows,
                fn ($row) => ! is_array($row) || filled($row['title'] ?? null) || filled($row['text'] ?? null),
            ))
            : $rows]);
    }

    protected function prepareCheckboxes(string ...$keys): void
    {
        foreach ($keys as $key) {
            $this->merge([$key => $this->boolean($key)]);
        }
    }
}
