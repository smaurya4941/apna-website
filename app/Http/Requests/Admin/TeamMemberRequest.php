<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use App\Models\TeamMember;
use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;

class TeamMemberRequest extends FormRequest
{
    use CleansContentInput;

    protected function prepareForValidation(): void
    {
        $this->prepareCheckboxes('is_published', 'remove_photo');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $links = collect(TeamMember::NETWORKS)
            ->mapWithKeys(fn (string $label, string $network) => ["social_links.{$network}" => ['nullable', 'url:http,https', 'max:255']]);

        return [
            'name' => ['required', 'string', 'max:100'],
            'designation' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:600'],
            'photo' => ['nullable', ...ImageUpload::rules()],
            'remove_photo' => ['boolean'],
            'is_published' => ['boolean'],
            'social_links' => ['nullable', 'array:'.implode(',', array_keys(TeamMember::NETWORKS))],
            ...$links,
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return collect(TeamMember::NETWORKS)
            ->mapWithKeys(fn (string $label, string $network) => ["social_links.{$network}" => "{$label} link"])
            ->all();
    }
}
