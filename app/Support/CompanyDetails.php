<?php

namespace App\Support;

class CompanyDetails
{
    /**
     * Add the link versions of the contact details.
     *
     * @param  array<string, mixed>  $details
     * @return array<string, mixed>
     */
    public static function withLinks(array $details): array
    {
        $digits = fn (string $number): string => preg_replace('/\D+/', '', $number);

        return [
            ...$details,
            'email_url' => 'mailto:'.$details['email'],
            'phone_url' => 'tel:+'.$digits($details['phone']),
            'whatsapp_url' => 'https://wa.me/'.$digits($details['whatsapp']),
            'social' => array_filter($details['social']),
        ];
    }
}
