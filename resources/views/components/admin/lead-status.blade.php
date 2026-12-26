@props(['status'])

<x-admin.badge :color="['New' => 'blue', 'Contacted' => 'blue', 'Discovery Scheduled' => 'amber', 'Proposal Sent' => 'purple', 'Negotiation' => 'amber', 'Won' => 'green', 'Lost' => 'red'][$status] ?? 'gray'">{{ $status }}</x-admin.badge>
