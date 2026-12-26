<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqRequest extends FormRequest
{
    use CleansContentInput;

    protected function prepareForValidation(): void
    {
        $this->prepareCheckboxes('is_published');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'is_published' => ['boolean'],
        ];
    }
}
