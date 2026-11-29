<div class="card overflow-hidden transition-all duration-200 hover:shadow-md">
    <!-- Header -->
    <div
        class="flex h-16 items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 dark:border-slate-800 dark:bg-slate-850"
    >
        <div class="flex items-center space-x-2.5">
            <span class="h-2.5 w-2.5 rounded-full bg-amber-500 ring-4 ring-amber-100 dark:ring-amber-950/60"></span>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Tickets Requiring Attention') }}</h3>

            <!-- Criteria Tooltip -->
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
                            <div
                                class="h-2 w-2 rounded-full bg-indigo-500 ring-2 ring-indigo-100 dark:ring-indigo-950"
                            ></div>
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
                            @if (Auth::user()->role === 'admin')
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400"
                                        >&bull;</span
                                    >
                                    <span
                                        ><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong>
                                        priority active tickets across all projects.</span
                                    >
                                </li>
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400"
                                        >&bull;</span
                                    >
                                    <span>Any open ticket requiring immediate admin triage.</span>
                                </li>
                            @elseif (Auth::user()->role === 'manager')
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400"
                                        >&bull;</span
                                    >
                                    <span
                                        >All active tickets assigned to
                                        <strong class="text-gray-900 dark:text-white">you</strong>.</span
                                    >
                                </li>
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400"
                                        >&bull;</span
                                    >
                                    <span
                                        ><strong class="text-gray-900 dark:text-white">Urgent &amp; High</strong>
                                        priority tickets in projects you manage.</span
                                    >
                                </li>
                            @else
                                <li class="flex items-start gap-2 text-gray-700 dark:text-slate-300">
                                    <span class="mt-0.5 shrink-0 font-bold text-indigo-500 dark:text-indigo-400"
                                        >&bull;</span
                                    >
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
        </div>

        <a
            href="{{ route('tickets.assigned-to-me') }}"
            class="group flex items-center text-xs font-semibold text-indigo-600 transition hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"
        >
            {{ __('View all') }}
            <x-heroicon-m-chevron-right class="ml-1 h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
        </a>
    </div>

    @if ($attentionTickets->isEmpty())
        <div class="py-16 text-center">
            <div
                class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full border border-emerald-100 bg-emerald-50 text-emerald-600 dark:border-emerald-800/40 dark:bg-emerald-950/50 dark:text-emerald-400"
            >
                <x-heroicon-o-check class="h-6 w-6" />
            </div>
            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">{{ __('All clear!') }}</h4>
            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">{{ __('No urgent or assigned tickets pending right now.') }}</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/40 dark:border-slate-800 dark:bg-slate-850/60">
                        <x-table.th class="w-28 pl-6">{{ __('Ticket') }}</x-table.th>
                        <x-table.th>{{ __('Title & Project') }}</x-table.th>
                        <x-table.th class="w-36 whitespace-nowrap">{{ __('Assignee') }}</x-table.th>
                        <x-table.th class="w-32 whitespace-nowrap">{{ __('Due Date') }}</x-table.th>
                        <x-table.th align="center" class="w-24">{{ __('Priority') }}</x-table.th>
                        <x-table.th align="right" class="w-36">{{ __('Status') }}</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm dark:divide-slate-800">
                    @foreach ($attentionTickets as $ticket)
                        <tr
                            x-data="attentionTicket({ status: '{{ $ticket->status }}' })"
                            x-show="!isRemoved"
                            x-transition:leave="transition ease-out duration-300"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="group transition-colors hover:bg-gray-50/70 dark:hover:bg-slate-800/50"
                        >
                            <!-- Ticket Code & Overdue Flag -->
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 align-middle">
                                <div class="flex items-center gap-1.5">
                                    <a
                                        href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-100 px-2 py-0.5 font-mono text-xs font-semibold text-gray-700 shadow-sm transition-colors hover:bg-gray-200/80 hover:text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white"
                                    >
                                        {{ $ticket->reference_code }}
                                    </a>
                                    @if ($ticket->is_overdue)
                                        <span
                                            class="inline-flex items-center rounded border border-red-200/50 bg-red-100 px-1.5 py-0.5 text-[10px] font-semibold text-red-700 dark:border-red-800/40 dark:bg-red-950/60 dark:text-red-300"
                                        >
                                            !
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Title & Project -->
                            <td class="max-w-xs px-3 py-4 align-middle sm:max-w-sm">
                                <a
                                    href="{{ route('tickets.show', $ticket) }}"
                                    class="line-clamp-1 block font-semibold text-gray-900 transition-colors hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400"
                                >
                                    {{ preg_replace('/\s*#\d+$/', '', $ticket->title) }}
                                </a>
                                <span class="text-xs font-medium text-gray-400 dark:text-slate-500">
                                    {{ __('in') }}
                                    <strong
                                        class="font-medium text-gray-600 dark:text-slate-300"
                                        >{{ $ticket->project?->name ?? __('General') }}</strong
                                    >
                                </span>
                            </td>

                            <!-- Assignee -->
                            <td
                                class="whitespace-nowrap px-3 py-4 align-middle text-xs text-gray-700 dark:text-slate-300"
                            >
                                <div class="flex items-center gap-2">
                                    <x-ui.avatar :name="$ticket->assignedTo?->name" size="sm" />
                                    <span
                                        class="max-w-[110px] truncate"
                                        >{{ $ticket->assignedTo?->name ?? __('Unassigned') }}</span
                                    >
                                </div>
                            </td>

                            <!-- Due Date -->
                            <td
                                class="whitespace-nowrap px-3 py-4 align-middle text-xs text-gray-500 dark:text-slate-400"
                            >
                                @if ($ticket->due_date)
                                    <span
                                        class="{{ $ticket->is_overdue ? 'text-red-600 dark:text-red-400 font-semibold' : '' }}"
                                    >
                                        {{ $ticket->due_date->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400 dark:text-slate-600">{{ __('None') }}</span>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td class="whitespace-nowrap px-3 py-4 text-center align-middle">
                                <x-ticket.priority-badge :priority="$ticket->priority" size="pill" />
                            </td>

                            <!-- Status Quick Transition -->
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right align-middle">
                                <div class="relative inline-block text-left">
                                    <button
                                        type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        :disabled="isUpdating"
                                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold shadow-sm transition-all duration-150 disabled:opacity-60"
                                        :class="statusClasses()"
                                        title="{{ __('Click to transition status') }}"
                                    >
                                        <template x-if="isUpdating">
                                            <x-heroicon-m-arrow-path
                                                class="-ml-0.5 mr-1 h-3 w-3 animate-spin text-current"
                                            />
                                        </template>
                                        <template x-if="!isUpdating">
                                            <span class="h-1.5 w-1.5 rounded-full" :class="statusDot()"></span>
                                        </template>

                                        <span x-text="statusLabel()"></span>
                                        <x-heroicon-m-chevron-down
                                            class="ml-0.5 h-3 w-3 text-gray-400 dark:text-slate-400"
                                        />
                                    </button>

                                    <div
                                        x-show="open"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        class="absolute right-0 z-30 mt-2 w-44 origin-top-right divide-y divide-gray-100 rounded-xl bg-white shadow-lg ring-1 ring-black/5 focus:outline-none dark:divide-slate-700/60 dark:bg-slate-800 dark:ring-white/10"
                                    >
                                        <div
                                            class="px-3 py-2 text-left text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-400"
                                        >
                                            {{ __('Quick Transition') }}
                                        </div>
                                        <div class="py-1">
                                            <template x-for="target in allowedTransitions()" :key="target">
                                                <button
                                                    type="button"
                                                    @click="transition(target, '{{ route('tickets.transition', $ticket) }}')"
                                                    class="flex w-full items-center gap-2 px-3 py-1.5 text-left text-xs text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-700 dark:text-slate-200 dark:hover:bg-slate-700/60 dark:hover:text-indigo-300"
                                                >
                                                    <span
                                                        class="h-2 w-2 rounded-full"
                                                        :class="{
                                                            'bg-brand-500': target === 'in_progress',
                                                            'bg-purple-500': target === 'waiting',
                                                            'bg-red-500': target === 'blocked',
                                                            'bg-emerald-500': target === 'closed',
                                                            'bg-blue-500': target === 'new',
                                                        }"
                                                    ></span>
                                                    <span
                                                        x-text="
                                                            'Mark as ' +
                                                            target
                                                                .replace('_', ' ')
                                                                .replace(/\b\w/g, (l) => l.toUpperCase())
                                                        "
                                                    ></span>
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
