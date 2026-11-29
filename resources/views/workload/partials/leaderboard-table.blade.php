<div id="user-workload-table" class="card overflow-hidden hover:shadow-md transition-all duration-200">
    <!-- Header -->
    <div class="h-16 px-6 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between bg-gray-50/50 dark:bg-slate-850/50">
        <div class="flex items-center space-x-2.5">
            <span class="h-2.5 w-2.5 rounded-full bg-brand-500 ring-4 ring-brand-100 dark:ring-brand-950"></span>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('User Workload Leaderboard') }}</h3>

            <!-- Calculation Info Tooltip -->
            <div class="relative group inline-flex items-center cursor-help">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-slate-400 group-hover:bg-brand-50 dark:group-hover:bg-brand-950/40 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                    <x-heroicon-o-information-circle class="w-3.5 h-3.5" />
                </span>
                <div class="absolute left-0 sm:left-1/2 sm:-translate-x-1/2 top-full mt-2.5 hidden group-hover:block w-80 bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 rounded-2xl shadow-xl z-50 pointer-events-none transition-all duration-200">
                    <div class="px-4 py-3 bg-gradient-to-r from-gray-50 to-brand-50/30 dark:from-slate-850 dark:to-brand-950/20 border-b border-gray-100 dark:border-slate-800 rounded-t-2xl flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-900 dark:text-white">{{ __('Workload Calculation') }}</span>
                        <span class="text-[10px] font-semibold text-brand-700 dark:text-brand-300 bg-brand-100/70 dark:bg-brand-950/60 border border-transparent dark:border-brand-800/40 px-2 py-0.5 rounded-full">
                            {{ __('Heaviest → Lightest') }}
                        </span>
                    </div>
                    <div class="p-4 space-y-2 text-xs text-gray-600 dark:text-slate-300">
                        <p>{{ __('Workload is strictly measured as the number of active assigned tickets (New, In Progress, Waiting, Blocked) in non-closed projects.') }}</p>
                        <p class="text-[11px] text-gray-400 dark:text-slate-400 pt-1 border-t border-gray-100 dark:border-slate-800">
                            {{ __('Closed tickets and tickets in closed projects are excluded from active load.') }}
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
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-100 dark:border-slate-800 bg-gray-50/40 dark:bg-slate-850/60">
                    <x-table.th align="center" class="pl-6 w-20">{{ __('Rank') }}</x-table.th>
                    <x-table.th class="min-w-[220px]">{{ __('Team Member') }}</x-table.th>
                    <x-table.th align="center" class="whitespace-nowrap">{{ __('Priority Breakdown') }}</x-table.th>
                    <x-table.th align="right" class="w-44 whitespace-nowrap">{{ __('Active Workload') }}</x-table.th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-sm">
                @forelse ($users as $u)
                    @php
                        $rankClass = match (true) {
                            $u->workload_rank === 1 && $u->active_tickets_count > 0 => 'font-extrabold bg-amber-100 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-700/60 shadow-sm',
                            $u->workload_rank === 2 => 'font-bold bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700',
                            $u->workload_rank === 3 => 'font-bold bg-orange-50 dark:bg-orange-950/40 text-orange-800 dark:text-orange-300 border border-orange-200 dark:border-orange-800/50',
                            default => 'font-medium text-gray-400 dark:text-slate-500',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-slate-800/50 transition-colors group">
                        <!-- Rank -->
                        <td class="py-4 pl-6 pr-3 text-center align-middle whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-xs {{ $rankClass }}">
                                #{{ $u->workload_rank }}
                            </span>
                        </td>

                        <!-- Team Member -->
                        <td class="py-4 px-3 align-middle whitespace-nowrap">
                            <a href="{{ route('tickets.index', ['assigned_to_id' => $u->id]) }}"
                                class="inline-flex items-center gap-2.5 text-sm font-bold text-gray-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">
                                <x-ui.avatar :name="$u->name" size="lg" />
                                <span>{{ $u->name }}</span>
                            </a>
                        </td>

                        <!-- Priority & Health Breakdown -->
                        <td class="py-4 px-3 align-middle text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                @if ($u->urgent_tickets_count > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 dark:bg-red-950/40 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800/50"
                                        title="{{ __('Urgent Tickets') }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        {{ $u->urgent_tickets_count }} {{ __('urgent') }}
                                    </span>
                                @endif

                                @if ($u->high_tickets_count > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50"
                                        title="{{ __('High Priority Tickets') }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        {{ $u->high_tickets_count }} {{ __('high') }}
                                    </span>
                                @endif

                                @if ($u->overdue_tickets_count > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/50"
                                        title="{{ __('Overdue Tickets') }}">
                                        <x-heroicon-m-clock class="w-3 h-3 text-purple-600 dark:text-purple-400" />
                                        {{ $u->overdue_tickets_count }} {{ __('overdue') }}
                                    </span>
                                @endif

                                @if ($u->urgent_tickets_count === 0 && $u->high_tickets_count === 0 && $u->overdue_tickets_count === 0)
                                    <span class="text-xs text-gray-400 dark:text-slate-500 italic">{{ __('Normal') }}</span>
                                @endif
                            </div>
                        </td>

                        <!-- Active Workload -->
                        <td class="py-4 pl-3 pr-6 align-middle text-right whitespace-nowrap">
                            <a href="{{ route('tickets.index', ['assigned_to_id' => $u->id]) }}"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-extrabold {{ $u->active_tickets_count > 0 ? 'bg-gray-900 dark:bg-slate-800 text-white hover:bg-brand-600 dark:hover:bg-brand-500 border border-transparent dark:border-slate-700' : 'bg-gray-100 dark:bg-slate-800/50 text-gray-400 dark:text-slate-500 hover:bg-gray-200 dark:hover:bg-slate-800' }} transition shadow-sm group/btn">
                                <span>{{ $u->active_tickets_count }} {{ __('tickets') }}</span>
                                <x-heroicon-m-chevron-right class="w-3.5 h-3.5 opacity-60 group-hover/btn:translate-x-0.5 transition-transform" />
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
        <div class="p-5 border-t border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900">
            {{ $users->links() }}
        </div>
    @endif
</div>
