<div
    id="tickets-table"
    x-data="ticketFilter({
    tab: '{{ $tab }}',
    search: '{{ request('search') }}',
    status: '{{ request('status') }}',
    priority: '{{ request('priority') }}',
    sort: '{{ $sort }}',
    direction: '{{ $direction }}',
    hasSort: true
})"
    class="card overflow-hidden"
>
    @include ('projects.partials.tickets-filter-toolbar')

    @if ($tickets->isEmpty())
        <div class="p-12 text-center">
            <div
                class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-xl border border-transparent bg-gray-100 text-gray-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500"
            >
                <x-heroicon-o-ticket class="h-6 w-6" />
            </div>
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('No tickets found') }}</h4>
            <p class="mx-auto mt-1 max-w-sm text-xs text-gray-500 dark:text-slate-400">
                {{
                    __(
                        'No tickets match your filter criteria or none have been opened under this project.',
                    )
                }}
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50 dark:border-slate-800 dark:bg-slate-850/60">
                        <x-table.th sortable="id" class="pl-6">{{ __('ID') }}</x-table.th>
                        <x-table.th sortable="title">{{ __('Title') }}</x-table.th>
                        <x-table.th sortable="status">{{ __('Status') }}</x-table.th>
                        <x-table.th sortable="priority">{{ __('Priority') }}</x-table.th>
                        <x-table.th>{{ __('Assignee') }}</x-table.th>
                        <x-table.th sortable="due_date">{{ __('Due Date') }}</x-table.th>
                        <x-table.th align="right">{{ __('Action') }}</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm dark:divide-slate-800">
                    @foreach ($tickets as $ticket)
                        <tr class="group transition-colors hover:bg-gray-50/70 dark:hover:bg-slate-800/50">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                <a
                                    href="{{ route('tickets.show', $ticket) }}"
                                    class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-100 px-2 py-0.5 font-mono text-xs font-semibold text-gray-700 shadow-sm transition-colors hover:bg-gray-200/80 hover:text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white"
                                >
                                    {{ $ticket->reference_code }}
                                </a>
                            </td>

                            <td class="max-w-md px-3 py-4">
                                <a
                                    href="{{ route('tickets.show', $ticket) }}"
                                    class="line-clamp-1 block font-semibold text-gray-900 transition-colors group-hover:text-brand-600 dark:text-white dark:group-hover:text-brand-400"
                                >
                                    {{ preg_replace('/\s*#\d+$/', '', $ticket->title) }}
                                </a>
                                <span class="text-xs text-gray-400 dark:text-slate-500">
                                    {{ __('by') }}
                                    <span
                                        class="text-gray-600 dark:text-slate-300"
                                        >{{ $ticket->creator?->name ?? __('Unknown') }}</span
                                    >
                                    &bull; {{ $ticket->created_at->diffForHumans() }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-3 py-4">
                                <x-ticket.status-badge :status="$ticket->status" />
                            </td>

                            <td class="whitespace-nowrap px-3 py-4">
                                <x-ticket.priority-badge :priority="$ticket->priority" />
                            </td>

                            <td class="whitespace-nowrap px-3 py-4">
                                @if ($ticket->assignedTo)
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar :name="$ticket->assignedTo->name" size="md" />
                                        <span class="text-xs font-medium text-gray-700 dark:text-slate-300">
                                            {{ $ticket->assignedTo->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-xs font-semibold italic text-rose-600 dark:text-rose-400">
                                        {{ __('Unassigned') }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-3 py-4 text-xs">
                                @if ($ticket->due_date)
                                    <div class="flex items-center gap-1.5">
                                        <span
                                            class="font-medium {{ $ticket->is_overdue ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-gray-600 dark:text-slate-400' }}"
                                        >
                                            {{ $ticket->due_date->format('M d, Y') }}
                                        </span>
                                        @if ($ticket->is_overdue)
                                            <span
                                                class="inline-flex items-center rounded border border-rose-200/60 bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-tight text-rose-700 dark:border-rose-800/40 dark:bg-rose-950/60 dark:text-rose-300"
                                            >
                                                {{ __('OVERDUE') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-slate-600">&mdash;</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                @if ($ticket->trashed())
                                    @can ('restore', $ticket)
                                        <form
                                            action="{{ route('tickets.restore', $ticket->id) }}"
                                            method="POST"
                                            class="inline-block"
                                            id="restore-ticket-form-{{ $ticket->id }}"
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
                                                    form: 'restore-ticket-form-{{ $ticket->id }}'
                                                })"
                                                class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 shadow-sm transition-all hover:bg-emerald-100 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                                                title="{{ __('Restore Ticket') }}"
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
                                        class="inline-flex items-center justify-center rounded-xl border border-gray-200/90 bg-white p-2 text-gray-500 shadow-sm transition-all hover:border-brand-300 hover:bg-brand-50 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400 dark:hover:border-brand-800/50 dark:hover:bg-brand-950/40 dark:hover:text-brand-400"
                                        title="{{ __('View Ticket') }}"
                                    >
                                        <x-heroicon-m-arrow-up-right class="h-4 w-4" />
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-5 dark:border-slate-800">{{ $tickets->links() }}</div>
    @endif
</div>
