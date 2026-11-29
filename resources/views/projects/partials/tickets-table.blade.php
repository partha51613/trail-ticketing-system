<div id="tickets-table" x-data="ticketFilter({
    tab: '{{ $tab }}',
    search: '{{ request('search') }}',
    status: '{{ request('status') }}',
    priority: '{{ request('priority') }}',
    sort: '{{ $sort }}',
    direction: '{{ $direction }}',
    hasSort: true
})" class="card overflow-hidden">

    @include('projects.partials.tickets-filter-toolbar')

    @if ($tickets->isEmpty())
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-slate-500 mb-3 border border-transparent dark:border-slate-700">
                <x-heroicon-o-ticket class="w-6 h-6" />
            </div>
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('No tickets found') }}</h4>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
                {{ __('No tickets match your filter criteria or none have been opened under this project.') }}
            </p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-850/60">
                        <x-table.th sortable="id" class="pl-6">{{ __('ID') }}</x-table.th>
                        <x-table.th sortable="title">{{ __('Title') }}</x-table.th>
                        <x-table.th sortable="status">{{ __('Status') }}</x-table.th>
                        <x-table.th sortable="priority">{{ __('Priority') }}</x-table.th>
                        <x-table.th>{{ __('Assignee') }}</x-table.th>
                        <x-table.th sortable="due_date">{{ __('Due Date') }}</x-table.th>
                        <x-table.th align="right">{{ __('Action') }}</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800 text-sm">
                    @foreach ($tickets as $ticket)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-slate-800/50 transition-colors group">
                            <td class="py-4 pl-6 pr-3 whitespace-nowrap">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                    class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-mono font-semibold bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-700 hover:bg-gray-200/80 dark:hover:bg-slate-700 hover:text-gray-900 dark:hover:text-white transition-colors shadow-sm">
                                    {{ $ticket->reference_code }}
                                </a>
                            </td>

                            <td class="py-4 px-3 max-w-md">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                    class="font-semibold text-gray-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors line-clamp-1 block">
                                    {{ preg_replace('/\s*#\d+$/', '', $ticket->title) }}
                                </a>
                                <span class="text-xs text-gray-400 dark:text-slate-500">
                                    {{ __('by') }} <span class="text-gray-600 dark:text-slate-300">{{ $ticket->creator?->name ?? __('Unknown') }}</span>
                                    &bull; {{ $ticket->created_at->diffForHumans() }}
                                </span>
                            </td>

                            <td class="py-4 px-3 whitespace-nowrap">
                                <x-ticket.status-badge :status="$ticket->status" />
                            </td>

                            <td class="py-4 px-3 whitespace-nowrap">
                                <x-ticket.priority-badge :priority="$ticket->priority" />
                            </td>

                            <td class="py-4 px-3 whitespace-nowrap">
                                @if ($ticket->assignedTo)
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar :name="$ticket->assignedTo->name" size="md" />
                                        <span class="text-xs text-gray-700 dark:text-slate-300 font-medium">
                                            {{ $ticket->assignedTo->name }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-xs text-rose-600 dark:text-rose-400 font-semibold italic">
                                        {{ __('Unassigned') }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-3 whitespace-nowrap text-xs">
                                @if ($ticket->due_date)
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-medium {{ $ticket->is_overdue ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-gray-600 dark:text-slate-400' }}">
                                            {{ $ticket->due_date->format('M d, Y') }}
                                        </span>
                                        @if ($ticket->is_overdue)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40 uppercase tracking-tight">
                                                {{ __('OVERDUE') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-slate-600">&mdash;</span>
                                @endif
                            </td>

                            <td class="py-4 pl-3 pr-6 text-right whitespace-nowrap">
                                @if ($ticket->trashed())
                                    @can('restore', $ticket)
                                        <form action="{{ route('tickets.restore', $ticket->id) }}" method="POST" class="inline-block"
                                            id="restore-ticket-form-{{ $ticket->id }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button"
                                                @click="$dispatch('open-confirm-modal', {
                                                    title: '{{ __('Restore Ticket?') }}',
                                                    message: '{{ __('Are you sure you want to restore this ticket to active status?') }}',
                                                    confirmText: '{{ __('Restore') }}',
                                                    isDanger: false,
                                                    form: 'restore-ticket-form-{{ $ticket->id }}'
                                                })"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 border border-emerald-200 dark:border-emerald-800/50 transition-all shadow-sm"
                                                title="{{ __('Restore Ticket') }}">
                                                <x-heroicon-m-arrow-path class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" />
                                                <span>{{ __('Restore') }}</span>
                                            </button>
                                        </form>
                                    @endcan
                                @else
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="inline-flex items-center justify-center p-2 rounded-xl text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-800 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-950/40 border border-gray-200/90 dark:border-slate-700 hover:border-brand-300 dark:hover:border-brand-800/50 shadow-sm transition-all"
                                        title="{{ __('View Ticket') }}">
                                        <x-heroicon-m-arrow-up-right class="w-4 h-4" />
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-100 dark:border-slate-800">
            {{ $tickets->links() }}
        </div>
    @endif

</div>
