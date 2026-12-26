@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')
    <x-admin.header title="FAQs" text="General questions appear on the homepage. Questions for a service appear on that service's page.">
        <a href="{{ route('admin.faqs.create') }}" class="admin-button">Add question</a>
    </x-admin.header>

    @forelse ($groups as $group => $faqs)
        <section class="mb-6">
            <h2 class="mb-3 text-lg font-semibold text-gray-900">{{ $group }}</h2>
            <x-admin.sortable :url="route('admin.faqs.reorder')">
                @foreach ($faqs as $faq)
                    <x-admin.sortable-row
                        :id="$faq->id"
                        :title="$faq->question"
                        :published="$faq->is_published"
                        :edit="route('admin.faqs.edit', $faq)"
                        :publish="route('admin.faqs.publish', $faq)"
                        :destroy="route('admin.faqs.destroy', $faq)"
                        confirm="Delete this question?"
                    >{{ Str::limit($faq->answer, 120) }}</x-admin.sortable-row>
                @endforeach
            </x-admin.sortable>
        </section>
    @empty
        <x-admin.empty>No questions yet.</x-admin.empty>
    @endforelse
@endsection
