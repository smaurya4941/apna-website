@extends('layouts.app')

@section('title', 'Get an Instant Project Estimate')
@section('meta_description', 'Estimate website, CRM or school management projects, or request a tailored quote for SEO, app development or website optimization.')

@php
    $nextSteps = [
        ['Send us your estimate', 'Your answers come with it, so you do not have to explain everything twice.'],
        ['We talk about the details', 'We usually reply within 24 hours. The first conversation is free.'],
        ['You get a final price', 'We agree on the scope and cost with you before any work starts.'],
    ];
@endphp

@section('content')
<div class="eyebrow-left">
<x-page-hero title="Cost Estimator" image="page-estimator.webp" />

{{-- The questions and the price calculation are in resources/js/estimator.js. --}}
<section id="estimate" aria-labelledby="estimate-title" class="py-20 lg:py-[120px]">
    <div class="container-site">
        <x-section-title id="estimate-title" label="Free estimate" title="Get a rough price in a few steps" class="max-w-2xl" />
        <p data-reveal class="mt-4 max-w-2xl leading-relaxed">Answer a few questions for a rough price and timeline. For services without a fixed starting price, we take you to the quote form.</p>

        <div class="mt-12 grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px] xl:grid-cols-[minmax(0,1fr)_400px] xl:gap-[30px]">
            <div>
                <x-form-status />

                <noscript>
                    <p class="lead">The estimator needs JavaScript. You can also <a href="{{ route('contact') }}" class="text-link">send us your requirements</a>.</p>
                </noscript>

                <div x-data="estimator(@js($projectTypes), @js($selected))" x-cloak class="rounded-panel border border-slate-300 bg-white px-5 py-8 sm:p-10">
                    <form x-show="! done" @submit.prevent="next()">
                        <p class="font-heading font-medium text-primary" x-text="`Step ${step + 1} of ${steps.length}`"></p>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-soft" aria-hidden="true">
                            <div class="h-full rounded-full bg-accent transition-all duration-500" :style="`width: ${((step + 1) / steps.length) * 100}%`"></div>
                        </div>

                        <h2 id="estimator-question" x-ref="question" tabindex="-1" class="mt-8 text-balance text-2xl font-medium leading-snug text-dark outline-none sm:text-3xl" x-text="current.title"></h2>

                        <div role="radiogroup" aria-labelledby="estimator-question" class="mt-7 grid gap-4 sm:grid-cols-2">
                            <template x-for="option in current.options" :key="current.key + option.value">
                                <label class="flex min-h-[4rem] cursor-pointer items-center gap-4 rounded-[20px] border border-transparent bg-soft px-5 py-3 transition-colors hover:border-accent has-[:checked]:border-primary has-[:checked]:bg-primary-soft">
                                    <input type="radio" :name="current.key" :value="option.value" x-model="answers[current.key]" class="h-5 w-5 shrink-0 border-slate-400 text-primary focus:ring-primary">
                                    <span>
                                        <span class="block font-heading font-medium text-dark" x-text="option.label"></span>
                                        <span class="block text-sm text-ink" x-show="option.text" x-text="option.text"></span>
                                    </span>
                                </label>
                            </template>
                        </div>

                        <div class="mt-9 flex items-center justify-between gap-4">
                            <x-button variant="secondary" x-show="step > 0" @click="back()">Back</x-button>
                            <x-button type="submit" class="ml-auto" ::disabled="! answers[current.key]"><span x-text="nextLabel">Next</span> <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                        </div>
                    </form>

                    <div x-show="done">
                        <h2 x-ref="result" tabindex="-1" class="text-2xl font-medium leading-snug text-dark outline-none sm:text-3xl">Your estimate</h2>
                        <dl class="mt-6 grid gap-6 rounded-[20px] bg-primary-soft p-6 sm:grid-cols-[2fr_1fr] sm:p-[30px]">
                            <div>
                                <dt class="text-ink">Estimated cost</dt>
                                <dd class="mt-1 font-heading text-2xl font-medium text-dark sm:text-3xl" x-text="range"></dd>
                            </div>
                            <div>
                                <dt class="text-ink">Estimated time</dt>
                                <dd class="mt-1 font-heading text-2xl font-medium text-dark sm:text-3xl" x-text="weeks"></dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-sm text-ink">This is based on common project requirements. The final price may change after we discuss the details.</p>

                        <h3 class="mt-10 text-2xl font-medium text-dark">Send us this estimate</h3>
                        <form action="{{ route('contact.submit') }}" method="POST" class="mt-5 space-y-5">
                            @csrf
                            <x-form.guard />
                            <input type="hidden" name="project_type" :value="service?.label">
                            <input type="hidden" name="budget" :value="`₹${min} - ₹${max}`">
                            <input type="hidden" name="timeline" :value="weeks">
                            <input type="hidden" name="message" :value="message">
                            <div class="grid gap-5 sm:grid-cols-2">
                                <x-form.input name="name" label="Full name" required autocomplete="name" maxlength="255" />
                                <x-form.input name="email" label="Email address" type="email" required autocomplete="email" maxlength="255" />
                                <x-form.input name="phone" label="Phone number" type="tel" autocomplete="tel" maxlength="20" />
                                <x-form.input name="company" label="Business name" autocomplete="organization" maxlength="255" />
                            </div>
                            <x-form.privacy-note />
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <x-button type="submit">Send enquiry <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                                <x-button variant="secondary" @click="restart()">Start again</x-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div data-reveal class="on-primary rounded-panel bg-dark px-6 py-[30px] text-white sm:px-[30px]">
                <h3 class="font-heading text-2xl font-medium">What happens next</h3>
                <ol class="mt-6 space-y-6">
                    @foreach ($nextSteps as [$title, $text])
                        <li class="flex gap-4">
                            <span aria-hidden="true" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent font-heading font-bold text-dark">{{ $loop->iteration }}</span>
                            <div>
                                <h4 class="font-heading text-lg font-medium leading-snug">{{ $title }}</h4>
                                <p class="mt-1 leading-relaxed text-white/80">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-8 border-t border-white/25 pt-7">
                    <h3 class="mb-5 font-heading text-2xl font-medium">Prefer to talk?</h3>
                    @include('partials.contact-details')
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection
