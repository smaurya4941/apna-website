@extends('layouts.app')

@section('title', 'Get an Instant Project Estimate')
@section('meta_description', 'Estimate website, CRM or school management projects, or request a tailored quote for SEO, app development or website optimization.')

@section('content')
<x-page-header title="Get a project estimate" intro="Answer a few questions for a rough price and timeline. For services without a fixed starting price, we take you to the quote form." />

{{-- The questions and the price calculation are in resources/js/estimator.js. --}}
<div class="section bg-white">
    <div class="container-site grid gap-14 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-form-status />

            <noscript>
                <p class="lead">The estimator needs JavaScript. You can also <a href="{{ route('contact') }}" class="text-link">send us your requirements</a>.</p>
            </noscript>

            <div x-data="estimator(@js($projectTypes), @js($selected))" x-cloak class="card p-5 sm:p-8">
                <form x-show="! done" @submit.prevent="next()">
                    <p class="text-sm font-medium text-slate-600" x-text="`Step ${step + 1} of ${steps.length}`"></p>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200" aria-hidden="true">
                        <div class="h-full bg-primary transition-all" :style="`width: ${((step + 1) / steps.length) * 100}%`"></div>
                    </div>

                    <h2 id="estimator-question" x-ref="question" tabindex="-1" class="heading-2 mt-8 outline-none" x-text="current.title"></h2>

                    <div role="radiogroup" aria-labelledby="estimator-question" class="mt-6 grid gap-3 sm:grid-cols-2">
                        <template x-for="option in current.options" :key="current.key + option.value">
                            <label class="flex min-h-[3.5rem] cursor-pointer items-center gap-3 rounded-lg border border-slate-300 px-4 py-3 transition-colors hover:border-primary has-[:checked]:border-primary has-[:checked]:bg-primary-soft">
                                <input type="radio" :name="current.key" :value="option.value" x-model="answers[current.key]" class="h-5 w-5 border-slate-400 text-primary focus:ring-primary">
                                <span>
                                    <span class="block font-semibold text-dark" x-text="option.label"></span>
                                    <span class="block text-sm text-slate-600" x-show="option.text" x-text="option.text"></span>
                                </span>
                            </label>
                        </template>
                    </div>

                    <div class="mt-8 flex items-center justify-between gap-4 border-t border-slate-200 pt-6">
                        <x-button variant="secondary" x-show="step > 0" @click="back()">Back</x-button>
                        <x-button type="submit" class="ml-auto" ::disabled="! answers[current.key]"><span x-text="nextLabel">Next</span></x-button>
                    </div>
                </form>

                <div x-show="done">
                    <h2 x-ref="result" tabindex="-1" class="heading-2 outline-none">Your estimate</h2>
                    <dl class="mt-6 grid gap-6 rounded-lg bg-primary-soft p-6 sm:grid-cols-[2fr_1fr]">
                        <div>
                            <dt class="text-slate-600">Estimated cost</dt>
                            <dd class="mt-1 text-2xl font-bold text-dark sm:text-3xl" x-text="range"></dd>
                        </div>
                        <div>
                            <dt class="text-slate-600">Estimated time</dt>
                            <dd class="mt-1 text-2xl font-bold text-dark sm:text-3xl" x-text="weeks"></dd>
                        </div>
                    </dl>
                    <p class="mt-4 text-sm text-slate-600">This is based on common project requirements. The final price may change after we discuss the details.</p>

                    <h3 class="heading-3 mt-10 text-xl">Send us this estimate</h3>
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
                            <x-button type="submit">Send enquiry</x-button>
                            <x-button variant="secondary" @click="restart()">Start again</x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <section aria-labelledby="contact-details" class="lg:col-span-4">
            <h2 id="contact-details" class="heading-3 mb-6 text-xl">Prefer to talk?</h2>
            @include('partials.contact-details')
        </section>
    </div>
</div>
@endsection
