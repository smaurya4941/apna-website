@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the people behind ' . config('company.name') . ' who design, build and support your website, app or software project.')

@section('content')
<section class="bg-slate-50 pb-12 pt-28 sm:pb-16 sm:pt-36">
    <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-dark sm:text-5xl">Meet Our Team</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-600">You work directly with the people who plan, build and support your project.</p>
    </div>
</section>

<section class="bg-white py-14 sm:py-20" aria-label="Team members">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($members->isEmpty())
            <p class="text-center text-lg text-slate-600">Team profiles are coming soon.</p>
        @else
            <ul class="flex flex-wrap justify-center gap-6">
                @foreach ($members as $member)
                    <li class="flex w-full flex-col items-center rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:w-64">
                        <x-avatar :url="$member->photo_url" :initials="$member->initials()" :alt="'Photo of '.$member->name" class="h-32 w-32 text-4xl" />
                        <h2 class="mt-5 text-xl font-bold text-dark">{{ $member->name }}</h2>
                        @if ($member->designation)
                            <p class="mt-1 font-medium text-primary">{{ $member->designation }}</p>
                        @endif
                        @if ($member->bio)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{!! nl2br(e($member->bio)) !!}</p>
                        @endif
                        @if ($member->social_links)
                            <ul class="mt-auto flex flex-wrap justify-center gap-2 pt-5">
                                @foreach (array_intersect_key(\App\Models\TeamMember::NETWORKS, $member->social_links) as $network => $label)
                                    <li>
                                        <a href="{{ $member->social_links[$network] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }}: {{ $label }}" class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition-colors hover:bg-primary hover:text-white">
                                            <x-social-icon :$network class="h-4 w-4" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

<section class="bg-primary py-16 text-center text-white sm:py-20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold sm:text-4xl">Have a project in mind?</h2>
        <p class="mb-8 mt-4 text-lg text-blue-100">Tell us what you need and we will suggest a clear next step.</p>
        <a href="{{ route('contact') }}" class="inline-flex rounded-full bg-white px-8 py-3.5 font-bold text-primary shadow-lg transition-colors hover:bg-slate-100">Talk to Us</a>
    </div>
</section>
@endsection
