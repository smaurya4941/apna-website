<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use App\Models\Service;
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
        $this->prepareCheckboxes('is_published', 'is_featured');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'service_category_id' => ['required', 'integer', Rule::exists('service_categories', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'slug' => [Rule::requiredIf($this->filled('title')), 'nullable', 'string', 'max:150', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:20000'],
            'template' => ['nullable', Rule::in(array_keys(Service::templates()))],
            'icon' => ['nullable', Rule::in(array_keys(ServiceIcons::all()))],
            'benefits' => ['array', 'max:12'],
            'benefits.*' => ['string', 'max:150'],
            'base_price' => ['nullable', 'required_with:base_weeks', 'integer', 'min:1', 'max:100000000'],
            'base_weeks' => ['nullable', 'required_with:base_price', 'integer', 'min:1', 'max:200'],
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
            'service_category_id' => 'category',
            'slug' => 'page address',
            'benefits.*' => 'benefit',
            'base_price' => 'starting price',
            'base_weeks' => 'typical duration',
        ];
    }
}
