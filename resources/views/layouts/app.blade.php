<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>
        // Prevent layout shift/flash on reload
        if (localStorage.getItem('sidebarOpen') === 'false') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>
    <script>
        // 1. Dark Mode check (runs before body renders to avoid white flicker)
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        // 2. Prevent sidebar layout shift/flash on reload
        if (localStorage.getItem('sidebarOpen') === 'false') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>
</head>

<body
    class="bg-gray-50/70 font-sans text-gray-900 antialiased dark:bg-slate-950 dark:text-slate-100"
    x-data="{
        sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',
        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
            localStorage.setItem('sidebarOpen', this.sidebarOpen);
            if (this.sidebarOpen) {
                document.documentElement.classList.remove('sidebar-collapsed');
            } else {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        },
    }"
>
    <div class="flex min-h-screen">
        <!-- Persistent Push-Sidebar -->
        <div
            class="shadow-xs html-collapsed:w-16 sticky top-0 z-40 flex h-screen w-64 shrink-0 flex-col border-r border-gray-200/80 bg-white transition-[width] duration-200 dark:border-slate-800 dark:bg-slate-900"
            :class="sidebarOpen ? '!w-64' : '!w-16'"
        >
            @include ('layouts.sidebar')
        </div>

        <!-- Main Content Area -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top Header with Search & User Status -->
            <header
                class="sticky top-0 z-30 h-16 border-b border-gray-100 bg-white/90 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/90"
            >
                <div class="mx-auto flex h-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <!-- Global Search -->
                        <form action="{{ route('tickets.index') }}" method="GET" class="relative">
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 dark:text-slate-500"
                                >
                                    <x-heroicon-m-magnifying-glass class="h-4 w-4" />
                                </div>
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="{{ __('Search all tickets (e.g. WEB-001, auth)...') }}"
                                    class="w-64 rounded-xl border border-gray-200/90 bg-gray-50 py-1.5 pl-9 pr-4 text-xs text-gray-900 placeholder-gray-400 transition-all focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400 dark:focus:bg-slate-850 sm:w-80"
                                />
                            </div>
                        </form>
                    </div>

                    <!-- Right Header Actions -->
                    <div class="flex items-center gap-3">
                        <!-- Dark Mode Toggle Button -->
                        <button
                            type="button"
                            @click="
                                document.documentElement.classList.toggle('dark');
                                localStorage.setItem(
                                    'theme',
                                    document.documentElement.classList.contains('dark') ? 'dark' : 'light',
                                );
                            "
                            class="rounded-xl p-2 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-amber-400"
                            title="{{ __('Toggle Dark Mode') }}"
                        >
                            <!-- Sun Icon (Shown in Dark Mode) -->
                            <x-heroicon-o-sun class="hidden h-5 w-5 text-amber-400 dark:block" />
                            <!-- Moon Icon (Shown in Light Mode) -->
                            <x-heroicon-o-moon class="block h-5 w-5 text-gray-500 dark:hidden" />
                        </button>

                        <!-- User Role Badge -->
                        <span
                            class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 dark:bg-slate-800 dark:text-slate-300"
                        >
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span>{{ ucfirst(Auth::user()->role) }}</span>
                        </span>
                    </div>
                </div>
            </header>

            <!-- Page Heading (Properly aligned with max-w-7xl) -->
            @isset ($header)
                <div class="border-b border-gray-100 bg-white dark:border-slate-800 dark:bg-slate-900">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">{{ $header }}</div>
                </div>
            @endisset

            <!-- Flash Messages -->
            <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div
                        class="shadow-xs mb-4 flex items-center justify-between rounded-xl border border-emerald-200/80 bg-emerald-50 p-4 text-xs font-semibold text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300"
                    >
                        <div class="flex items-center gap-2.5">
                            <x-heroicon-s-check-circle
                                class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400"
                            />
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="shadow-xs mb-4 flex items-center justify-between rounded-xl border border-rose-200/80 bg-rose-50 p-4 text-xs font-semibold text-rose-800 dark:border-rose-800/60 dark:bg-rose-950/40 dark:text-rose-300"
                    >
                        <div class="flex items-center gap-2.5">
                            <x-heroicon-s-x-circle class="h-5 w-5 shrink-0 text-rose-600" />
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Page Main Content -->
            <main class="flex-1 pb-12">{{ $slot }}</main>
        </div>
    </div>

    <!-- Global Application Confirmation Modal -->
    <x-confirm-modal />
</body>
</html>
