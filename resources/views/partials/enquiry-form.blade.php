{{-- Enquiry form for the homepage (short) and the contact page (full). $serviceGroups comes from AppServiceProvider. --}}
@php
    $full ??= false;
    $selectedService ??= null;
@endphp

<x-form-status />

<form action="{{ route('contact.submit') }}" method="POST" @if ($full) enctype="multipart/form-data" @endif
      x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false" class="space-y-5">
    @csrf
    <x-form.guard />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form.input name="name" label="Full name" required autocomplete="name" maxlength="255" />
        <x-form.input name="email" label="Email address" type="email" required autocomplete="email" maxlength="255" />
        <x-form.input name="phone" label="Phone number" type="tel" autocomplete="tel" maxlength="20" />

        @if ($full)
            <x-form.input name="company" label="Business name" autocomplete="organization" maxlength="255" />
        @endif

        <x-form.select name="project_type" label="Service">
            <option value="">Not sure yet</option>
            @foreach ($serviceGroups as $group)
                <optgroup label="{{ $group->name }}">
                    @foreach ($group->services as $service)
                        <option value="{{ $service->title }}" @selected(old('project_type', $selectedService) === $service->title)>{{ $service->title }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </x-form.select>

        @if ($full)
            <x-form.select name="budget" label="Budget">
                <option value="">Select a range</option>
                @foreach (['Under ₹25,000', '₹25k–₹50k', '₹50k–₹1L', '₹1L+'] as $budget)
                    <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                @endforeach
            </x-form.select>
            <x-form.select name="timeline" label="Timeline">
                <option value="">Select a timeline</option>
                @foreach (['ASAP', '1 Month', '2–3 Months', 'Flexible'] as $timeline)
                    <option value="{{ $timeline }}" @selected(old('timeline') === $timeline)>{{ $timeline }}</option>
                @endforeach
            </x-form.select>
        @endif
    </div>

    <x-form.textarea name="message" label="What do you need?" required maxlength="5000" placeholder="Your goals, what you use today and what you would like to change" />

    @if ($full)
        <x-form.input name="file" label="Attach a file" type="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" help="PDF, Word, PNG or JPG, up to 10 MB" />
    @endif

    <x-form.privacy-note />

    <x-button type="submit" class="w-full sm:w-auto" ::disabled="sending"><span x-text="sending ? 'Sending…' : 'Send enquiry'">Send enquiry</span></x-button>
</form>
