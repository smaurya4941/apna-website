{!! $assignedBy !!} assigned the enquiry from {!! $lead->name !!} to you.

@foreach (['Status' => $lead->status, 'Priority' => $lead->priority] + $lead->summary() as $label => $value)
{{ $label }}: {!! $value !!}
@endforeach

Open the lead: {!! route('admin.leads.show', $lead) !!}
