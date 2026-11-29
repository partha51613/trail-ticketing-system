<div
    class="shadow-xs space-y-4 rounded-2xl border border-gray-100 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"
    x-data="ticketFilter({
        tab: '{{ $tab }}',
        project: '{{ request('project_id') }}',
        status: '{{ request('status') }}',
        priority: '{{ request('priority') }}',
        assignee: '{{ request('assigned_to_id') }}'
    })"
>
    <!-- Top Row: Segmented Tabs (Active vs Closed vs Deleted) -->
    <div
        class="flex flex-col gap-3 border-b border-gray-100 pb-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between"
    >
        <x-ticket.segmented-tabs
            :active-tab="$tab"
            :active-count="$activeCount"
            :closed-count="$closedCount"
            :deleted-count="$deletedCount"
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
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Project Filter -->
            <select
                x-model="project"
                @change="applyFilters()"
                class="rounded-xl border border-gray-200 bg-gray-50 py-1.5 pl-3 pr-8 text-xs text-gray-700 transition-all focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-800"
            >
                <option value="">{{ __('All Projects') }}</option>
                @foreach ($projects as $proj)
                    <option value="{{ $proj->id }}" @selected (request('project_id') == $proj->id)>
                        {{ $proj->name }} ({{ $proj->code }})
                    </option>
                @endforeach
            </select>

            <!-- Status Filter -->
            @if ($tab === 'active')
                <select
                    x-model="status"
                    @change="applyFilters()"
                    class="rounded-xl border border-gray-200 bg-gray-50 py-1.5 pl-3 pr-8 text-xs text-gray-700 transition-all focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-800"
                >
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="new">{{ __('New') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting">{{ __('Waiting') }}</option>
                    <option value="blocked">{{ __('Blocked') }}</option>
                </select>
            @elseif ($tab === 'closed')
                <select
                    disabled
                    class="cursor-not-allowed rounded-xl border border-gray-200 bg-gray-100/70 py-1.5 pl-3 pr-8 text-xs text-gray-400 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-500"
                    title="{{ __('Status is fixed to Closed on this tab') }}"
                >
                    <option selected>{{ __('Closed') }}</option>
                </select>
            @else
                <select
                    disabled
                    class="cursor-not-allowed rounded-xl border border-gray-200 bg-gray-100/70 py-1.5 pl-3 pr-8 text-xs text-gray-400 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-500"
                    title="{{ __('Status is fixed to Deleted on this tab') }}"
                >
                    <option selected>{{ __('Deleted') }}</option>
                </select>
            @endif

            <!-- Priority Filter -->
            <select
                x-model="priority"
                @change="applyFilters()"
                class="rounded-xl border border-gray-200 bg-gray-50 py-1.5 pl-3 pr-8 text-xs text-gray-700 transition-all focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-800"
            >
                <option value="">{{ __('All Priorities') }}</option>
                <option value="urgent">{{ __('Urgent') }}</option>
                <option value="high">{{ __('High') }}</option>
                <option value="medium">{{ __('Medium') }}</option>
                <option value="low">{{ __('Low') }}</option>
            </select>

            <!-- Assignee Filter -->
            <select
                x-model="assignee"
                @change="applyFilters()"
                class="rounded-xl border border-gray-200 bg-gray-50 py-1.5 pl-3 pr-8 text-xs text-gray-700 transition-all focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-800"
            >
                <option value="">{{ __('All Assignees') }}</option>
                <option value="unassigned">{{ __('Unassigned Only') }}</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected (request('assigned_to_id') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Clear Filters Button (if any non-tab filter active) -->
        @if (request()->hasAny([ 'project_id', 'status', 'priority', 'assigned_to_id', 'search', 'watched', 'created_by_id' ]))
            @php
                $resetUrl = request()->routeIs('tickets.assigned-to-me')
                    ? route('tickets.assigned-to-me', array_filter(['tab' => request('tab')]))
                    : (request()->routeIs('tickets.created-by-me')
                        ? route('tickets.created-by-me', array_filter(['tab' => request('tab')]))
                        : (request()->routeIs('tickets.watched')
                            ? route('tickets.watched', array_filter(['tab' => request('tab')]))
                            : route('tickets.index', array_filter(['tab' => request('tab')]))));
            @endphp
            <a
                href="{{ $resetUrl }}#tickets-table"
                class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition-all hover:bg-rose-100 hover:text-rose-800 dark:border-rose-800/50 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/60 dark:hover:text-rose-200"
            >
                <x-heroicon-m-x-mark class="h-3.5 w-3.5 text-rose-600 dark:text-rose-400" />
                <span>{{ __('Clear Filters') }}</span>
            </a>
        @endif
    </div>
</div>
