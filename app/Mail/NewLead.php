<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/** To the team: a new enquiry. "Reply" goes straight to the customer. */
class NewLead extends CompanyMail
{
    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return $this->companyEnvelope(
            'New enquiry: '.$this->lead->name.($this->lead->project_type ? " ({$this->lead->project_type})" : ''),
            [new Address($this->lead->email, Str::squish($this->lead->name))],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-lead', text: 'emails.new-lead-text');
    }
}
