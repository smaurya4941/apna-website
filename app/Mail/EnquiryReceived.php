<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

/**
 * To the customer: we have your enquiry.
 * It never repeats what was typed in the form, because anyone can enter somebody else's address there.
 */
class EnquiryReceived extends CompanyMail
{
    public ?string $firstName;

    public ?string $service;

    public function __construct(Lead $lead)
    {
        $first = strtok(trim($lead->name), ' ');

        $this->firstName = preg_match('/^[\p{L}\p{M}\'’-]{2,30}$/u', (string) $first) ? $first : null;
        $this->service = $lead->service?->title;
    }

    public function envelope(): Envelope
    {
        return $this->companyEnvelope(
            'We have received your enquiry',
            [new Address(config('company.email'), config('company.name'))],
        );
    }

    /** Stops out-of-office programs from answering this email. */
    public function headers(): Headers
    {
        return new Headers(text: ['Auto-Submitted' => 'auto-replied', 'X-Auto-Response-Suppress' => 'All']);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.enquiry-received', text: 'emails.enquiry-received-text');
    }
}
