@php
    $details = [
        ['phone', 'Phone', config('company.phone'), config('company.phone_url')],
        ['whatsapp', 'WhatsApp', config('company.whatsapp'), config('company.whatsapp_url')],
        ['mail', 'Email', config('company.email'), config('company.email_url')],
        ['pin', 'Location', config('company.address.locality').', '.config('company.address.country'), null],
        ['clock', 'Response time', 'We usually reply within 24 hours', null],
    ];
@endphp

<dl class="space-y-5">
    @foreach ($details as [$icon, $label, $value, $url])
        <div class="flex gap-4">
            <x-icon :name="$icon" class="mt-0.5 h-6 w-6 text-primary" />
            <div class="min-w-0">
                <dt class="text-sm text-slate-600">{{ $label }}</dt>
                <dd class="break-words font-semibold text-dark">
                    @if ($url)
                        <a href="{{ $url }}" @if ($icon === 'whatsapp') target="_blank" rel="noopener noreferrer" @endif class="underline-offset-4 hover:text-primary hover:underline">{{ $value }}</a>
                    @else
                        {{ $value }}
                    @endif
                </dd>
            </div>
        </div>
    @endforeach
</dl>
