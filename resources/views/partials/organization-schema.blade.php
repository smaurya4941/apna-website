@php
    $organization = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => config('company.name'),
        'url' => url('/'),
        'logo' => asset('logo.png'),
        'description' => config('company.description'),
        'email' => config('company.email'),
        'telephone' => config('company.phone'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => config('company.address.locality'),
            'addressCountry' => config('company.address.country_code'),
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'telephone' => config('company.phone'),
            'email' => config('company.email'),
            'url' => route('contact'),
        ],
        'sameAs' => array_values(config('company.social')),
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
