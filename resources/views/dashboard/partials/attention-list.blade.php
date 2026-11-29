<div class="card overflow-hidden hover:shadow-md transition-all duration-200">
    <!-- Header -->
    <div class="h-16 px-6 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between bg-gray-50/50 dark:bg-slate-850">
        <div class="flex items-center space-x-2.5">
            <span class="h-2.5 w-2.5 rounded-full bg-amber-500 ring-4 ring-amber-100 dark:ring-amber-950/60"></span>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Tickets Requiring Attention') }}</h3>

            <!-- Criteria Tooltip -->
            <div class="relative group inline-flex items-center cursor-help">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-slate-400 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-950/40 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                    <x-heroicon-o-information-circle class="w-3.5 h-3.5" />
                </span>

                <div class="absolute left-0 sm:left-1/2 sm:-translate-x-1/2 top-full mt-2.5 hidden group-hover:block w-80 bg-white dark:bg-slate-900 border border-gray-200/90 dark:border-slate-800 rounded-2xl shadow-xl z-50 pointer-events-none transition-all duration-200">
                    <div class="px-4 py-3 bg-gradient-to-r from-gray-50 to-indigo-50/30 dark:from-slate-850 dark:to-indigo-950/20 border-b border-gray-100 dark:border-slate-800 rounded-t-2xl flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 rounded-full bg-indigo-500 ring-2 ring-indigo-100 dark:ring-indigo-950"></div>
                            <span class="text-xs font-bold text-gray-900 dark:text-white tracking-tight">{{ __('Display Criteria') }}</span>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-100/70 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 capitalize font-mono border border-indigo-200/50 dark:border-indigo-800/40">
                            {{ Auth::user()->role }} {{ __('Scope') }}
                        </span>
                    </div>

                    <div class="p-4 space-y-2.5">
                        <p class="text-[11px] text-gray-500 dark:text-slate-400 leading-normal">
                            {{ __('Tickets automatically prioritized for your workspace today:') }}
                        </p>

                        <ul class="space-y-2 text-xs">
                            @if (Auth::user()->role === 'admin')
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="text-indigo-500 dark:text-indigo-400 font-bold shrink-0 mt-0.5">&bull;</span>
                                    <span><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong> priority active tickets across all projects.</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="text-indigo-500 dark:text-indigo-400 font-bold shrink-0 mt-0.5">&bull;</span>
                                    <span>Any open ticket requiring immediate admin triage.</span>
                                </li>
                            @elseif (Auth::user()->role === 'manager')
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="text-indigo-500 dark:text-indigo-400 font-bold shrink-0 mt-0.5">&bull;</span>
                                    <span>All active tickets assigned to <strong class="text-gray-900 dark:text-white">you</strong>.</span>
                                </li>
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="text-indigo-500 dark:text-indigo-400 font-bold shrink-0 mt-0.5">&bull;</span>
                                    <span><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong> priority tickets in projects you manage.</span>
                                </li>
                            @else
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="text-indigo-500 dark:text-indigo-400 font-bold shrink-0 mt-0.5">&bull;</span>
                                    <span>Active tickets assigned directly to <strong class="text-gray-900 dark:text-white">you</strong>.</span>
                                </li>
                            @endif
                            <li class="flex items-start gap-2 text-gray-500 dark:text-slate-400 text-[11px] pt-1 border-t border-gray-100 dark:border-slate-800">
                                <x-heroicon-o-bars-arrow-down class="w-3.5 h-3.5 text-amber-500 shrink-0 mt-0.5" />
                                <span>{{ __('Ranked by severity (Urgent → Low) then closest due date.') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('tickets.assigned-to-me') }}"
            class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition flex items-center group">
            {{ __('View all') }}
            <x-heroicon-m-chevron-right class="w-3.5 h-3.5 ml-1 group-hover:translate-x-0.5 transition-transform" />
        </a>
    </div>

    @if ($attentionTickets->isEmpty())
        <div class="py-16 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 mb-3 border border-emerald-100 dark:border-emerald-800/40">
                <x-heroicon-o-check class="w-6 h-6" />
            </div>
            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">{{ __('All clear!') }}</h4>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">{{ __('No urgent or assigned tickets pending right now.') }}</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-slate-800 bg-gray-50/40 dark:bg-slate-850/60">
                        <x-table.th class="pl-6 w-28">{{ __('Ticket') }}</x-table.th>
                        <x-table.th>{{ __('Title & Project') }}</x-table.th>
                        <x-table.th class="w-36 whitespace-nowrap">{{ __('Assignee') }}</x-table.th>
                        <x-table.th class="w-32 whitespace-nowrap">{{ __('Due Date') }}</x-table.th>
                        <x-table.th align="center" class="w-24">{{ __('Priority') }}</x-table.th>
                        <x-table.th align="right" class="w-36">{{ __('Status') }}</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-sm">
                    @foreach ($attentionTickets as $ticket)
                        <tr x-data="attentionTicket({ status: '{{ $ticket->status }}' })"
                            x-show="!isRemoved"
                            x-transition:leave="transition ease-out duration-300"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="hover:bg-gray-50/70 dark:hover:bg-slate-800/50 transition-colors group">

                            <!-- Ticket Code & Overdue Flag -->
                            <td class="py-4 pl-6 pr-3 whitespace-nowrap align-middle">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-mono font-semibold bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700 hover:bg-gray-200/80 dark:hover:bg-slate-700 hover:text-gray-900 dark:hover:text-white transition-colors shadow-sm">
                                        {{ $ticket->reference_code }}
                                    </a>
                                    @if ($ticket->is_overdue)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-red-100 dark:bg-red-950/60 text-red-700 dark:text-red-300 border border-red-200/50 dark:border-red-800/40">
                                            !
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Title & Project -->
                            <td class="py-4 px-3 max-w-xs sm:max-w-sm align-middle">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                    class="font-semibold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors line-clamp-1 block">
                                    {{ preg_replace('/\s*#\d+$/', '', $ticket->title) }}
                                </a>
                                <span class="text-xs text-gray-400 dark:text-slate-500 font-medium">
                                    {{ __('in') }} <strong class="text-gray-600 dark:text-slate-300 font-medium">{{ $ticket->project?->name ?? __('General') }}</strong>
                                </span>
                            </td>

                            <!-- Assignee -->
                            <td class="py-4 px-3 whitespace-nowrap text-xs text-gray-700 dark:text-slate-300 align-middle">
                                <div class="flex items-center gap-2">
                                    <x-ui.avatar :name="$ticket->assignedTo?->name" size="sm" />
                                    <span class="truncate max-w-[110px]">{{ $ticket->assignedTo?->name ?? __('Unassigned') }}</span>
                                </div>
                            </td>

                            <!-- Due Date -->
                            <td class="py-4 px-3 whitespace-nowrap text-xs text-gray-500 dark:text-slate-400 align-middle">
                                @if ($ticket->due_date)
                                    <span class="{{ $ticket->is_overdue ? 'text-red-600 dark:text-red-400 font-semibold' : '' }}">
                                        {{ $ticket->due_date->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="text-gray-400 dark:text-slate-600 italic">{{ __('None') }}</span>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="py-4 px-3 whitespace-nowrap text-center align-middle">
                                <x-ticket.priority-badge :priority="$ticket->priority" size="pill" />
                            </td>

                            <!-- Status Quick Transition -->
                            <td class="py-4 pl-3 pr-6 whitespace-nowrap text-right align-middle">
                                <div class="relative inline-block text-left">
                                    <button type="button" @click="open = !open" @click.away="open = false"
                                        :disabled="isUpdating"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border transition-all duration-150 shadow-sm disabled:opacity-60"
                                        :class="statusClasses()"
                                        title="{{ __('Click to transition status') }}">

                                        <template x-if="isUpdating">
                                            <x-heroicon-m-arrow-path class="animate-spin -ml-0.5 mr-1 h-3 w-3 text-current" />
                                        </template>
                                        <template x-if="!isUpdating">
                                            <span class="w-1.5 h-1.5 rounded-full" :class="statusDot()"></span>
                                        </template>

                                        <span x-text="statusLabel()"></span>
                                        <x-heroicon-m-chevron-down class="w-3 h-3 text-gray-400 dark:text-slate-400 ml-0.5" />
                                    </button>

                                    <div x-show="open" x-cloak
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        class="origin-top-right absolute right-0 mt-2 w-44 rounded-xl shadow-lg bg-white dark:bg-slate-800 ring-1 ring-black/5 dark:ring-white/10 divide-y divide-gray-100 dark:divide-slate-700/60 focus:outline-none z-30">
                                        <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-400 text-left">
                                            {{ __('Quick Transition') }}
                                        </div>
                                        <div class="py-1">
                                            <template x-for="target in allowedTransitions()" :key="target">
                                                <button type="button"
                                                    @click="transition(target, '{{ route('tickets.transition', $ticket) }}')"
                                                    class="w-full text-left px-3 py-1.5 text-xs text-gray-700 dark:text-slate-200 hover:bg-indigo-50 dark:hover:bg-slate-700/60 hover:text-indigo-700 dark:hover:text-indigo-300 flex items-center gap-2 transition">
                                                    <span class="w-2 h-2 rounded-full"
                                                        :class="{
                                                            'bg-brand-500': target === 'in_progress',
                                                            'bg-purple-500': target === 'waiting',
                                                            'bg-red-500': target === 'blocked',
                                                            'bg-emerald-500': target === 'closed',
                                                            'bg-blue-500': target === 'new'
                                                        }"></span>
                                                    <span x-text="'Mark as ' + target.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
