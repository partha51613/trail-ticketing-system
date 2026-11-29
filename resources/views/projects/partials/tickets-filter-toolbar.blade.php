<div class="space-y-4 border-b border-gray-100 p-5 dark:border-slate-800 sm:p-6">
    <!-- Top Row: Segmented Tabs -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-ticket.segmented-tabs
            :active-tab="$tab"
            :active-count="$projectStats['active']"
            :closed-count="$projectStats['closed']"
            :deleted-count="$projectStats['deleted']"
        />

        <span class="text-xs font-medium text-gray-500 dark:text-slate-400">
            {{ __('Showing') }} <strong class="text-gray-800 dark:text-slate-200">{{ $tickets->total() }}</strong>
            @if ($tab === 'deleted')
                {{ __('deleted tickets') }}
            @elseif ($tab === 'closed')
                {{ __('closed tickets') }}
            @else
                {{ __('active tickets') }}
            @endif
        </span>
    </div>

    <!-- Bottom Row: Filter Controls -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
        <div class="relative flex-1 sm:min-w-[260px] sm:flex-initial">
            <div
                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 dark:text-slate-500"
            >
                <x-heroicon-m-magnifying-glass class="h-4 w-4" />
            </div>
            <input
                type="text"
                x-model="search"
                @keydown.enter="applyFilters()"
                placeholder="{{ $tab === 'closed' ? __('Search closed tickets...') : __('Search active tickets...') }}"
                class="input-field bg-gray-50 py-1.5 pl-9 pr-3 text-xs dark:bg-slate-800"
            />
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if (request()->hasAny(['search', 'status', 'priority']))
                <a
                    href="{{ route('projects.show', [$project, 'tab' => $tab]) }}#tickets-table"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-transparent bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition-all hover:bg-red-700 focus:ring-2 focus:ring-red-500/30"
                >
                    <x-heroicon-m-x-mark class="h-3.5 w-3.5 text-white" />
                    <span>{{ __('Reset') }}</span>
                </a>
            @endif

            @if ($tab === 'active')
                <select
                    x-model="status"
                    @change="applyFilters()"
                    class="select-field w-auto bg-gray-50 py-1.5 pl-3 text-xs dark:bg-slate-800"
                >
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="new">{{ __('New') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting">{{ __('Waiting') }}</option>
                    <option value="blocked">{{ __('Blocked') }}</option>
                </select>
            @endif

            <select
                x-model="priority"
                @change="applyFilters()"
                class="select-field w-auto bg-gray-50 py-1.5 pl-3 text-xs dark:bg-slate-800"
            >
                <option value="">{{ __('All Priorities') }}</option>
                <option value="urgent">{{ __('Urgent') }}</option>
                <option value="high">{{ __('High') }}</option>
                <option value="medium">{{ __('Medium') }}</option>
                <option value="low">{{ __('Low') }}</option>
            </select>
        </div>
    </div>
</div>
