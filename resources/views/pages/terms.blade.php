@extends('layouts.app')

@section('title', 'Terms of Use')
@section('meta_description', 'The terms for using the ' . config('company.name') . ' website, and how estimates, quotes, payment and ownership of project work are handled.')

{{-- Must agree with the FAQs and service pages. Change the date together with the text. --}}
@section('content')
<x-legal-page title="Terms of Use" intro="The rules for using this website, and the basics of how we work with clients." updated="2026-12-28">
    <p>This website is run by {{ config('company.name') }}, a software team in {{ config('company.address.locality') }}, {{ config('company.address.country') }}. In these terms, "we" means {{ config('company.name') }}. By using this website, you accept these terms.</p>

    <h2>Using this website</h2>
    <p>You may read, share and link to our pages. Please do not:</p>
    <ul>
        <li>Send false details, advertising or harmful files through our forms</li>
        <li>Try to enter the admin area, get around our security or overload the website</li>
        <li>Copy our pages, design or project descriptions and present them as your own</li>
    </ul>

    <h2>Information on this website</h2>
    <p>We try to keep everything here correct and up to date, but we cannot promise that it always is. Blog articles give general information and are not advice for your particular case.</p>

    <h2>Estimates and quotes</h2>
    <p>Prices and timelines on this website, including those from the <a href="{{ route('estimator') }}">cost estimator</a>, are rough guides and not binding offers. Sending an enquiry does not commit you or us to anything. A project starts only after we both agree in writing on the work, price and timeline.</p>

    <h2>Project work</h2>
    <p>Each project has its own written agreement or accepted quote. It sets out what is included, the payments, cancellation and any refund, and support after launch. If it differs from this page, the agreement applies. Unless we agree otherwise:</p>
    <ul>
        <li><strong>Changes.</strong> Work that was not part of the agreement is quoted separately before we start it</li>
        <li><strong>Your part.</strong> You give us the content, access and feedback we need in time. Delays can move the delivery date</li>
        <li><strong>Your content.</strong> You have the right to use the text, pictures, logos and data you give us</li>
        <li><strong>Ownership.</strong> Once the final invoice is paid, you own the source code and the rights to the work we made for you. Open-source software and other third-party parts keep their own licences</li>
        <li><strong>Other costs.</strong> Domains, hosting, advertising budgets, paid plugins and similar services are not part of our fee</li>
    </ul>

    <h2>Search and advertising results</h2>
    <p>Search engines and advertising platforms decide their own rankings and prices. We cannot guarantee a position on Google, or a number of visitors, enquiries or sales.</p>

    <h2>Other websites and services</h2>
    <p>This website links to services such as WhatsApp and to client websites. We do not control them and are not responsible for their content.</p>

    <h2>Our responsibility</h2>
    <p>This website is free to use and provided as it is. As far as the law allows, we are not liable for losses caused by using it, by relying on its general information or by times when it is not available. Nothing in these terms limits rights or responsibility that the law does not allow us to limit. Responsibility for project work is set out in the agreement for that project.</p>

    <h2>Your details</h2>
    <p>Our <a href="{{ route('privacy') }}">privacy policy</a> explains what we collect and how we use it.</p>

    <h2>Law and changes</h2>
    <p>The laws of India apply to these terms. We may update them, and the version on this page is the one that applies to your use of the website. A change here does not alter a project agreement we already have with you.</p>

    <h2>Contact</h2>
    <p>Questions about these terms? Write to <a href="{{ config('company.email_url') }}">{{ config('company.email') }}</a> or call <a href="{{ config('company.phone_url') }}">{{ config('company.phone') }}</a>.</p>
</x-legal-page>
@endsection
