@extends('layouts.admin')

@section('title', 'Company settings')

@section('content')
    <x-admin.header title="Company settings" text="Used across the whole website: header, footer, contact page, page titles and Google data." />

    <x-admin.form :action="route('admin.settings.update')" method="PUT" :cancel="route('dashboard')" submit="Save settings">
        <x-admin.card title="Company">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Company name" :value="config('company.name')" required maxlength="60" />
                <x-admin.input name="tagline" label="Tagline" :value="config('company.tagline')" required maxlength="100" />
            </div>
            <x-admin.textarea name="description" label="Description" :value="config('company.description')" rows="3" required maxlength="170" hint="One or two sentences for Google and link previews, up to 170 characters." />
        </x-admin.card>

        <x-admin.card title="Contact">
            <x-admin.input type="email" name="email" label="Email" :value="config('company.email')" required maxlength="255" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input type="tel" name="phone" label="Phone" :value="config('company.phone')" required maxlength="20" hint="With country code: +91 …" />
                <x-admin.input type="tel" name="whatsapp" label="WhatsApp" :value="config('company.whatsapp')" required maxlength="20" hint="With country code: +91 …" />
            </div>
            <div class="grid gap-5 sm:grid-cols-4">
                <x-admin.input name="address[locality]" label="Area and city" :value="config('company.address.locality')" required maxlength="150" wrapper="sm:col-span-2" />
                <x-admin.input name="address[country]" label="Country" :value="config('company.address.country')" required maxlength="60" />
                <x-admin.input name="address[country_code]" label="Country code" :value="config('company.address.country_code')" required maxlength="2" />
            </div>
        </x-admin.card>

        <x-admin.card title="New enquiries">
            <x-admin.input name="lead_emails" label="Who gets an email" :value="config('company.lead_emails')" maxlength="1000" :placeholder="config('company.email')" hint="One or more addresses, separated by commas. Leave empty to use the company email. The customer gets a confirmation automatically." />
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Social profiles" text="Full addresses. The footer always shows Facebook, X, LinkedIn and YouTube, and an icon opens your page once its address is saved. Instagram and GitHub appear only when filled in.">
                @foreach (['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'github' => 'GitHub', 'x' => 'X (Twitter)', 'youtube' => 'YouTube'] as $network => $label)
                    <x-admin.input type="url" name="social[{{ $network }}]" :$label :value="config('company.social.'.$network)" placeholder="https://" maxlength="255" />
                @endforeach
            </x-admin.card>
            <x-admin.card title="Link previews">
                <x-admin.image name="share_image" label="Standard picture" :url="\App\Support\Seo::image()['url']" hint="Shown when a page without its own picture is shared on WhatsApp, LinkedIn or Facebook. Cut to 1200 × 630. JPG, PNG or WebP, up to 5 MB." />
                @if (config('company.share_image'))
                    <x-admin.toggle name="remove_share_image" label="Remove this picture" hint="The default picture is used instead." />
                @endif
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>

    <x-admin.card title="Email and automatic tasks" text="Whether the website can tell you about new enquiries." class="mt-6">
        <dl class="grid gap-5 text-sm sm:grid-cols-3">
            <div>
                <dt class="mb-1.5 text-gray-500">Email</dt>
                <dd>
                    <x-admin.badge :color="$mailProblem ? 'red' : 'green'">{{ $mailProblem ? 'Not working' : 'Connected' }}</x-admin.badge>
                    <p class="mt-1.5 text-gray-700">{{ $mailProblem ? $mailProblem.' The setup is described in deploy/README.md.' : 'Alerts go to '.implode(', ', $teamAddresses).'.' }}</p>
                </dd>
            </div>
            <div>
                <dt class="mb-1.5 text-gray-500">Automatic tasks</dt>
                <dd>
                    @php $tasksRun = $tasksLastRan?->isAfter(now()->subMinutes(5)); @endphp
                    <x-admin.badge :color="$tasksRun ? 'green' : 'amber'">{{ $tasksRun ? 'Running' : 'Not running' }}</x-admin.badge>
                    <p class="mt-1.5 text-gray-700">{{ $tasksLastRan ? 'Last run '.$tasksLastRan->diffForHumans().'.' : 'They have never run.' }} They send failed emails again and publish scheduled posts.{{ $tasksRun ? '' : ' Add the cron job from deploy/README.md.' }}</p>
                </dd>
            </div>
            <div>
                <dt class="mb-1.5 text-gray-500">Alerts not sent</dt>
                <dd>
                    <x-admin.badge :color="$unsentAlerts ? 'red' : 'green'">{{ $unsentAlerts }}</x-admin.badge>
                    <p class="mt-1.5 text-gray-700">{{ $unsentAlerts ? 'You did not get an email about these enquiries. They are in the lead list.' : 'No alert is waiting or has failed.' }}</p>
                </dd>
            </div>
        </dl>
        <form action="{{ route('admin.settings.test-email') }}" method="POST">
            @csrf
            <button type="submit" class="admin-button-light">Send a test email</button>
        </form>
    </x-admin.card>
@endsection
