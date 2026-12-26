<?php

namespace App\Support;

class MailSetup
{
    /** What stops this website from sending email, or null when it can send. */
    public static function problem(): ?string
    {
        // On a developer's computer emails go to the log file on purpose.
        if (! app()->isProduction()) {
            return null;
        }

        return match (true) {
            in_array(config('mail.default'), ['log', 'array', null], true) => 'No mailbox is connected yet, so the website cannot send email.',
            str_ends_with((string) config('mail.from.address'), '@example.com') => 'The sender address (MAIL_FROM_ADDRESS) is still the example one.',
            default => null,
        };
    }

    public static function ready(): bool
    {
        return self::problem() === null;
    }

    /** Who gets an email for each new enquiry. @return list<string> */
    public static function teamAddresses(): array
    {
        return self::split(config('company.lead_emails')) ?: [config('company.email')];
    }

    /** @return list<string> */
    public static function split(?string $addresses): array
    {
        return array_values(array_unique(preg_split('/[\s,;]+/', (string) $addresses, flags: PREG_SPLIT_NO_EMPTY)));
    }
}
