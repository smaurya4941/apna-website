{{--
    Enquiry form. The homepage and About page use the short one with labels. The contact page uses "full":
    names inside the fields, and budget, timeline and file behind one line. $serviceGroups comes from AppServiceProvider.
--}}
@php
    $full ??= false;
    $selectedService ??= null;
    $moreFields = ['budget', 'timeline', 'file'];
    $moreOpen = $errors->hasAny($moreFields) || old('budget') || old('timeline');
@endphp

<x-form-status />

<form action="{{ route('contact.submit') }}" method="POST" @if ($full) enctype="multipart/form-data" @endif
      x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false" class="space-y-5">
    @csrf
    <x-form.guard />

    <div class="grid gap-5 sm:grid-cols-2">
        <div @class(['sm:col-span-2' => $full])><x-form.input name="name" label="Full name" required autocomplete="name" maxlength="255" :bare="$full" /></div>
        <div @class(['sm:col-span-2' => $full])><x-form.input name="email" label="Email address" type="email" required autocomplete="email" maxlength="255" :bare="$full" /></div>
        <x-form.input name="phone" label="Phone number" type="tel" autocomplete="tel" maxlength="20" :bare="$full" />

        @if ($full)
            <x-form.input name="company" label="Company name" autocomplete="organization" maxlength="255" bare />
        @endif

        <div @class(['sm:col-span-2' => $full])>
            <x-form.select name="project_type" label="Service" :bare="$full">
                <option value="">{{ $full ? 'Which service do you need?' : 'Not sure yet' }}</option>
                @foreach ($serviceGroups as $group)
                    <optgroup label="{{ $group->name }}">
                        @foreach ($group->services as $service)
                            <option value="{{ $service->title }}" @selected(old('project_type', $selectedService) === $service->title)>{{ $service->title }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </x-form.select>
        </div>
    </div>

    @if ($full)
        <x-form.textarea name="message" label="Write your message here" required maxlength="5000" bare />

        <details{{ $moreOpen ? ' open' : '' }} class="group">
            <summary class="flex min-h-[2.75rem] cursor-pointer list-none items-center gap-2 font-semibold text-primary [&::-webkit-details-marker]:hidden">
                <x-icon name="chevron-down" class="h-4 w-4 transition-transform group-open:rotate-180" />Add a budget, timeline or file
            </summary>
            <div class="mt-3 grid gap-5 sm:grid-cols-2">
                <x-form.select name="budget" label="Budget" bare>
                    <option value="">Budget</option>
                    @foreach (['Under ₹25,000', '₹25k–₹50k', '₹50k–₹1L', '₹1L+'] as $budget)
                        <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                    @endforeach
                </x-form.select>
                <x-form.select name="timeline" label="Timeline" bare>
                    <option value="">Timeline</option>
                    @foreach (['ASAP', '1 Month', '2–3 Months', 'Flexible'] as $timeline)
                        <option value="{{ $timeline }}" @selected(old('timeline') === $timeline)>{{ $timeline }}</option>
                    @endforeach
                </x-form.select>
                <div class="min-w-0 sm:col-span-2">
                    <x-form.input name="file" label="Attach a file" type="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" help="PDF, Word, PNG or JPG, up to 10 MB" />
                </div>
            </div>
        </details>
    @else
        <x-form.textarea name="message" label="What do you need?" required maxlength="5000" placeholder="Your goals, what you use today and what you would like to change" />
    @endif

    <x-form.privacy-note />

    <x-button type="submit" class="w-full sm:w-auto" ::disabled="sending">
        <span x-text="sending ? 'Sending…' : '{{ $full ? 'Send a Request' : 'Send enquiry' }}'">{{ $full ? 'Send a Request' : 'Send enquiry' }}</span>
        @if ($full)<x-icon name="arrow-right" class="btn-arrow" />@endif
    </x-button>
</form>
