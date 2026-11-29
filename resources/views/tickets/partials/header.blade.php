<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex min-w-0 items-start gap-3 sm:items-center">
        <a
            href="{{ $backUrl ?? route('projects.show', $ticket->project_id) }}"
            class="shadow-xs mt-0.5 shrink-0 rounded-xl border border-gray-200/90 bg-white p-2 text-gray-500 transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:bg-slate-800 dark:hover:text-white sm:mt-0"
            title="{{ __('Go Back') }}"
        >
            <x-heroicon-m-arrow-left class="h-5 w-5" />
        </a>
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2.5">
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $ticket->trashed() ? 'bg-gray-100 dark:bg-slate-800 text-gray-500 dark:text-slate-400 border border-gray-300 dark:border-slate-700' : 'bg-brand-50 dark:bg-brand-950/50 text-brand-700 dark:text-brand-300 border border-brand-200/80 dark:border-brand-800/50' }} font-mono shadow-2xs"
                >
                    {{ $ticket->reference_code }}
                </span>
                @if ($ticket->trashed())
                    <span
                        class="inline-flex items-center gap-1 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-bold text-rose-700 dark:border-rose-800/50 dark:bg-rose-950/50 dark:text-rose-300"
                    >
                        <x-heroicon-m-trash class="h-3.5 w-3.5 text-rose-600 dark:text-rose-400" />
                        <span>{{ __('DELETED TICKET') }}</span>
                    </span>
                @endif
                <h1
                    class="text-xl sm:text-2xl font-bold tracking-tight {{ $ticket->trashed() ? 'text-gray-400 dark:text-slate-500 line-through' : 'text-gray-900 dark:text-white' }} truncate"
                >
                    {{ $ticket->title }}
                </h1>
            </div>
            <div class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-slate-400">
                <span>{{ __('Opened') }} {{ $ticket->created_at->diffForHumans() }}</span>
                <span>&bull;</span>
                <span
                    >{{ __('by') }}
                    <strong
                        class="font-semibold text-gray-700 dark:text-slate-200"
                        >{{ $ticket->creator?->name ?? __('Unknown') }}</strong
                    ></span
                >
                <span>&bull;</span>
                <a
                    href="{{ route('projects.show', $ticket->project) }}"
                    class="font-semibold text-brand-600 hover:text-brand-700 hover:underline dark:text-brand-400 dark:hover:text-brand-300"
                >
                    {{ $ticket->project->name }}
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Action Buttons -->
    <div class="flex shrink-0 items-center gap-2.5">
        @if ($ticket->trashed())
            @can ('restore', $ticket)
                <form
                    action="{{ route('tickets.restore', $ticket->id) }}"
                    method="POST"
                    id="restore-ticket-header-form"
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
                            form: 'restore-ticket-header-form'
                        })"
                        class="shadow-xs inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 transition-all hover:bg-emerald-100 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-900/60"
                    >
                        <x-heroicon-m-arrow-path class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                        <span>{{ __('Restore Ticket') }}</span>
                    </button>
                </form>
            @endcan
        @else
            <!-- Watch / Unwatch Button -->
            <form action="{{ route('tickets.watch', $ticket) }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl border transition-all shadow-xs {{ $isWatching ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/50 hover:bg-amber-100 dark:hover:bg-amber-900/60' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-300 border-gray-200/90 dark:border-slate-800 hover:bg-gray-50 dark:hover:bg-slate-800' }}"
                >
                    @if ($isWatching)
                        <x-heroicon-s-bell-alert class="h-4 w-4 text-amber-600 dark:text-amber-400" />
                        <span>{{ __('Watching') }}</span>
                    @else
                        <x-heroicon-o-bell class="h-4 w-4 text-gray-500 dark:text-slate-400" />
                        <span>{{ __('Watch') }}</span>
                    @endif
                </button>
            </form>

            <!-- Edit Ticket -->
            @can ('update', $ticket)
                <a
                    href="{{ route('tickets.edit', $ticket) }}"
                    class="shadow-xs inline-flex items-center gap-1.5 rounded-xl border border-gray-200/90 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition-all hover:border-gray-300 hover:bg-gray-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-slate-700 dark:hover:bg-slate-800"
                >
                    <x-heroicon-m-pencil-square class="h-4 w-4 text-gray-500 dark:text-slate-400" />
                    <span>{{ __('Edit') }}</span>
                </a>
            @endcan

            <!-- Delete Ticket (Creator, PM, Admin) -->
            @can ('delete', $ticket)
                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" id="delete-ticket-header-form">
                    @csrf
                    @method ('DELETE')
                    @if (session()->has('ticket_index_url'))
                        <input type="hidden" name="redirect_to" value="{{ session('ticket_index_url') }}" />
                    @endif
                    <button
                        type="button"
                        @click="$dispatch('open-confirm-modal', {
                            title: '{{ __('Delete Ticket?') }}',
                            message: '{{ __('Are you sure you want to delete this ticket? It will be soft-deleted and preserved for audit.') }}',
                            confirmText: '{{ __('Delete') }}',
                            isDanger: true,
                            form: 'delete-ticket-header-form'
                        })"
                        class="shadow-xs inline-flex items-center gap-1.5 rounded-xl border border-rose-200/80 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 transition-all hover:border-rose-300 hover:bg-rose-100 dark:border-rose-800/50 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:border-rose-700 dark:hover:bg-rose-900/60"
                        title="{{ __('Delete Ticket') }}"
                    >
                        <x-heroicon-m-trash class="h-4 w-4 text-rose-600 dark:text-rose-400" />
                        <span>{{ __('Delete') }}</span>
                    </button>
                </form>
            @endcan
        @endif
    </div>
</div>
