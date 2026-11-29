<div x-data="{ reassignOpen: false }" class="card space-y-4 p-6">
    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
        {{ __('Assignee') }}
    </span>

    <!-- Current Assignee & Trigger -->
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <x-ui.avatar :name="$ticket->assignedTo?->name" size="lg" />
            <div class="min-w-0 flex-1">
                <div class="truncate text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $ticket->assignedTo?->name ?? __('Unassigned') }}
                </div>
                <div class="truncate text-xs text-gray-400 dark:text-slate-500">
                    {{
                        $ticket->assignedTo?->email ??
                            __('Not assigned to anyone yet')
                    }}
                </div>
            </div>
        </div>

        @can ('reassign', $ticket)
            <button
                type="button"
                @click="reassignOpen = !reassignOpen"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-brand-200/60 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600 shadow-sm transition-colors hover:bg-brand-100/80 hover:text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/40 dark:text-brand-400 dark:hover:bg-brand-900/60 dark:hover:text-brand-300"
            >
                <x-heroicon-m-user-plus class="h-3.5 w-3.5" />
                <span x-text="reassignOpen ? '{{ __('Cancel') }}' : '{{ __('Reassign') }}'"></span>
            </button>
        @endcan
    </div>

    <!-- Inline Reassignment Form -->
    @can ('reassign', $ticket)
        <div x-show="reassignOpen" x-cloak class="border-t border-gray-100 pt-3 dark:border-slate-800">
            <form action="{{ route('tickets.reassign', $ticket) }}" method="POST" class="space-y-3">
                @csrf
                @method ('PATCH')
                <div>
                    <label
                        for="assigned_to_id"
                        class="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300"
                    >
                        {{ __('Select New Assignee:') }}
                    </label>
                    <select
                        name="assigned_to_id"
                        id="assigned_to_id"
                        class="select-field bg-gray-50/70 py-2 text-xs font-medium dark:bg-slate-800"
                    >
                        <option value="">{{ __('Unassigned') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected ($ticket->assigned_to_id === $user->id)>
                                {{ $user->name }} ({{ ucfirst($user->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="reassignOpen = false"
                        class="flex-1 rounded-xl bg-gray-50 py-2 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white"
                    >
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn-primary flex-1 py-2 text-xs">{{ __('Save Assignee') }}</button>
                </div>
            </form>
        </div>
    @endcan
</div>
