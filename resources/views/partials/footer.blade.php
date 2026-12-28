<footer class="on-primary bg-navy-lines text-white">
    <div class="container-site grid gap-10 pb-14 pt-16 sm:grid-cols-2 lg:grid-cols-12 lg:pb-20 lg:pt-[100px]">
        <div class="sm:col-span-2 lg:col-span-4">
            <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home" class="inline-block rounded-lg"><x-application-logo inverse tagline /></a>
            <p class="mt-7 max-w-sm leading-relaxed">Websites, mobile apps, custom software, SEO and digital marketing.</p>
            <x-social-links circle="h-11 w-11 border-white/30 text-white" class="mt-7 gap-2.5" />
        </div>

        <nav aria-labelledby="footer-services" class="lg:col-span-3">
            <h2 id="footer-services" class="text-2xl font-medium">Services</h2>
            <span class="mt-3 flex gap-[3px]" aria-hidden="true"><span class="h-0.5 w-10 rounded bg-accent"></span><span class="h-0.5 w-2.5 rounded bg-accent"></span><span class="h-0.5 w-1.5 rounded bg-accent"></span></span>
            <ul class="mt-5 text-lg">
                @foreach ($serviceGroups as $group)
                    <li><a href="{{ route('services.index') }}#{{ $group->slug }}" class="inline-block py-1.5 transition-colors hover:text-accent">{{ $group->name }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-labelledby="footer-company" class="lg:col-span-2">
            <h2 id="footer-company" class="text-2xl font-medium">Company</h2>
            <span class="mt-3 flex gap-[3px]" aria-hidden="true"><span class="h-0.5 w-10 rounded bg-accent"></span><span class="h-0.5 w-2.5 rounded bg-accent"></span><span class="h-0.5 w-1.5 rounded bg-accent"></span></span>
            <ul class="mt-5 text-lg">
                @foreach (['about' => 'About', 'team' => 'Team', 'portfolio' => 'Work', 'testimonials.index' => 'Client reviews', 'blog.index' => 'Blog', 'estimator' => 'Cost estimator'] as $route => $label)
                    <li><a href="{{ route($route) }}" class="inline-block py-1.5 transition-colors hover:text-accent">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="lg:col-span-3">
            <h2 class="text-2xl font-medium">Contact</h2>
            <span class="mt-3 flex gap-[3px]" aria-hidden="true"><span class="h-0.5 w-10 rounded bg-accent"></span><span class="h-0.5 w-2.5 rounded bg-accent"></span><span class="h-0.5 w-1.5 rounded bg-accent"></span></span>
            <ul class="mt-5 space-y-2 text-lg">
                @foreach ([
                    ['pin', config('company.address.locality').', '.config('company.address.country'), null],
                    ['mail', config('company.email'), config('company.email_url')],
                    ['phone', config('company.phone'), config('company.phone_url')],
                    ['whatsapp', 'WhatsApp', config('company.whatsapp_url')],
                ] as [$icon, $text, $url])
                    <li class="flex items-start gap-2.5 py-1">
                        <span class="mt-0.5 flex h-[25px] w-[25px] shrink-0 items-center justify-center rounded-full bg-white text-primary"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                        @if ($url)
                            <a href="{{ $url }}" @if ($icon === 'whatsapp') target="_blank" rel="noopener noreferrer" @endif class="min-w-0 break-words transition-colors [overflow-wrap:anywhere] hover:text-accent">{{ $text }}</a>
                        @else
                            {{ $text }}
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- The right padding on phones keeps the links clear of the WhatsApp button. --}}
    <div class="container-site">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 border-t border-white/10 py-6 pr-20 xl:pr-16">
            <p>&copy; {{ date('Y') }} <span class="text-accent">{{ config('company.name') }}</span>. All rights reserved.</p>
            <div class="flex flex-wrap gap-x-6 gap-y-1">
                <a href="{{ route('privacy') }}" class="py-1.5 transition-colors hover:text-accent">Privacy policy</a>
                <a href="{{ route('terms') }}" class="py-1.5 transition-colors hover:text-accent">Terms of use</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="py-1.5 transition-colors hover:text-accent">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="py-1.5 transition-colors hover:text-accent" rel="nofollow">Staff login</a>
                @endauth
            </div>
        </div>
    </div>
</footer>
