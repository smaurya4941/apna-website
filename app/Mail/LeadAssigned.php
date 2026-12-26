<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** To a team member: this lead is now yours. */
class LeadAssigned extends CompanyMail
{
    public function __construct(public Lead $lead, public string $assignedBy) {}

    public function envelope(): Envelope
    {
        return $this->companyEnvelope('Lead assigned to you: '.$this->lead->name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.lead-assigned', text: 'emails.lead-assigned-text');
    }
}
