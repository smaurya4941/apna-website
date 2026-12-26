<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\CleansContentInput;
use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
{
    use CleansContentInput;

    protected function prepareForValidation(): void
    {
        $this->prepareSlug();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [Rule::requiredIf($this->filled('title')), 'nullable', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($this->route('post'))],
            'blog_category_id' => ['required', 'integer', Rule::exists('blog_categories', 'id')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:200000'],
            'featured_image' => ['nullable', ...ImageUpload::rules()],
            'remove_featured_image' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'share_image' => ['nullable', ...ImageUpload::rules()],
            'remove_share_image' => ['boolean'],
            'status' => ['required', Rule::in(['Draft', 'Published', 'Scheduled'])],
            'published_at' => ['nullable', 'required_if:status,Scheduled', 'date_format:Y-m-d\TH:i'],
        ];
    }

    /** The form shows local time; the database keeps UTC. */
    public function publishedAt(): ?Carbon
    {
        $value = $this->validated('published_at');

        return $value ? Carbon::createFromFormat('Y-m-d\TH:i', $value, config('app.display_timezone'))->utc() : null;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['published_at.required_if' => 'Choose a publish date for a scheduled post.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'slug' => 'page address',
            'blog_category_id' => 'category',
            'featured_image' => 'main picture',
            'meta_title' => 'search title',
            'meta_description' => 'search description',
            'published_at' => 'publish date',
        ];
    }
}
