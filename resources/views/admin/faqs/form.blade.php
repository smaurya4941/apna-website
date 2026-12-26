@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit question' : 'Add question')

@section('content')
    <x-admin.header :title="$faq->exists ? 'Edit question' : 'Add question'" :back="route('admin.faqs.index')" back-label="Back to FAQs" />

    <x-admin.form :action="$faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store')" :method="$faq->exists ? 'PUT' : 'POST'" :cancel="route('admin.faqs.index')">
        <x-admin.card>
            <x-admin.input name="question" label="Question" :value="$faq->question" required maxlength="255" />
            <x-admin.textarea name="answer" label="Answer" :value="$faq->answer" rows="6" required maxlength="3000" />
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Where it appears">
                <x-admin.select name="service_id" label="Page" :value="$faq->service_id" :options="$services" placeholder="Homepage (general question)" />
                <x-admin.toggle name="is_published" label="Show on the website" :checked="$faq->is_published" />
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
