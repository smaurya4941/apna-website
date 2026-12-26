<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use App\Support\ImageUpload;
use App\Support\ServiceIcons;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    use CleansContentInput;

    protected function prepareForValidation(): void
    {
        $this->prepareSlug();
        $this->prepareTextList('benefits');
        $this->prepareTitledList('features');
        $this->prepareTitledList('process');
        $this->prepareCheckboxes('is_published', 'is_featured');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'service_category_id' => ['required', 'integer', Rule::exists('service_categories', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'slug' => [Rule::requiredIf($this->filled('title')), 'nullable', 'string', 'max:150', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'headline' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:500'],
            'intro' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:20000'],
            'icon' => ['nullable', Rule::in(array_keys(ServiceIcons::all()))],
            'benefits' => ['array', 'max:12'],
            'benefits.*' => ['string', 'max:150'],
            'features' => ['array', 'max:12'],
            'features.*' => ['array:title,text'],
            'features.*.title' => ['required', 'string', 'max:100'],
            'features.*.text' => ['nullable', 'string', 'max:300'],
            'process' => ['array', 'max:6'],
            'process.*' => ['array:title,text'],
            'process.*.title' => ['required', 'string', 'max:60'],
            'process.*.text' => ['nullable', 'string', 'max:300'],
            'base_price' => ['nullable', 'required_with:base_weeks', 'integer', 'min:1', 'max:100000000'],
            'base_weeks' => ['nullable', 'required_with:base_price', 'integer', 'min:1', 'max:200'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'share_image' => ['nullable', ...ImageUpload::rules()],
            'remove_share_image' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'service_category_id' => 'category',
            'slug' => 'page address',
            'benefits.*' => 'benefit',
            'features.*.title' => 'title of what we do',
            'features.*.text' => 'description of what we do',
            'process.*.title' => 'step title',
            'process.*.text' => 'step description',
            'base_price' => 'starting price',
            'base_weeks' => 'typical duration',
        ];
    }
}
