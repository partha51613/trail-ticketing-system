<!-- Mini KPI Stat Row for This Project -->
<div class="grid grid-cols-2 gap-3.5 sm:grid-cols-5 sm:gap-4">
    <div
        class="shadow-xs flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 dark:border-slate-800 dark:bg-slate-900"
    >
        <div>
            <span
                class="block text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-400"
                >{{ __('Total Tickets') }}</span
            >
            <div class="mt-1 text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                {{ $projectStats['total'] }}
            </div>
        </div>
        <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-transparent bg-slate-100 text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
        >
            <x-heroicon-o-ticket class="h-5 w-5" />
        </div>
    </div>

    <div
        class="shadow-xs flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 dark:border-slate-800 dark:bg-slate-900"
    >
        <div>
            <span
                class="block text-[11px] font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400"
                >{{ __('Assigned') }}</span
            >
            <div class="mt-1 text-2xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400">
                {{ $projectStats['assigned'] }}
            </div>
        </div>
        <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-transparent bg-brand-50 text-brand-600 dark:border-brand-800/30 dark:bg-brand-950/40 dark:text-brand-400"
        >
            <x-heroicon-o-user-group class="h-5 w-5" />
        </div>
    </div>

    <div
        class="shadow-xs flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 dark:border-slate-800 dark:bg-slate-900"
    >
        <div>
            <span
                class="text-[11px] font-semibold uppercase tracking-wider {{ $projectStats['unassigned'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-400 dark:text-slate-400' }} block"
                >{{ __('Unassigned') }}</span
            >
            <div
                class="text-2xl font-extrabold tracking-tight {{ $projectStats['unassigned'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-900 dark:text-white' }} mt-1"
            >
                {{ $projectStats['unassigned'] }}
            </div>
        </div>
        <div
            class="w-10 h-10 rounded-xl {{ $projectStats['unassigned'] > 0 ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-transparent dark:border-rose-800/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-slate-500 border border-transparent dark:border-slate-700' }} flex items-center justify-center shrink-0"
        >
            <x-heroicon-o-exclamation-circle class="h-5 w-5" />
        </div>
    </div>

    <div
        class="shadow-xs flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 dark:border-slate-800 dark:bg-slate-900"
    >
        <div>
            <span
                class="block text-[11px] font-semibold uppercase tracking-wider text-red-500 dark:text-red-400"
                >{{ __('Blocked') }}</span
            >
            <div
                class="text-2xl font-extrabold tracking-tight {{ $projectStats['blocked'] > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }} mt-1"
            >
                {{ $projectStats['blocked'] }}
            </div>
        </div>
        <div
            class="w-10 h-10 rounded-xl {{ $projectStats['blocked'] > 0 ? 'bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 border border-transparent dark:border-red-800/30' : 'bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-slate-500 border border-transparent dark:border-slate-700' }} flex items-center justify-center shrink-0"
        >
            <x-heroicon-o-no-symbol class="h-5 w-5" />
        </div>
    </div>

    <div
        class="shadow-xs col-span-2 flex items-center justify-between rounded-2xl border border-gray-100 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:col-span-1"
    >
        <div>
            <span
                class="block text-[11px] font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400"
                >{{ __('Closed') }}</span
            >
            <div class="mt-1 text-2xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400">
                {{ $projectStats['closed'] }}
            </div>
        </div>
        <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-transparent bg-emerald-50 text-emerald-600 dark:border-emerald-800/30 dark:bg-emerald-950/40 dark:text-emerald-400"
        >
            <x-heroicon-o-check-badge class="h-5 w-5" />
        </div>
    </div>
</div>
