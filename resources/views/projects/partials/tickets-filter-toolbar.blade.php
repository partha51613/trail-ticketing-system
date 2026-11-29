<div class="p-5 sm:p-6 border-b border-gray-100 dark:border-slate-800 space-y-4">
    <!-- Top Row: Segmented Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <x-ticket.segmented-tabs
            :active-tab="$tab"
            :active-count="$projectStats['active']"
            :closed-count="$projectStats['closed']"
            :deleted-count="$projectStats['deleted']" />

        <span class="text-xs text-gray-500 dark:text-slate-400 font-medium">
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
        <div class="relative flex-1 sm:flex-initial sm:min-w-[260px]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-slate-500">
                <x-heroicon-m-magnifying-glass class="w-4 h-4" />
            </div>
            <input type="text" x-model="search" @keydown.enter="applyFilters()"
                placeholder="{{ $tab === 'closed' ? __('Search closed tickets...') : __('Search active tickets...') }}"
                class="input-field pl-9 pr-3 py-1.5 text-xs bg-gray-50 dark:bg-slate-800">
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if (request()->hasAny(['search', 'status', 'priority']))
                <a href="{{ route('projects.show', [$project, 'tab' => $tab]) }}#tickets-table"
                    class="inline-flex items-center gap-1.5 py-1.5 px-3 text-xs rounded-xl bg-red-600 border border-transparent text-white hover:bg-red-700 focus:ring-2 focus:ring-red-500/30 transition-all font-medium">
                    <x-heroicon-m-x-mark class="w-3.5 h-3.5 text-white" />
                    <span>{{ __('Reset') }}</span>
                </a>
            @endif

            @if ($tab === 'active')
                <select x-model="status" @change="applyFilters()"
                    class="select-field w-auto py-1.5 pl-3 text-xs bg-gray-50 dark:bg-slate-800">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="new">{{ __('New') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting">{{ __('Waiting') }}</option>
                    <option value="blocked">{{ __('Blocked') }}</option>
                </select>
            @endif

            <select x-model="priority" @change="applyFilters()"
                class="select-field w-auto py-1.5 pl-3 text-xs bg-gray-50 dark:bg-slate-800">
                <option value="">{{ __('All Priorities') }}</option>
                <option value="urgent">{{ __('Urgent') }}</option>
                <option value="high">{{ __('High') }}</option>
                <option value="medium">{{ __('Medium') }}</option>
                <option value="low">{{ __('Low') }}</option>
            </select>
        </div>
    </div>
</div>
