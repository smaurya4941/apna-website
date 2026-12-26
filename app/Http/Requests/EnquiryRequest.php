<?php

namespace App\Http\Requests;

use App\Support\FormGuard;
use Illuminate\Foundation\Http\FormRequest;

/** The enquiry forms on the homepage, the contact page and the estimator. */
class EnquiryRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            // No web addresses: the name appears in the subject of the email to the team.
            'name' => ['required', 'string', 'max:255', 'not_regex:#https?://|www\.#i'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'company' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'string', 'max:50'],
            'timeline' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,docx,doc,png,jpg,jpeg', 'extensions:pdf,docx,doc,png,jpg,jpeg', 'max:10240'],
        ];
    }

    public function spamReason(): ?string
    {
        return FormGuard::spamReason($this->input(FormGuard::TRAP), $this->input(FormGuard::TOKEN), $this->validated('message'));
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.not_regex' => 'Please enter your name without a web address.',
            'message.max' => 'Please keep your message under 5,000 characters. You can attach a document with the details on the contact page.',
            'file.max' => 'The file must not be larger than 10 MB.',
            'file.uploaded' => 'The file could not be uploaded. It must not be larger than 10 MB.',
        ];
    }
}
