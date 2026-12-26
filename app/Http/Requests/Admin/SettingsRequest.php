<?php

namespace App\Http\Requests\Admin;

use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SettingsRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $code = $this->input('address.country_code');

        if (is_string($code)) {
            $this->merge(['address' => [...$this->input('address'), 'country_code' => Str::upper($code)]]);
        }
    }

    /** At least one rule per key in Setting::KEYS. @return array<string, mixed> */
    public function rules(): array
    {
        $phone = ['required', 'string', 'max:20', 'regex:/^\+[0-9][0-9 ()-]{7,}$/'];

        return [
            'name' => ['required', 'string', 'max:60'],
            'tagline' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:170'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => $phone,
            'whatsapp' => $phone,
            'address' => ['required', 'array:locality,country,country_code'],
            'address.locality' => ['required', 'string', 'max:150'],
            'address.country' => ['required', 'string', 'max:60'],
            'address.country_code' => ['required', 'alpha:ascii', 'size:2'],
            'social' => ['nullable', 'array:linkedin,instagram,facebook,github'],
            'social.*' => ['nullable', 'url:http,https', 'max:255'],
            'share_image' => ['nullable', ...ImageUpload::rules()],
            'remove_share_image' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $message = 'Enter the number with its country code, for example +91 98765 43210.';

        return ['phone.regex' => $message, 'whatsapp.regex' => $message];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => 'company name',
            'address.locality' => 'area and city',
            'address.country' => 'country',
            'address.country_code' => 'country code',
            'social.linkedin' => 'LinkedIn link',
            'social.instagram' => 'Instagram link',
            'social.facebook' => 'Facebook link',
            'social.github' => 'GitHub link',
        ];
    }
}
