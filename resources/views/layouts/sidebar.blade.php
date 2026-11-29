@php
    $navGroups = [
        __('Overview') => [
            [
                'label' => __('Dashboard'),
                'route' => route('dashboard'),
                'icon' => 'heroicon-o-squares-2x2',
                'active' => request()->routeIs('dashboard'),
            ],
            [
                'label' => __('Projects'),
                'route' => route('projects.index'),
                'icon' => 'heroicon-o-folder',
                'active' => request()->routeIs('projects.*'),
            ],
            [
                'label' => __('All Tickets'),
                'route' => route('tickets.index'),
                'icon' => 'heroicon-o-ticket',
                'active' =>
                    request()->routeIs('tickets.index') &&
                    !request()->hasAny(['assigned_to_id', 'watched', 'created_by_id']),
            ],
            [
                'label' => __('Workload Statistics'),
                'route' => route('workload.index'),
                'icon' => 'heroicon-o-chart-bar',
                'active' => request()->routeIs('workload.*'),
            ],
        ],
        __('My Work') => [
            [
                'label' => __('Assigned to Me'),
                'route' => route('tickets.assigned-to-me'),
                'icon' => 'heroicon-o-user',
                'active' => request()->routeIs('tickets.assigned-to-me') || request('assigned_to_id') == auth()->id(),
            ],
            [
                'label' => __('Watched Tickets'),
                'route' => route('tickets.watched'),
                'icon' => 'heroicon-o-bell',
                'active' => request()->routeIs('tickets.watched') || request()->boolean('watched'),
            ],
            [
                'label' => __('Created by Me'),
                'route' => route('tickets.created-by-me'),
                'icon' => 'heroicon-o-pencil-square',
                'active' => request()->routeIs('tickets.created-by-me') || request('created_by_id') == auth()->id(),
            ],
        ],
    ];
@endphp

<aside class="flex h-full select-none flex-col bg-white dark:bg-slate-900" :class="sidebarOpen ? 'w-64' : 'w-16'">
    <!-- Brand / Workspace Header -->
    <div
        class="flex h-16 shrink-0 items-center border-b border-gray-100 dark:border-slate-800"
        :class="sidebarOpen ? 'justify-between px-4' : 'flex-col justify-center gap-1 py-2'"
    >
        <a x-show="sidebarOpen" x-cloak href="{{ route('dashboard') }}" class="group flex min-w-0 items-center gap-2.5">
            <div
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold text-white shadow-sm shadow-brand-500/30 transition-all group-hover:bg-brand-600"
            >
                T
            </div>
            <div class="flex min-w-0 flex-col transition-opacity duration-150">
                <span
                    class="truncate text-sm font-bold tracking-tight text-gray-900 transition-colors group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-400"
                >
                    {{ config('app.name', 'Ticket Tracker') }}
                </span>
                <span
                    class="-mt-0.5 text-[10px] font-medium text-gray-400 dark:text-slate-500"
                    >{{ __('Workspace') }}</span
                >
            </div>
        </a>

        <button
            x-show="sidebarOpen"
            x-cloak
            type="button"
            @click="toggleSidebar()"
            class="rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200"
            title="{{ __('Collapse to Mini Rail') }}"
        >
            <x-heroicon-m-chevron-double-left class="h-4 w-4" />
        </button>

        <button
            x-show="!sidebarOpen"
            x-cloak
            type="button"
            @click="toggleSidebar()"
            class="group flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200/80 bg-brand-50 text-brand-600 shadow-sm transition-all hover:border-brand-200 dark:border-slate-700 dark:bg-slate-800 dark:text-brand-400"
            title="{{ __('Click to Expand Sidebar') }}"
        >
            <x-heroicon-m-chevron-double-right class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
        </button>
    </div>

    <!-- Navigation Rail -->
    <nav class="flex-1 space-y-6 overflow-y-auto px-2 py-4" :class="sidebarOpen ? 'px-3' : 'px-2'">
        @foreach ($navGroups as $groupLabel => $items)
            <div>
                <span
                    x-show="sidebarOpen"
                    x-cloak
                    class="mb-1.5 block px-3 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500"
                >
                    {{ $groupLabel }}
                </span>
                <div class="space-y-1 pt-3">
                    @foreach ($items as $item)
                        <a
                            href="{{ $item['route'] }}"
                            class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ $item['active'] ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                            :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                            title="{{ $item['label'] }}"
                        >
                            <x-dynamic-component
                                :component="$item['icon']"
                                class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                            />
                            <span x-show="sidebarOpen" x-cloak class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <!-- User Profile & Footer -->
    <div
        class="shrink-0 border-t border-gray-100 bg-gray-50/50 dark:border-slate-800 dark:bg-slate-900/60"
        :class="sidebarOpen ? 'p-3' : 'p-2 flex justify-center'"
    >
        <div
            x-show="sidebarOpen"
            x-cloak
            class="flex items-center justify-between gap-2 rounded-xl border border-transparent p-2 transition-colors hover:border-gray-200/80 hover:bg-white dark:hover:border-slate-700 dark:hover:bg-slate-800"
        >
            <div class="flex min-w-0 items-center gap-2.5">
                <span
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700 ring-2 ring-white dark:bg-brand-500/20 dark:text-brand-400 dark:ring-slate-800"
                >
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-gray-400 dark:text-slate-500">
                        {{ Auth::user()->role }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-1">
                <a
                    href="{{ route('profile.edit') }}"
                    class="flex items-center justify-center rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                    title="{{ __('Profile') }}"
                >
                    <x-heroicon-o-cog-6-tooth class="h-4 w-4" />
                </a>

                <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                    @csrf
                    <button
                        type="submit"
                        class="flex items-center justify-center rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-rose-50 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-rose-950/40 dark:hover:text-rose-400"
                        title="{{ __('Log Out') }}"
                    >
                        <x-heroicon-o-arrow-left-on-rectangle class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </div>

        <div x-show="!sidebarOpen" x-cloak class="group relative">
            <a
                href="{{ route('profile.edit') }}"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700 shadow-sm ring-2 ring-white transition-all hover:ring-brand-300 dark:bg-brand-500/20 dark:text-brand-400 dark:ring-slate-800"
                title="{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})"
            >
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </a>
        </div>
    </div>
</aside>
