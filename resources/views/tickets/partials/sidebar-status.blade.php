<div x-data="{ open: false, selectedStatus: '{{ $ticket->status }}' }" class="card space-y-4 p-6">
    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
        {{ __('Status') }}
    </span>

    <!-- Current Status & Trigger -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-ticket.status-badge :status="$ticket->status" size="lg" />

        <button
            type="button"
            @click="open = !open"
            class="inline-flex items-center gap-1.5 rounded-xl border border-brand-200/60 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-600 shadow-sm transition-colors hover:bg-brand-100/80 hover:text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/40 dark:text-brand-400 dark:hover:bg-brand-900/60 dark:hover:text-brand-300"
        >
            <x-heroicon-m-arrows-right-left class="h-3.5 w-3.5" />
            <span x-text="open ? '{{ __('Cancel') }}' : '{{ __('Change Status') }}'"></span>
        </button>
    </div>

    <!-- Transition Form -->
    <div x-show="open" x-cloak class="border-t border-gray-100 pt-3 dark:border-slate-800">
        <form action="{{ route('tickets.transition', $ticket) }}" method="POST" class="space-y-3">
            @csrf
            @method ('PATCH')

            <div>
                <label for="status" class="mb-1 block text-xs font-medium text-gray-600 dark:text-slate-300">
                    {{ __('Select New Status:') }}
                </label>
                <select
                    name="status"
                    id="status"
                    x-model="selectedStatus"
                    class="select-field bg-gray-50/70 py-2 text-xs font-medium dark:bg-slate-800"
                >
                    <option value="new">{{ __('New') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting">{{ __('Waiting') }}</option>
                    <option value="blocked">{{ __('Blocked') }}</option>
                    <option value="closed">{{ __('Closed') }}</option>
                </select>
            </div>

            <!-- Mandatory Blocked Reason -->
            <div
                x-show="selectedStatus === 'blocked'"
                x-cloak
                class="space-y-1.5 rounded-xl border border-red-200/80 bg-red-50/70 p-3 dark:border-red-800/50 dark:bg-red-950/30"
            >
                <label class="block text-[11px] font-bold text-red-800 dark:text-red-300">
                    {{ __('Mandatory Blocked Reason:') }}
                </label>
                <textarea
                    name="comment"
                    rows="2"
                    x-bind:required="selectedStatus === 'blocked'"
                    placeholder="{{ __('Explain what is blocking this ticket...') }}"
                    class="w-full rounded-lg border border-red-200 bg-white p-2 text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-400 dark:border-red-800/60 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                ></textarea>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="open = false"
                    class="flex-1 rounded-xl bg-gray-50 py-2 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white"
                >
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="btn-primary flex-1 py-2 text-xs">
                    <span>{{ __('Apply') }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
