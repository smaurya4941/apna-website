@extends('layouts.app')

@section('title', 'Privacy Policy')
@section('meta_description', 'What personal details ' . config('company.name') . ' collects on this website, why we need them, who can see them and how to have them deleted.')

{{-- Describes what the code does. Change the text and the date when a form, cookie, analytics tool or storage time changes. --}}
@section('content')
<x-legal-page title="Privacy Policy" intro="What we collect on this website, why we need it and what you can ask us to do with it." updated="2026-12-28">
    <p>This website is run by {{ config('company.name') }}, a software team in {{ config('company.address.locality') }}, {{ config('company.address.country') }}. In this policy, "we" means {{ config('company.name') }}. For any question about your details, write to <a href="{{ config('company.email_url') }}">{{ config('company.email') }}</a>.</p>

    <h2>What we collect</h2>
    <h3>Details you send us</h3>
    <p>When you send an enquiry, we receive what you fill in:</p>
    <ul>
        <li>Your name, email address and message</li>
        <li>If you choose to give them: your phone number, business name, the service you need, your budget and timeline, and a file</li>
        <li>If you use the cost estimator: your answers and the estimate</li>
    </ul>
    <p>If you call, email or message us on WhatsApp, we receive your contact details and what you tell us. Please do not send passwords, bank details or identity documents through the forms.</p>

    <h3>Details collected automatically</h3>
    <ul>
        <li>The first page you opened on this website and, if you came through one of our campaigns, its name. We save these only if you send an enquiry</li>
        <li>Your internet (IP) address, browser type and the time of your visit. We use them to run the website, limit repeated form submissions and stop attacks. Our hosting company may also keep them in its server logs</li>
    </ul>

    <h2>Why we use your details</h2>
    <ul>
        <li>To answer your enquiry, prepare a quote and discuss your project</li>
        <li>To carry out the work if you become a client</li>
        <li>To keep the website secure and block spam</li>
        <li>To see which pages and campaigns bring enquiries</li>
        <li>To meet legal duties, such as keeping accounts</li>
    </ul>
    <p>By sending an enquiry, you agree that we use your details to deal with it. You can withdraw this at any time by writing to us. We do not sell your details.</p>

    <h2>Cookies</h2>
    <p>This website sets only the cookies it needs to work. They keep your visit together and protect the forms from misuse, and they expire about two hours after your last visit. Our staff get one more cookie if they choose to stay logged in.</p>
    <p>We do not use advertising or analytics cookies. If that changes, we will update this page first.</p>

    <h2>Who can see your details</h2>
    <ul>
        <li><strong>Our team.</strong> Only team members with administrator access can open enquiries and the files sent with them</li>
        <li><strong>Companies that provide our hosting and email.</strong> They store and deliver the data for us, and their servers may be outside {{ config('company.address.country') }}</li>
        <li><strong>Authorities,</strong> when the law requires it</li>
    </ul>
    <p>Some pictures on this website load from other websites. Those websites receive your IP address when your browser loads the picture. Links to WhatsApp, social networks and client websites lead to services with their own privacy policies.</p>

    <h2>How long we keep them</h2>
    <ul>
        <li>Enquiries: for as long as we need them to answer you, do the work and keep the records the law asks for. You can ask us to delete yours earlier</li>
        <li>Messages in our spam list: deleted automatically after {{ \App\Models\Lead::SPAM_DAYS }} days, with their files</li>
    </ul>

    <h2>How we protect them</h2>
    <p>Files you send are stored privately and have no public web address. Our admin area needs a login, and login attempts are limited. No website is completely secure. If a data breach affects you, we will inform you as the law requires.</p>

    <h2>Your choices and rights</h2>
    <p>You can ask us to:</p>
    <ul>
        <li>Tell you what details we have about you and how we use them</li>
        <li>Correct or complete them</li>
        <li>Delete them, unless the law requires us to keep them</li>
        <li>Stop using them, if you no longer agree</li>
    </ul>
    <p>Write to <a href="{{ config('company.email_url') }}">{{ config('company.email') }}</a> from the address you used for your enquiry, so we can find it. We may ask a question to confirm that it is you.</p>
    <p>Please also send complaints to this address, so we can put things right. Under India's Digital Personal Data Protection Act, 2023, as its provisions come into force, you may also complain to the Data Protection Board of India and name someone to use your rights if you die or cannot act yourself.</p>

    <h2>Children</h2>
    <p>Our services are for businesses and other organisations. If you are under 18, please ask a parent or guardian to contact us for you.</p>

    <h2>Changes to this policy</h2>
    <p>When we change this policy, we publish the new version here with a new date. See also our <a href="{{ route('terms') }}">terms of use</a>.</p>
</x-legal-page>
@endsection
