<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    use CleansContentInput;

    public const MAX_SCREENSHOTS_PER_SAVE = 8;

    protected function prepareForValidation(): void
    {
        $this->prepareSlug();
        $this->prepareTextList('results');
        $this->prepareTextList('technologies');
        $this->prepareCheckboxes('is_published', 'is_featured');

        $features = $this->input('features', []);

        if (is_array($features)) {
            $this->merge(['features' => array_values(array_filter(
                $features,
                fn ($row) => ! is_array($row) || filled($row['title'] ?? null) || filled($row['text'] ?? null),
            ))]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => [Rule::requiredIf($this->filled('title')), 'nullable', 'string', 'max:150', Rule::unique('projects', 'slug')->ignore($project)],
            'industry' => ['nullable', 'string', 'max:60'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'summary' => ['required', 'string', 'max:500'],
            'problem' => ['nullable', 'string', 'max:5000'],
            'solution' => ['nullable', 'string', 'max:5000'],
            'features' => ['array', 'max:20'],
            'features.*' => ['array:title,text'],
            'features.*.title' => ['required', 'string', 'max:100'],
            'features.*.text' => ['nullable', 'string', 'max:300'],
            'results' => ['array', 'max:10'],
            'results.*' => ['string', 'max:200'],
            'technologies' => ['array', 'max:20'],
            'technologies.*' => ['string', 'max:50'],
            'services' => ['array'],
            'services.*' => ['integer', Rule::exists('services', 'id')],
            'cover' => [$project?->cover_image ? 'nullable' : 'required', ...ImageUpload::rules()],
            'screenshots' => ['array', 'max:'.self::MAX_SCREENSHOTS_PER_SAVE],
            'screenshots.*' => ImageUpload::rules(),
            'images' => ['array'],
            'images.*' => ['array:alt_text,delete'],
            'images.*.alt_text' => ['nullable', 'string', 'max:200'],
            'images.*.delete' => ['nullable', 'boolean'],
            'live_url' => ['nullable', 'url:http,https', 'max:255'],
            'completed_on' => ['nullable', 'date_format:Y-m-d'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'slug' => 'page address',
            'features.*.title' => 'feature title',
            'features.*.text' => 'feature description',
            'results.*' => 'result',
            'technologies.*' => 'technology',
            'cover' => 'cover image',
            'screenshots.*' => 'screenshot',
            'live_url' => 'live website',
            'completed_on' => 'completion date',
        ];
    }
}
