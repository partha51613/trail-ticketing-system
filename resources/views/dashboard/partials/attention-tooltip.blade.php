<div class="group relative inline-flex cursor-help items-center">
    <span
        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-100 text-gray-400 transition-colors group-hover:bg-indigo-50 group-hover:text-indigo-600 dark:bg-slate-800 dark:text-slate-400 dark:group-hover:bg-indigo-950/40 dark:group-hover:text-indigo-400"
    >
        <x-heroicon-o-information-circle class="h-3.5 w-3.5" />
    </span>

    <div
        class="pointer-events-none absolute left-0 top-full z-50 mt-2.5 hidden w-80 rounded-2xl border border-gray-200/90 bg-white shadow-xl transition-all duration-200 group-hover:block dark:border-slate-800 dark:bg-slate-900 sm:left-1/2 sm:-translate-x-1/2"
    >
        <div
            class="flex items-center justify-between rounded-t-2xl border-b border-gray-100 bg-gradient-to-r from-gray-50 to-indigo-50/30 px-4 py-3 dark:border-slate-800 dark:from-slate-850 dark:to-indigo-950/20"
        >
            <div class="flex items-center space-x-2">
                <div class="h-2 w-2 rounded-full bg-indigo-500 ring-2 ring-indigo-100 dark:ring-indigo-950"></div>
                <span
                    class="text-xs font-bold tracking-tight text-gray-900 dark:text-white"
                    >{{ __('Display Criteria') }}</span
                >
            </div>
            <span
                class="inline-flex items-center rounded-full border border-indigo-200/50 bg-indigo-100/70 px-2 py-0.5 font-mono text-[10px] font-semibold capitalize text-indigo-700 dark:border-indigo-800/40 dark:bg-indigo-950/60 dark:text-indigo-300"
            >
                {{ Auth::user()->role }} {{ __('Scope') }}
            </span>
        </div>

        <div class="space-y-2.5 p-4">
            <p class="text-[11px] leading-normal text-gray-500 dark:text-slate-400">
                {{
                    __(
                        'Tickets automatically prioritized for your workspace today:',
                    )
                }}
            </p>

            <ul class="space-y-2 text-xs">
                @if (Auth::user()->isAdmin())
                    <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                        <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400">&bull;</span>
                        <span
                            ><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong> priority active
                            tickets across all projects.</span
                        >
                    </li>
                    <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                        <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400">&bull;</span>
                        <span>Any open ticket requiring immediate admin triage.</span>
                    </li>
                @elseif (Auth::user()->isManager())
                    <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                        <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400">&bull;</span>
                        <span
                            >All active tickets assigned to
                            <strong class="text-gray-900 dark:text-white">you</strong>.</span
                        >
                    </li>
                    <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                        <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400">&bull;</span>
                        <span
                            ><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong> priority tickets
                            in projects you manage.</span
                        >
                    </li>
                @else
                    <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                        <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400">&bull;</span>
                        <span
                            >Active tickets assigned directly to
                            <strong class="text-gray-900 dark:text-white">you</strong>.</span
                        >
                    </li>
                @endif
                <li
                    class="flex items-start gap-2 border-t border-gray-100 pt-1 text-[11px] text-gray-500 dark:border-slate-800 dark:text-slate-400"
                >
                    <x-heroicon-o-bars-arrow-down class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" />
                    <span>{{
                        __(
                            'Ranked by severity (Urgent → Low) then closest due date.',
                        )
                    }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
