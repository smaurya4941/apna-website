@extends('emails.layout')

@section('title', 'A lead was assigned to you')
@section('preview', $lead->name)

@section('content')
    <p style="margin:0 0 16px;">{{ $assignedBy }} assigned the enquiry from <strong>{{ $lead->name }}</strong> to you.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;">
        @foreach (['Status' => $lead->status, 'Priority' => $lead->priority] + $lead->summary() as $label => $value)
            <tr>
                <td style="padding:6px 16px 6px 0;color:#64748b;vertical-align:top;white-space:nowrap;">{{ $label }}</td>
                <td style="padding:6px 0;color:#0f172a;font-weight:600;word-break:break-word;">{{ $value }}</td>
            </tr>
        @endforeach
    </table>
    @include('emails.button', ['url' => route('admin.leads.show', $lead), 'text' => 'Open the lead'])
@endsection
