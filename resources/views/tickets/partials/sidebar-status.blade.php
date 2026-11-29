<div x-data="{ open: false, selectedStatus: '{{ $ticket->status }}' }" class="card p-6 space-y-4">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500 block">
        {{ __('Status') }}
    </span>

    <!-- Current Status & Trigger -->
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <x-ticket.status-badge :status="$ticket->status" size="lg" />

        <button type="button" @click="open = !open"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 bg-brand-50 dark:bg-brand-950/40 hover:bg-brand-100/80 dark:hover:bg-brand-900/60 px-3 py-1.5 rounded-xl border border-brand-200/60 dark:border-brand-800/50 transition-colors shadow-sm">
            <x-heroicon-m-arrows-right-left class="w-3.5 h-3.5" />
            <span x-text="open ? '{{ __('Cancel') }}' : '{{ __('Change Status') }}'"></span>
        </button>
    </div>

    <!-- Transition Form -->
    <div x-show="open" x-cloak class="pt-3 border-t border-gray-100 dark:border-slate-800">
        <form action="{{ route('tickets.transition', $ticket) }}" method="POST" class="space-y-3">
            @csrf
            @method('PATCH')

            <div>
                <label for="status" class="block text-xs font-medium text-gray-600 dark:text-slate-300 mb-1">
                    {{ __('Select New Status:') }}
                </label>
                <select name="status" id="status" x-model="selectedStatus"
                    class="select-field py-2 text-xs font-medium bg-gray-50/70 dark:bg-slate-800">
                    <option value="new">{{ __('New') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting">{{ __('Waiting') }}</option>
                    <option value="blocked">{{ __('Blocked') }}</option>
                    <option value="closed">{{ __('Closed') }}</option>
                </select>
            </div>

            <!-- Mandatory Blocked Reason -->
            <div x-show="selectedStatus === 'blocked'" x-cloak
                class="space-y-1.5 p-3 rounded-xl bg-red-50/70 dark:bg-red-950/30 border border-red-200/80 dark:border-red-800/50">
                <label class="block text-[11px] font-bold text-red-800 dark:text-red-300">
                    {{ __('Mandatory Blocked Reason:') }}
                </label>
                <textarea name="comment" rows="2" x-bind:required="selectedStatus === 'blocked'"
                    placeholder="{{ __('Explain what is blocking this ticket...') }}"
                    class="w-full text-xs rounded-lg border border-red-200 dark:border-red-800/60 bg-white dark:bg-slate-950 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-500 p-2 focus:ring-2 focus:ring-red-400 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="open = false"
                    class="flex-1 py-2 text-xs font-medium text-gray-600 dark:text-slate-300 hover:text-gray-900 dark:hover:text-white bg-gray-50 dark:bg-slate-800 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-xl transition-colors">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="flex-1 btn-primary py-2 text-xs">
                    <span>{{ __('Apply') }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
