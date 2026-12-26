<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestMessage extends CompanyMail
{
    public function envelope(): Envelope
    {
        return $this->companyEnvelope('Test email from your website');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.test-message', text: 'emails.test-message-text');
    }
}
