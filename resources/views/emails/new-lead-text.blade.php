New enquiry from {!! $lead->name !!}

@foreach ($lead->summary() as $label => $value)
{{ $label }}: {!! $value !!}
@endforeach

{!! $lead->message !!}

Open in the admin panel: {!! route('admin.leads.show', $lead) !!}
Reply to this email to answer the customer directly.
