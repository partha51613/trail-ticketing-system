<div x-data="{ reassignOpen: false }" class="card p-6 space-y-4">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">
        {{ __('Assignee') }}
    </span>

    <!-- Current Assignee & Trigger -->
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <x-ui.avatar :name="$ticket->assignedTo?->name" size="lg" />
            <div class="min-w-0 flex-1">
                <div class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                    {{ $ticket->assignedTo?->name ?? __('Unassigned') }}
                </div>
                <div class="text-xs text-gray-400 dark:text-slate-500 truncate">
                    {{ $ticket->assignedTo?->email ?? __('Not assigned to anyone yet') }}
                </div>
            </div>
        </div>

        @can('reassign', $ticket)
            <button type="button" @click="reassignOpen = !reassignOpen"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 bg-brand-50 dark:bg-brand-950/40 hover:bg-brand-100/80 dark:hover:bg-brand-900/60 px-3 py-1.5 rounded-xl border border-brand-200/60 dark:border-brand-800/50 transition-colors shadow-sm shrink-0">
                <x-heroicon-m-user-plus class="w-3.5 h-3.5" />
                <span x-text="reassignOpen ? '{{ __('Cancel') }}' : '{{ __('Reassign') }}'"></span>
            </button>
        @endcan
    </div>

    <!-- Inline Reassignment Form -->
    @can('reassign', $ticket)
        <div x-show="reassignOpen" x-cloak class="pt-3 border-t border-gray-100 dark:border-slate-800">
            <form action="{{ route('tickets.reassign', $ticket) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label for="assigned_to_id" class="block text-xs font-medium text-gray-600 dark:text-slate-300 mb-1">
                        {{ __('Select New Assignee:') }}
                    </label>
                    <select name="assigned_to_id" id="assigned_to_id"
                        class="select-field py-2 text-xs font-medium bg-gray-50/70 dark:bg-slate-800">
                        <option value="">{{ __('Unassigned') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected($ticket->assigned_to_id === $user->id)>
                                {{ $user->name }} ({{ ucfirst($user->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="reassignOpen = false"
                        class="flex-1 py-2 text-xs font-medium text-gray-600 dark:text-slate-300 hover:text-gray-900 dark:hover:text-white bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-xl transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="flex-1 btn-primary py-2 text-xs">
                        {{ __('Save Assignee') }}
                    </button>
                </div>
            </form>
        </div>
    @endcan
</div>
