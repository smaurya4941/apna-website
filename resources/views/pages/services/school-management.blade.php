@extends('layouts.app')

@section('title', 'School Management System')
@section('meta_description', 'Modernize your educational institution with our custom School Management Software. Track attendance, grades, fees, and communication in one portal.')

@section('content')
<div class="pt-24 sm:pt-32 pb-16 sm:pb-20 bg-slate-50 min-h-screen transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @include('pages.services.partials.breadcrumb', ['current' => 'School Management System'])

        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-20">
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 uppercase tracking-wider">
                    EdTech Solutions
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold font-manrope text-dark leading-tight mb-6">
                    Modern <span class="text-primary">School Management</span> Systems
                </h1>
                <p class="text-lg sm:text-xl text-slate-600 mb-8">
                    Bring administrators, teachers, students, and parents together in one secure, easy-to-use platform.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact', ['service' => 'school-management']) }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-primary text-white font-semibold hover:bg-blue-700 transition-colors shadow-lg">
                        Request a Demo
                    </a>
                    <a href="{{ route('portfolio') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-full bg-white text-dark border border-slate-200 font-semibold hover:border-primary hover:text-primary transition-colors shadow-sm">
                        View Case Study
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary via-secondary to-accent rounded-[2rem] blur-lg opacity-30"></div>
                <div class="relative bg-white p-6 sm:p-8 rounded-2xl shadow-xl border border-slate-100">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                        <span class="font-bold text-dark">Campus Overview</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold">All Synced</span>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50">
                            <span class="font-medium text-slate-700">Daily Attendance</span>
                            <span class="text-emerald-500 font-bold">Automated</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50">
                            <span class="font-medium text-slate-700">Fee Receipts &amp; Dues</span>
                            <span class="text-primary font-bold">Online Payments</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50">
                            <span class="font-medium text-slate-700">Parent &amp; Student Alerts</span>
                            <span class="text-secondary font-bold">Instant SMS/Email</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Capabilities -->
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-slate-100 mb-20 overflow-hidden relative">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-primary rounded-full opacity-10 blur-xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-blue-400 rounded-full opacity-10 blur-xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold font-manrope mb-6 text-dark">Core Capabilities</h2>
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-slate-700">Automated Attendance Tracking</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-slate-700">Fee Management &amp; Online Payments</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-slate-700">Examination &amp; Gradebooks</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-slate-700">Parent-Teacher Communication Portal</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-slate-700">Library &amp; Transport Management</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-slate-50 p-6 sm:p-8 rounded-2xl border border-slate-100">
                    <h3 class="text-lg font-bold text-dark mb-4">Why Go Custom?</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed">
                        Many schools struggle with legacy systems that charge per student. A custom solution means you own the platform. Add unlimited students, teachers, and parents without increasing your software licensing costs.
                    </p>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Furthermore, we tailor the gradebook formulas and report card designs exactly to your regional educational board requirements.
                    </p>
                </div>
            </div>
        </div>

        @include('pages.services.partials.related-and-cta', [
            'relatedServices' => $relatedServices,
            'ctaTitle' => 'Ready to Digitize Your School or Institute?',
            'ctaText' => 'Request a walkthrough and see how a custom School Management System simplifies daily administration.',
            'ctaButton' => 'Request a Demo',
        ])

    </div>
</div>
@endsection
