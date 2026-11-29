<div id="user-workload-table" class="card overflow-hidden transition-all duration-200 hover:shadow-md">
    <!-- Header -->
    <div
        class="flex h-16 items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 dark:border-slate-800 dark:bg-slate-850/50"
    >
        <div class="flex items-center space-x-2.5">
            <span class="h-2.5 w-2.5 rounded-full bg-brand-500 ring-4 ring-brand-100 dark:ring-brand-950"></span>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('User Workload Leaderboard') }}</h3>

            <!-- Calculation Info Tooltip -->
            <div class="group relative inline-flex cursor-help items-center">
                <span
                    class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-100 text-gray-400 transition-colors group-hover:bg-brand-50 group-hover:text-brand-600 dark:bg-slate-800 dark:text-slate-400 dark:group-hover:bg-brand-950/40 dark:group-hover:text-brand-400"
                >
                    <x-heroicon-o-information-circle class="h-3.5 w-3.5" />
                </span>
                <div
                    class="pointer-events-none absolute left-0 top-full z-50 mt-2.5 hidden w-80 rounded-2xl border border-gray-200/90 bg-white shadow-xl transition-all duration-200 group-hover:block dark:border-slate-800 dark:bg-slate-900 sm:left-1/2 sm:-translate-x-1/2"
                >
                    <div
                        class="flex items-center justify-between rounded-t-2xl border-b border-gray-100 bg-gradient-to-r from-gray-50 to-brand-50/30 px-4 py-3 dark:border-slate-800 dark:from-slate-850 dark:to-brand-950/20"
                    >
                        <span
                            class="text-xs font-bold text-gray-900 dark:text-white"
                            >{{ __('Workload Calculation') }}</span
                        >
                        <span
                            class="rounded-full border border-transparent bg-brand-100/70 px-2 py-0.5 text-[10px] font-semibold text-brand-700 dark:border-brand-800/40 dark:bg-brand-950/60 dark:text-brand-300"
                        >
                            {{ __('Heaviest → Lightest') }}
                        </span>
                    </div>
                    <div class="space-y-2 p-4 text-xs text-gray-600 dark:text-slate-300">
                        <p>{{
                            __(
                                'Workload is strictly measured as the number of active assigned tickets (New, In Progress, Waiting, Blocked) in non-closed projects.',
                            )
                        }}</p>
                        <p class="border-t border-gray-100 pt-1 text-[11px] text-gray-400 dark:border-slate-800 dark:text-slate-400">
                            {{
                                __(
                                    'Closed tickets and tickets in closed projects are excluded from active load.',
                                )
                            }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <span class="text-xs font-medium text-gray-400 dark:text-slate-400">
            {{ $allUsersCount }} {{ __('Team Members') }}
        </span>
    </div>

    <!-- Leaderboard Table -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/40 dark:border-slate-800 dark:bg-slate-850/60">
                    <x-table.th align="center" class="w-20 pl-6">{{ __('Rank') }}</x-table.th>
                    <x-table.th class="min-w-[220px]">{{ __('Team Member') }}</x-table.th>
                    <x-table.th align="center" class="whitespace-nowrap">{{ __('Priority Breakdown') }}</x-table.th>
                    <x-table.th align="right" class="w-44 whitespace-nowrap">{{ __('Active Workload') }}</x-table.th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm dark:divide-slate-800">
                @forelse ($users as $u)
                    @php
                        $rankClass = match (true) {
                            $u->workload_rank === 1 && $u->active_tickets_count > 0
                                => 'font-extrabold bg-amber-100 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-700/60 shadow-sm',
                            $u->workload_rank === 2
                                => 'font-bold bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700',
                            $u->workload_rank === 3
                                => 'font-bold bg-orange-50 dark:bg-orange-950/40 text-orange-800 dark:text-orange-300 border border-orange-200 dark:border-orange-800/50',
                            default => 'font-medium text-gray-400 dark:text-slate-500',
                        };
                    @endphp
                    <tr class="group transition-colors hover:bg-gray-50/70 dark:hover:bg-slate-800/50">
                        <!-- Rank -->
                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-center align-middle">
                            <span
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs {{ $rankClass }}"
                            >
                                #{{ $u->workload_rank }}
                            </span>
                        </td>

                        <!-- Team Member -->
                        <td class="whitespace-nowrap px-3 py-4 align-middle">
                            <a
                                href="{{ route('tickets.index', ['assigned_to_id' => $u->id]) }}"
                                class="inline-flex items-center gap-2.5 text-sm font-bold text-gray-900 transition group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-400"
                            >
                                <x-ui.avatar :name="$u->name" size="lg" />
                                <span>{{ $u->name }}</span>
                            </a>
                        </td>

                        <!-- Priority & Health Breakdown -->
                        <td class="whitespace-nowrap px-3 py-4 text-center align-middle">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                @if ($u->urgent_tickets_count > 0)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 dark:border-red-800/50 dark:bg-red-950/40 dark:text-red-300"
                                        title="{{ __('Urgent Tickets') }}"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        {{ $u->urgent_tickets_count }} {{ __('urgent') }}
                                    </span>
                                @endif

                                @if ($u->high_tickets_count > 0)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-300"
                                        title="{{ __('High Priority Tickets') }}"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $u->high_tickets_count }} {{ __('high') }}
                                    </span>
                                @endif

                                @if ($u->overdue_tickets_count > 0)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-purple-200 bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:border-purple-800/50 dark:bg-purple-950/40 dark:text-purple-300"
                                        title="{{ __('Overdue Tickets') }}"
                                    >
                                        <x-heroicon-m-clock class="h-3 w-3 text-purple-600 dark:text-purple-400" />
                                        {{ $u->overdue_tickets_count }} {{ __('overdue') }}
                                    </span>
                                @endif

                                @if ($u->urgent_tickets_count === 0 && $u->high_tickets_count === 0 && $u->overdue_tickets_count === 0)
                                    <span
                                        class="text-xs italic text-gray-400 dark:text-slate-500"
                                        >{{ __('Normal') }}</span
                                    >
                                @endif
                            </div>
                        </td>

                        <!-- Active Workload -->
                        <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right align-middle">
                            <a
                                href="{{ route('tickets.index', ['assigned_to_id' => $u->id]) }}"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-extrabold {{ $u->active_tickets_count > 0 ? 'bg-gray-900 dark:bg-slate-800 text-white hover:bg-brand-600 dark:hover:bg-brand-500 border border-transparent dark:border-slate-700' : 'bg-gray-100 dark:bg-slate-800/50 text-gray-400 dark:text-slate-500 hover:bg-gray-200 dark:hover:bg-slate-800' }} transition shadow-sm group/btn"
                            >
                                <span>{{ $u->active_tickets_count }} {{ __('tickets') }}</span>
                                <x-heroicon-m-chevron-right
                                    class="h-3.5 w-3.5 opacity-60 transition-transform group-hover/btn:translate-x-0.5"
                                />
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-16 text-center text-sm text-gray-500 dark:text-slate-400">
                            {{ __('No team members found.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="border-t border-gray-100 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            {{ $users->links() }}
        </div>
    @endif
</div>
