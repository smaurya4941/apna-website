@extends('emails.layout')

@section('title', 'New enquiry from '.$lead->name)
@section('preview', Str::limit(Str::squish($lead->message), 120))
@section('footer', 'Reply to this email to answer the customer directly.')

@section('content')
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;">
        @foreach ($lead->summary() as $label => $value)
            <tr>
                <td style="padding:6px 16px 6px 0;color:#64748b;vertical-align:top;white-space:nowrap;">{{ $label }}</td>
                <td style="padding:6px 0;color:#0f172a;font-weight:600;word-break:break-word;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>
    <div style="margin:20px 0 0;padding:16px;border-radius:8px;background:#f8fafc;color:#0f172a;word-break:break-word;">{!! nl2br(e($lead->message)) !!}</div>
    @include('emails.button', ['url' => route('admin.leads.show', $lead), 'text' => 'Open in the admin panel'])
@endsection
