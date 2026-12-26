<?php

/*
|--------------------------------------------------------------------------
| Company details
|--------------------------------------------------------------------------
|
| The single source for the company name and contact details shown on the
| website and in the admin panel. The name follows APP_NAME, so a rename
| only needs that one setting. Views must read these values and never
| hard-code them.
|
*/

$phone = env('COMPANY_PHONE', '+91 93050 32850');
$whatsapp = env('COMPANY_WHATSAPP', $phone);
$email = env('COMPANY_EMAIL', 'smaurya4941@gmail.com');

$digits = static fn (string $number): string => preg_replace('/\D+/', '', $number);

return [
    'name' => env('APP_NAME', 'Apna Developer'),
    'tagline' => env('COMPANY_TAGLINE', 'Think Smart. Build Beyond.'),
    'description' => 'We design and build websites, web applications and mobile apps, and help businesses grow with SEO.',

    'email' => $email,
    'email_url' => 'mailto:'.$email,
    'phone' => $phone,
    'phone_url' => 'tel:+'.$digits($phone),
    'whatsapp' => $whatsapp,
    'whatsapp_url' => 'https://wa.me/'.$digits($whatsapp),

    'address' => [
        'locality' => env('COMPANY_LOCALITY', 'Sector 62, Noida'),
        'country' => env('COMPANY_COUNTRY', 'India'),
        'country_code' => env('COMPANY_COUNTRY_CODE', 'IN'),
    ],

    // Full profile URLs, for example 'linkedin' => 'https://www.linkedin.com/company/...'.
    // Empty entries are not shown.
    'social' => array_filter([
        'linkedin' => env('COMPANY_LINKEDIN'),
        'instagram' => env('COMPANY_INSTAGRAM'),
        'facebook' => env('COMPANY_FACEBOOK'),
        'github' => env('COMPANY_GITHUB'),
    ]),
];
