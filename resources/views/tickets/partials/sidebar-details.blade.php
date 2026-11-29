<div class="card space-y-4 p-6 text-xs">
    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
        {{ __('Ticket Details') }}
    </span>

    <!-- Ticket Reference -->
    <div class="flex items-center justify-between">
        <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Ticket Number') }}</span>
        <span class="font-mono font-bold text-gray-900 dark:text-white">{{ $ticket->reference_code }}</span>
    </div>

    <!-- Priority with Inline Edit -->
    <div
        x-data="{ priorityOpen: false, selectedPriority: '{{ $ticket->priority }}' }"
        class="space-y-2 border-t border-gray-100 pt-3 dark:border-slate-800"
    >
        <div class="flex items-center justify-between">
            <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Priority') }}</span>
            <div class="flex items-center gap-2">
                <x-ticket.priority-badge :priority="$ticket->priority" />

                @can ('update', $ticket)
                    <button
                        type="button"
                        @click="priorityOpen = !priorityOpen"
                        class="inline-flex items-center rounded-md p-1 text-gray-400 transition-colors hover:bg-brand-50 hover:text-brand-600 dark:text-slate-500 dark:hover:bg-brand-950/40 dark:hover:text-brand-400"
                        title="{{ __('Change Priority') }}"
                    >
                        <x-heroicon-m-pencil-square class="h-3.5 w-3.5" />
                    </button>
                @endcan
            </div>
        </div>

        @can ('update', $ticket)
            <div x-show="priorityOpen" x-cloak class="pt-2">
                <form action="{{ route('tickets.priority', $ticket) }}" method="POST" class="space-y-2">
                    @csrf
                    @method ('PATCH')
                    <div class="flex items-center gap-2">
                        <select
                            name="priority"
                            x-model="selectedPriority"
                            class="select-field flex-1 bg-gray-50/70 py-2 text-xs font-medium dark:bg-slate-800"
                        >
                            <option value="low">{{ __('Low') }}</option>
                            <option value="medium">{{ __('Medium') }}</option>
                            <option value="high">{{ __('High') }}</option>
                            <option value="urgent">{{ __('Urgent') }}</option>
                        </select>
                        <button
                            type="button"
                            @click="priorityOpen = false"
                            class="px-2.5 py-1.5 text-xs text-gray-500 hover:text-gray-700 dark:text-slate-400 dark:hover:text-slate-200"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn-primary px-3 py-1.5 text-xs">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>
        @endcan
    </div>

    <!-- Due Date -->
    <div class="flex items-center justify-between border-t border-gray-100 pt-3 dark:border-slate-800">
        <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Due Date') }}</span>
        @if ($ticket->due_date)
            <div class="flex flex-wrap items-center justify-end gap-1.5">
                <span class="font-semibold text-gray-800 dark:text-slate-200">
                    {{ $ticket->due_date->format('M d, Y') }}, 11:59 PM
                </span>
                @if ($ticket->is_overdue)
                    <span
                        class="rounded border border-red-200/50 bg-red-100 px-1.5 py-0.5 text-[10px] font-bold text-red-700 dark:border-red-800/40 dark:bg-red-950/60 dark:text-red-300"
                    >
                        {{ __('OVERDUE') }}
                    </span>
                @endif
            </div>
        @else
            <span class="italic text-gray-400 dark:text-slate-600">{{ __('None set') }}</span>
        @endif
    </div>

    <!-- Created On -->
    <div class="flex items-center justify-between border-t border-gray-100 pt-3 dark:border-slate-800">
        <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Created On') }}</span>
        <span
            title="{{ $ticket->created_at->diffForHumans() }}"
            class="cursor-help font-semibold text-gray-800 dark:text-slate-200"
        >
            {{
                $ticket->created_at
                    ->setTimezone('Asia/Kolkata')
                    ->format('M d, Y, h:i A')
            }}
        </span>
    </div>

    <!-- Workspace -->
    <div class="flex items-center justify-between border-t border-gray-100 pt-3 dark:border-slate-800">
        <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Project') }}</span>
        <a
            href="{{ route('projects.show', $ticket->project) }}"
            class="max-w-[150px] truncate font-semibold text-brand-600 hover:text-brand-700 hover:underline dark:text-brand-400 dark:hover:text-brand-300"
        >
            {{ $ticket->project->name }}
        </a>
    </div>

    <!-- Watchers -->
    <div class="space-y-2 border-t border-gray-100 pt-3 dark:border-slate-800">
        <div class="flex items-center justify-between">
            <span class="font-medium text-gray-500 dark:text-slate-400">{{ __('Watchers') }}</span>
            <span class="font-semibold text-gray-700 dark:text-slate-300">{{ $ticket->watchers->count() }}</span>
        </div>
        @if ($ticket->watchers->isNotEmpty())
            <div class="flex items-center -space-x-1.5 overflow-hidden pt-1">
                @foreach ($ticket->watchers->take(6) as $watcher)
                    <x-ui.avatar :name="$watcher->name" size="md" class="ring-2 ring-white dark:ring-slate-900" />
                @endforeach
            </div>
        @endif
    </div>
</div>
