@extends('layouts.admin')

@section('title', $service->exists ? 'Edit '.$service->title : 'Add service')

@section('content')
    <x-admin.header :title="$service->exists ? 'Edit '.$service->title : 'Add service'" :back="route('admin.services.index')" back-label="Back to services" />

    <x-admin.form :action="$service->exists ? route('admin.services.update', $service) : route('admin.services.store')" :method="$service->exists ? 'PUT' : 'POST'" :cancel="route('admin.services.index')">
        <x-admin.card title="Content">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="title" label="Title" :value="$service->title" required maxlength="150" />
                <x-admin.select name="service_category_id" label="Category" :value="$service->service_category_id" :options="$categories" placeholder="Choose a category" required />
            </div>
            <x-admin.input name="slug" label="Page address" :value="$service->slug" maxlength="150" :hint="url('/services').'/… Leave empty to make it from the title. After a change, the old address redirects to the new one.'" />
            <x-admin.textarea name="summary" label="Summary" :value="$service->summary" rows="3" required maxlength="500" hint="Used on the Services page and in Google when the fields below are empty." />
            <x-admin.repeater name="benefits" label="Key benefits" :rows="$service->benefits" add="Add benefit" placeholder="For example: Faster loading pages" hint="Short bullet points on the cards and at the top of the page. Three work best." />
        </x-admin.card>

        <x-admin.card title="Service page" text="Empty parts are left out of the page. Questions are added under FAQs, and related work in each project.">
            <x-admin.input name="headline" label="Main heading" :value="$service->headline" maxlength="120" hint="Leave empty to use the title. Include the words customers search for." />
            <x-admin.textarea name="intro" label="Introduction" :value="$service->intro" rows="3" maxlength="600" hint="Shown under the heading. Leave empty to use the summary." />
            <x-admin.repeater name="features" label="What we do" :rows="$service->features" :fields="['title' => 'Title', 'text' => 'Short description']" add="Add item" />
            <x-admin.textarea name="body" label="More text" :value="$service->body" rows="6" maxlength="20000" hint="Optional plain text below “What we do”. Line breaks are kept." />
            <x-admin.repeater name="process" label="How we work" :rows="$service->process" :fields="['title' => 'Step', 'text' => 'Short description']" :max="6" add="Add step" :hint="'Leave empty to show our standard steps: '.implode(', ', array_column(\App\Models\Service::STANDARD_PROCESS, 'title')).'.'" />
        </x-admin.card>

        <x-admin.card title="Google listing" text="Optional. The title and summary are used when these are empty.">
            <x-admin.input name="meta_title" label="Search title" :value="$service->meta_title" maxlength="70" />
            <x-admin.textarea name="meta_description" label="Search description" :value="$service->meta_description" rows="2" maxlength="170" />
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Visibility">
                <x-admin.toggle name="is_published" label="Show on the website" :checked="$service->is_published" />
                <x-admin.toggle name="is_featured" label="Show on the homepage" :checked="$service->is_featured" />
            </x-admin.card>
            <x-admin.card title="Estimator" text="Leave both empty for services that need a quote.">
                <x-admin.input type="number" name="base_price" label="Starting price (₹)" :value="$service->base_price" min="1" />
                <x-admin.input type="number" name="base_weeks" label="Typical duration (weeks)" :value="$service->base_weeks" min="1" max="200" />
            </x-admin.card>
            <x-admin.card title="Icon">
                <x-admin.field id="icon" label="Choose an icon" error="icon" group>
                    <div class="grid grid-cols-4 gap-2">
                        @if ($service->icon && ! $currentIcon)
                            @php $choices = ['' => ['label' => 'Current icon', 'svg' => $service->icon], ...$icons]; @endphp
                        @endif
                        @foreach ($choices ?? $icons as $key => $icon)
                            <label class="cursor-pointer" title="{{ $icon['label'] }}">
                                <input type="radio" name="icon" value="{{ $key }}" class="peer sr-only" @checked((string) old('icon', $currentIcon) === (string) $key)>
                                <span class="flex h-12 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">
                                    {{-- Fixed icons from App\Support\ServiceIcons or the first content, never user input. --}}
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $icon['svg'] !!}</svg>
                                </span>
                                <span class="sr-only">{{ $icon['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </x-admin.field>
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
