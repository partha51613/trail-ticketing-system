<aside class="flex h-full select-none flex-col bg-white dark:bg-slate-900" :class="sidebarOpen ? 'w-64' : 'w-16'">
    <!-- Brand / Workspace Header with Expand/Collapse Action at TOP -->
    <div
        class="flex h-16 shrink-0 items-center border-b border-gray-100 dark:border-slate-800"
        :class="sidebarOpen ? 'justify-between px-4' : 'flex-col justify-center gap-1 py-2'"
    >
        <!-- When Open: Full Logo + Name + Collapse Button -->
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
                <span class="-mt-0.5 text-[10px] font-medium text-gray-400 dark:text-slate-500"> Workspace </span>
            </div>
        </a>

        <!-- Collapse Toggle Button (When Open) -->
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

        <!-- When Collapsed: Prominent Expand Button right at the TOP -->
        <button
            x-show="!sidebarOpen"
            x-cloak
            type="button"
            @click="toggleSidebar()"
            class="shadow-xs group flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200/80 bg-brand-50 text-brand-600 transition-all hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:text-brand-400"
            title="{{ __('Click to Expand Sidebar') }}"
        >
            <x-heroicon-m-chevron-double-right class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
        </button>
    </div>

    <!-- Navigation Rail / Menu Items -->
    <nav class="flex-1 space-y-6 overflow-y-auto px-2 py-4" :class="sidebarOpen ? 'px-3' : 'px-2'">
        <!-- Group 1: Workspace Overview -->
        <div>
            <span
                x-show="sidebarOpen"
                x-cloak
                class="mb-1.5 block px-3 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500"
            >
                {{ __('Overview') }}
            </span>
            <div class="space-y-1 pt-3">
                <!-- Dashboard -->
                <a
                    href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Dashboard') }}"
                >
                    <x-heroicon-o-squares-2x2
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Dashboard') }}</span>
                </a>

                <!-- Projects -->
                <a
                    href="{{ route('projects.index') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('projects.*') ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Projects') }}"
                >
                    <x-heroicon-o-folder
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('projects.*') ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Projects') }}</span>
                </a>

                <!-- All Tickets -->
                <a
                    href="{{ route('tickets.index') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('tickets.index') && !request()->hasAny(['assigned_to_id', 'watched', 'created_by_id']) ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('All Tickets') }}"
                >
                    <x-heroicon-o-ticket
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('tickets.index') && !request()->hasAny(['assigned_to_id', 'watched', 'created_by_id']) ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('All Tickets') }}</span>
                </a>

                <!-- Workload Statistics -->
                <a
                    href="{{ route('workload.index') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('workload.*') ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Workload Statistics') }}"
                >
                    <x-heroicon-o-chart-bar
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('workload.*') ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Workload Statistics') }}</span>
                </a>
            </div>
        </div>

        <!-- Group 2: My Work -->
        <div>
            <span
                x-show="sidebarOpen"
                x-cloak
                class="mb-1.5 block px-3 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500"
            >
                {{ __('My Work') }}
            </span>
            <div class="space-y-1 pt-3">
                <!-- Assigned to Me -->
                <a
                    href="{{ route('tickets.assigned-to-me') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('tickets.assigned-to-me') || request('assigned_to_id') == auth()->id() ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Assigned to Me') }}"
                >
                    <x-heroicon-o-user
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('tickets.assigned-to-me') || request('assigned_to_id') == auth()->id() ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Assigned to Me') }}</span>
                </a>

                <!-- Watched Tickets -->
                <a
                    href="{{ route('tickets.watched') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('tickets.watched') || request()->boolean('watched') ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Watched Tickets') }}"
                >
                    <x-heroicon-o-bell
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('tickets.watched') || request()->boolean('watched') ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Watched Tickets') }}</span>
                </a>

                <!-- Created by Me -->
                <a
                    href="{{ route('tickets.created-by-me') }}"
                    class="flex items-center gap-3 py-2 text-xs font-semibold rounded-xl transition-colors {{ request()->routeIs('tickets.created-by-me') || request('created_by_id') == auth()->id() ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-slate-300 dark:hover:bg-slate-800/60 dark:hover:text-white' }}"
                    :class="sidebarOpen ? 'px-3' : 'justify-center px-0'"
                    title="{{ __('Created by Me') }}"
                >
                    <x-heroicon-o-pencil-square
                        class="w-5 h-5 shrink-0 {{ request()->routeIs('tickets.created-by-me') || request('created_by_id') == auth()->id() ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 dark:text-slate-500' }}"
                    />
                    <span x-show="sidebarOpen" x-cloak class="truncate">{{ __('Created by Me') }}</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- User Profile & Footer -->
    <div
        class="shrink-0 border-t border-gray-100 bg-gray-50/50 dark:border-slate-800 dark:bg-slate-900/60"
        :class="sidebarOpen ? 'p-3' : 'p-2 flex justify-center'"
    >
        <!-- Expanded Profile -->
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

        <!-- Collapsed Mini Avatar with Dropdown / Logout -->
        <div x-show="!sidebarOpen" x-cloak class="group relative">
            <a
                href="{{ route('profile.edit') }}"
                class="shadow-xs flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700 ring-2 ring-white transition-all hover:ring-brand-300 dark:bg-brand-500/20 dark:text-brand-400 dark:ring-slate-800"
                title="{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})"
            >
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </a>
        </div>
    </div>
</aside>
