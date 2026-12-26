<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/** Base of all our emails: sent under the company name from the admin panel. */
abstract class CompanyMail extends Mailable
{
    /** @param list<Address> $replyTo */
    protected function companyEnvelope(string $subject, array $replyTo = []): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('company.name')),
            replyTo: $replyTo,
            subject: Str::limit(Str::squish($subject), 150),
        );
    }
}
