@extends('emails.layout')

@section('title', 'Thank you for contacting us')
@section('preview', 'We have your enquiry and usually reply within 24 hours.')

@section('content')
    <p style="margin:0 0 16px;">Hello{{ $firstName ? " {$firstName}" : '' }},</p>
    <p style="margin:0 0 16px;">We have received your enquiry{{ $service ? " about {$service}" : '' }}. One of us will read it and get back to you, usually within 24 hours.</p>
    <p style="margin:0 0 16px;">Would you like to add something? Reply to this email. If it is urgent, call us at <a href="{{ config('company.phone_url') }}" style="color:#2563eb;">{{ config('company.phone') }}</a> or write to us on <a href="{{ config('company.whatsapp_url') }}" style="color:#2563eb;">WhatsApp</a>.</p>
    <p style="margin:0;">The {{ config('company.name') }} team</p>
    <p style="margin:24px 0 0;font-size:13px;color:#64748b;">You did not contact us? Then somebody entered your address by mistake, and you can ignore this email.</p>
@endsection
