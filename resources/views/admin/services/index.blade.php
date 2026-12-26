@extends('layouts.admin')

@section('title', 'Services')

@section('content')
    <x-admin.header title="Services" text="Used on the Services pages, homepage, footer, contact form and estimator, in this order.">
        <a href="{{ route('admin.services.create') }}" class="admin-button">Add service</a>
    </x-admin.header>

    @if ($services->isEmpty())
        <x-admin.empty>No services yet.</x-admin.empty>
    @else
        <x-admin.sortable :url="route('admin.services.reorder')">
            @foreach ($services as $service)
                <x-admin.sortable-row
                    :id="$service->id"
                    :title="$service->title"
                    :published="$service->is_published"
                    :edit="route('admin.services.edit', $service)"
                    :publish="route('admin.services.publish', $service)"
                    :destroy="route('admin.services.destroy', $service)"
                    :view="$service->is_published ? route('services.show', $service) : null"
                    :confirm="'Delete '.$service->title.' and its questions? Leads are kept. To take it off the website for now, hide it instead.'"
                >
                    <span>{{ $service->category->name }}</span>
                    @if ($service->is_featured)
                        <x-admin.badge color="blue">Homepage</x-admin.badge>
                    @endif
                    <span>{{ $service->hasEstimate() ? 'From ₹'.number_format($service->base_price).', '.$service->base_weeks.' '.Str::plural('week', $service->base_weeks) : 'Quote only' }}</span>
                </x-admin.sortable-row>
            @endforeach
        </x-admin.sortable>
    @endif
@endsection
