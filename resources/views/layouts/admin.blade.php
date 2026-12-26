<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head-assets', ['script' => 'resources/js/admin-panel.js'])
    <meta name="robots" content="noindex, nofollow">

    <title>@hasSection('title')@yield('title') | @endif{{ 'Admin | '.config('company.name') }}</title>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased transition-colors duration-200" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-slate-950/50 lg:hidden" style="display: none;"></div>

        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col bg-slate-900 text-white transition duration-300 transform lg:translate-x-0 lg:static lg:inset-auto">
            <div class="flex shrink-0 items-center justify-center h-20 border-b border-slate-800">
                <a href="{{ route('dashboard') }}" aria-label="{{ config('company.name') }} admin dashboard"><x-application-logo inverse /></a>
            </div>

            <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6" aria-label="Admin">
                <x-admin.nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">Dashboard</x-admin.nav-link>

                @can('admin-only')
                    <x-admin.nav-link :href="route('admin.leads.index')" :active="request()->routeIs('admin.leads.*')" icon="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">Leads</x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.files.index')" :active="request()->routeIs('admin.files.*')" icon="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z">Lead files</x-admin.nav-link>
                @endcan

                <p class="px-4 pb-1 pt-5 text-xs font-semibold uppercase tracking-wider text-slate-400">Website</p>
                <x-admin.nav-link :href="route('admin.team.index')" :active="request()->routeIs('admin.team.*')" icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">Team</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')" icon="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">Services</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.*')" icon="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">Projects</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.faqs.index')" :active="request()->routeIs('admin.faqs.*')" icon="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">FAQs</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.blog.posts.index')" :active="request()->routeIs('admin.blog.posts.*')" icon="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14">Blog posts</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.blog.categories.index')" :active="request()->routeIs('admin.blog.categories.*')" icon="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z">Blog categories</x-admin.nav-link>
                <x-admin.nav-link :href="route('admin.testimonials.index')" :active="request()->routeIs('admin.testimonials.*')" icon="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">Testimonials</x-admin.nav-link>

                @can('admin-only')
                    <p class="px-4 pb-1 pt-5 text-xs font-semibold uppercase tracking-wider text-slate-400">Administration</p>
                    <x-admin.nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">Users</x-admin.nav-link>
                    <x-admin.nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')" icon="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">Company settings</x-admin.nav-link>
                @endcan
            </nav>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Top Navigation -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 transition-colors duration-200">
                <div class="flex items-center">
                    <button type="button" @click="sidebarOpen = true" aria-label="Open menu" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    
                    @can('admin-only')
                    <form action="{{ route('admin.leads.index') }}" method="GET" role="search" class="relative mx-4 lg:mx-0 hidden sm:block">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none">
                                <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <input class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-900" type="search" name="search" value="{{ request()->routeIs('admin.leads.index') && is_string(request('search')) ? request('search') : '' }}" placeholder="Search leads..." aria-label="Search leads">
                    </form>
                    @endcan
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    @can('admin-only')
                    @php $newLeadsCount = \App\Models\Lead::query()->genuine()->where('status', 'New')->count(); @endphp
                    <a href="{{ route('admin.leads.index', ['status' => 'New']) }}" aria-label="New leads: {{ $newLeadsCount }}" class="relative rounded text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if($newLeadsCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $newLeadsCount }}</span>
                        @endif
                    </a>
                    @endcan
                    
                    <!-- Profile Menu Dropdown -->
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button type="button" @click="dropdownOpen = !dropdownOpen" :aria-expanded="dropdownOpen" aria-label="Your account" class="flex items-center rounded-full">
                            <x-avatar :initials="auth()->user()->initials()" class="h-9 w-9 text-sm" />
                        </button>

                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="absolute right-0 w-48 mt-2 overflow-hidden bg-white rounded-md shadow-xl z-20 border border-gray-100" style="display: none;">
                            <div class="px-4 py-3 text-sm text-gray-900 border-b">
                                <div class="font-medium truncate">{{ Auth::user()->name }}</div>
                                <div class="font-medium truncate text-gray-500">{{ Auth::user()->email }}</div>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">View website</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6 lg:p-8 transition-colors duration-200">
                
                @if (session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
