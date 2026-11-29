<div
    id="tickets-table"
    class="shadow-xs scroll-mt-6 overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-slate-800 dark:bg-slate-900"
>
    @if ($tickets->isEmpty())
        <div class="p-12 text-center">
            <div
                class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-gray-100 bg-gray-50 text-gray-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500"
            >
                <x-heroicon-o-ticket class="h-6 w-6" />
            </div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('No tickets found') }}</h3>
            <p class="mx-auto mt-1 max-w-sm text-xs text-gray-500 dark:text-slate-400">
                {{
                    __(
                        'Try adjusting your filter criteria or create a new ticket to get started.',
                    )
                }}
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50 dark:border-slate-800 dark:bg-slate-850/60">
                        <x-table.th class="pl-6">{{ __('Key') }}</x-table.th>
                        <x-table.th>{{ __('Title') }}</x-table.th>
                        <x-table.th>{{ __('Project') }}</x-table.th>
                        <x-table.th>{{ __('Status') }}</x-table.th>
                        <x-table.th>{{ __('Priority') }}</x-table.th>
                        <x-table.th>{{ __('Assignee') }}</x-table.th>
                        <x-table.th>{{ __('Due Date') }}</x-table.th>
                        <x-table.th align="right">{{ __('Action') }}</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm dark:divide-slate-800">
                    @foreach ($tickets as $ticket)
                        <tr class="group transition-colors hover:bg-gray-50/70 dark:hover:bg-slate-800/50">
                            <!-- Reference Code -->
                            <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                <a
                                    href="{{ route('tickets.show', $ticket) }}"
                                    class="inline-flex items-center rounded-md border border-amber-200/80 bg-amber-50 px-2 py-0.5 font-mono text-xs font-bold text-amber-800 transition-colors hover:bg-amber-100 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-300 dark:hover:bg-amber-900/60"
                                >
                                    {{ $ticket->reference_code }}
                                </a>
                            </td>

                            <!-- Title & Author -->
                            <td class="max-w-xs px-3 py-4 sm:max-w-md">
                                <a
                                    href="{{ route('tickets.show', $ticket) }}"
                                    class="line-clamp-1 block font-semibold text-gray-900 transition-colors group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-400"
                                >
                                    {{ $ticket->title }}
                                </a>
                                <span class="text-xs text-gray-400 dark:text-slate-500">
                                    {{ __('by') }}
                                    <span
                                        class="text-gray-600 dark:text-slate-300"
                                        >{{ $ticket->creator?->name ?? __('Unknown') }}</span
                                    >
                                    &bull;
                                    <span title="@ist($ticket->created_at)" class="cursor-help">
                                        {{ $ticket->created_at->diffForHumans() }}
                                    </span>
                                </span>
                            </td>

                            <!-- Project -->
                            <td class="whitespace-nowrap px-3 py-4">
                                <a
                                    href="{{ route('projects.show', $ticket->project) }}"
                                    class="inline-flex items-center rounded-md border border-gray-200/60 bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-200/70 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                                >
                                    {{ $ticket->project->name }}
                                </a>
                            </td>

                            <!-- Status Badge -->
                            <td class="whitespace-nowrap px-3 py-4">
                                <x-ticket.status-badge :status="$ticket->status" />
                            </td>

                            <!-- Priority Badge -->
                            <td class="whitespace-nowrap px-3 py-4">
                                <x-ticket.priority-badge :priority="$ticket->priority" />
                            </td>

                            <!-- Assignee -->
                            <td class="whitespace-nowrap px-3 py-4">
                                @if ($ticket->assignedTo)
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar :name="$ticket->assignedTo->name" size="md" />
                                        <span
                                            class="max-w-[120px] truncate text-xs font-medium text-gray-700 dark:text-slate-300"
                                        >
                                            {{ $ticket->assignedTo->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-xs font-semibold italic text-rose-600 dark:text-rose-400">
                                        {{ __('Unassigned') }}
                                    </span>
                                @endif
                            </td>

                            <!-- Due Date -->
                            <td class="whitespace-nowrap px-3 py-4 text-xs">
                                @if ($ticket->due_date)
                                    <div class="flex items-center gap-1.5">
                                        <span
                                            title="{{ $ticket->due_date->endOfDay()->diffForHumans() }}"
                                            class="cursor-help font-medium text-gray-600 dark:text-slate-400"
                                        >
                                            {{ $ticket->due_date->format('M d, Y') }}
                                        </span>
                                        @if ($ticket->is_overdue)
                                            <span
                                                class="rounded border border-red-200/50 bg-red-100 px-1.5 py-0.5 text-[10px] font-bold text-red-700 dark:border-red-800/40 dark:bg-red-950/60 dark:text-red-300"
                                            >
                                                {{ __('OVERDUE') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-slate-600">&mdash;</span>
                                @endif
                            </td>

                            <!-- Action Link / Restore Action -->
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                @if ($ticket->trashed())
                                    @can ('restore', $ticket)
                                        <form
                                            action="{{ route('tickets.restore', $ticket->id) }}"
                                            method="POST"
                                            class="inline-block"
                                            id="restore-ticket-index-{{ $ticket->id }}"
                                        >
                                            @csrf
                                            @method ('PATCH')
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm-modal', {
                                                    title: '{{ __('Restore Ticket?') }}',
                                                    message: '{{ __('Are you sure you want to restore this ticket to active status?') }}',
                                                    confirmText: '{{ __('Restore') }}',
                                                    isDanger: false,
                                                    form: 'restore-ticket-index-{{ $ticket->id }}'
                                                })"
                                                class="shadow-xs inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition-all hover:bg-emerald-100 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                                            >
                                                <x-heroicon-m-arrow-path
                                                    class="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400"
                                                />
                                                <span>{{ __('Restore') }}</span>
                                            </button>
                                        </form>
                                    @endcan
                                @else
                                    <a
                                        href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-gray-200/80 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 transition-all hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:border-brand-800/50 dark:hover:bg-brand-950/40 dark:hover:text-brand-400"
                                    >
                                        <span>{{ __('View') }}</span>
                                        <x-heroicon-m-arrow-up-right class="h-3.5 w-3.5" />
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Sliding Window -->
        <div class="border-t border-gray-100 p-5 dark:border-slate-800">{{ $tickets->links() }}</div>
    @endif
</div>
