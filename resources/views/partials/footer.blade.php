<footer class="border-t border-slate-200 bg-slate-50">
    <div class="container-site grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-12 lg:py-16">
        <div class="sm:col-span-2 lg:col-span-4">
            <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home" class="inline-block rounded-lg"><x-application-logo tagline /></a>
            <p class="mt-5 max-w-sm leading-relaxed text-slate-600">Websites, mobile apps, custom software, SEO and digital marketing.</p>
            @if (config('company.social'))
                <ul class="-ml-3 mt-4 flex flex-wrap">
                    @foreach (config('company.social') as $network => $profileUrl)
                        <li>
                            <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ \App\Models\TeamMember::NETWORKS[$network] ?? ucfirst($network) }}" class="flex h-11 w-11 items-center justify-center rounded-lg text-slate-600 hover:text-primary">
                                <x-social-icon :$network class="h-5 w-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-labelledby="footer-services" class="lg:col-span-3">
            <h2 id="footer-services" class="font-semibold text-dark">Services</h2>
            <ul class="mt-3 text-slate-600">
                @foreach ($serviceGroups as $group)
                    <li><a href="{{ route('services.index') }}#{{ $group->slug }}" class="inline-block py-1.5 hover:text-primary">{{ $group->name }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-labelledby="footer-company" class="lg:col-span-2">
            <h2 id="footer-company" class="font-semibold text-dark">Company</h2>
            <ul class="mt-3 text-slate-600">
                @foreach (['about' => 'About', 'team' => 'Team', 'portfolio' => 'Work', 'testimonials.index' => 'Client reviews', 'blog.index' => 'Blog', 'estimator' => 'Cost estimator'] as $route => $label)
                    <li><a href="{{ route($route) }}" class="inline-block py-1.5 hover:text-primary">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="lg:col-span-3">
            <h2 class="font-semibold text-dark">Contact</h2>
            <ul class="mt-3 text-slate-600">
                <li><a href="{{ config('company.phone_url') }}" class="inline-block py-1.5 hover:text-primary">{{ config('company.phone') }}</a></li>
                <li><a href="{{ config('company.email_url') }}" class="inline-block break-all py-1.5 hover:text-primary">{{ config('company.email') }}</a></li>
                <li><a href="{{ config('company.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-block py-1.5 hover:text-primary">WhatsApp</a></li>
                <li class="py-1.5">{{ config('company.address.locality') }}, {{ config('company.address.country') }}</li>
            </ul>
        </div>
    </div>

    {{-- The right padding on phones keeps the links clear of the WhatsApp button. --}}
    <div class="border-t border-slate-200">
        <div class="container-site flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-5 pr-24 text-sm text-slate-600">
            <p>&copy; {{ date('Y') }} {{ config('company.name') }}. All rights reserved.</p>
            <div class="flex flex-wrap gap-x-6 gap-y-1">
                <a href="{{ route('privacy') }}" class="py-1.5 hover:text-primary">Privacy policy</a>
                <a href="{{ route('terms') }}" class="py-1.5 hover:text-primary">Terms of use</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="py-1.5 hover:text-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="py-1.5 hover:text-primary" rel="nofollow">Staff login</a>
                @endauth
            </div>
        </div>
    </div>
</footer>
