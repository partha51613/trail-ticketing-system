<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                        @if (request()->routeIs('tickets.assigned-to-me') || request('assigned_to_id') == auth()->id())
                            {{ __('Assigned to Me') }}
                        @elseif (request()->routeIs('tickets.watched') || request()->boolean('watched'))
                            {{ __('Watched Tickets') }}
                        @elseif (request()->routeIs('tickets.created-by-me') || request('created_by_id') == auth()->id())
                            {{ __('Created by Me') }}
                        @else
                            {{ __('All Tickets') }}
                        @endif
                    </h1>
                    <span
                        class="inline-flex items-center rounded-full border border-gray-200/60 bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                    >
                        {{ $tickets->total() }} {{ __('tickets') }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">
                    {{
                        __(
                            'Browse, filter, and track issues across all workspaces.',
                        )
                    }}
                </p>
            </div>

            @can ('create', App\Models\Ticket::class)
                <a
                    href="{{ route('tickets.create') }}"
                    class="inline-flex items-center gap-1.5 self-start rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-500/20 transition-all hover:bg-brand-600 sm:self-auto"
                >
                    <x-heroicon-m-plus class="h-4 w-4" />
                    <span>{{ __('New Ticket') }}</span>
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Filter & Search Toolbar -->
            @include ('tickets.partials.filter-toolbar')

            <!-- Tickets Table Card -->
            @include ('tickets.partials.table')
        </div>
    </div>
</x-app-layout>
