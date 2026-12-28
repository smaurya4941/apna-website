<?php

use App\Support\CompanyDetails;

/*
|--------------------------------------------------------------------------
| Company details
|--------------------------------------------------------------------------
|
| Defaults for the company name and contact details shown on the website
| and in the admin panel. A row in the "settings" table with the same key
| (for example "name" or "social.linkedin") replaces the value here.
| Views must read config('company.*') and never hard-code these values.
|
*/

return CompanyDetails::withLinks([
    'name' => env('APP_NAME', 'Apna Developer'),
    // The name drawn in the logo files. With another company name, the website shows the symbol and the name as text.
    'logo_name' => 'Apna Developer',
    'tagline' => env('COMPANY_TAGLINE', 'Think Smart. Build Beyond.'),
    'description' => 'We design and build websites, web applications and mobile apps, and help businesses grow with SEO and digital marketing.',

    'email' => env('COMPANY_EMAIL', 'smaurya4941@gmail.com'),
    'phone' => env('COMPANY_PHONE', '+91 93050 32850'),
    'whatsapp' => env('COMPANY_WHATSAPP', env('COMPANY_PHONE', '+91 93050 32850')),

    'address' => [
        'locality' => env('COMPANY_LOCALITY', 'Sector 62, Noida'),
        'country' => env('COMPANY_COUNTRY', 'India'),
        'country_code' => env('COMPANY_COUNTRY_CODE', 'IN'),
    ],

    // Picture for link previews. Empty means App\Support\Seo::DEFAULT_IMAGE.
    'share_image' => null,

    // Who gets an email for each new enquiry, separated by commas. Empty: the company email above.
    'lead_emails' => null,

    // Full profile URLs. The footer always shows Facebook, X, LinkedIn and YouTube icons; they become links once set here.
    'social' => [
        'linkedin' => env('COMPANY_LINKEDIN'),
        'instagram' => env('COMPANY_INSTAGRAM'),
        'facebook' => env('COMPANY_FACEBOOK'),
        'github' => env('COMPANY_GITHUB'),
        'x' => env('COMPANY_X'),
        'youtube' => env('COMPANY_YOUTUBE'),
    ],
]);
