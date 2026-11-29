<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('tickets.show', $ticket) }}"
                class="shrink-0 rounded-xl border border-gray-200/90 bg-white p-2 text-gray-500 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:bg-slate-800 dark:hover:text-white"
                title="{{ __('Cancel and return to ticket') }}"
            >
                <x-heroicon-m-arrow-left class="h-5 w-5" />
            </a>
            <div class="flex min-w-0 items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
                <a
                    href="{{ route('tickets.index') }}"
                    class="flex items-center gap-1 transition-colors hover:text-gray-900 dark:hover:text-white"
                >
                    <x-heroicon-m-ticket class="h-4 w-4 text-gray-400 dark:text-slate-500" />
                    <span>{{ __('Tickets') }}</span>
                </a>
                <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
                <a
                    href="{{ route('tickets.show', $ticket) }}"
                    class="max-w-xs truncate font-mono font-bold text-gray-700 transition-colors hover:text-gray-900 dark:text-slate-300 dark:hover:text-white"
                >
                    {{ $ticket->reference_code }}
                </a>
                <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
                <span class="font-medium text-gray-900 dark:text-white">{{ __('Edit') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-ui.card padding="p-6 sm:p-8">
                <!-- Heading & Delete Action -->
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="ticket-key">{{ $ticket->reference_code }}</span>
                            <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                                {{ __('Edit ticket details') }}
                            </h2>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                            {{
                                __(
                                    'Update metadata, task scope, or assignment details.',
                                )
                            }}
                        </p>
                    </div>

                    @can ('delete', $ticket)
                        <button
                            type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: '{{ __('Delete Ticket?') }}',
                                message: '{{ __('Are you sure you want to delete this ticket? It will be soft-deleted and preserved for audit.') }}',
                                confirmText: '{{ __('Delete') }}',
                                isDanger: true,
                                form: 'delete-ticket-form'
                            })"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/40 dark:hover:text-rose-300"
                        >
                            <x-heroicon-m-trash class="h-4 w-4" />
                            <span>{{ __('Delete') }}</span>
                        </button>
                    @endcan
                </div>

                <form
                    method="POST"
                    action="{{ route('tickets.update', $ticket) }}"
                    enctype="multipart/form-data"
                    class="space-y-6"
                    x-data="ticketEditor({ redirectUrl: '{{ route('tickets.show', $ticket) }}' })"
                >
                    @csrf
                    @method ('PUT')

                    <template x-for="id in removedAttachments" :key="id">
                        <input type="hidden" name="remove_attachments[]" :value="id" />
                    </template>

                    @include ('tickets.partials._form',
                        [
                            'ticket' => $ticket,
                            'submitLabel' => __('Save Changes'),
                            'cancelUrl' => route('tickets.show', $ticket)
                        ])
                </form>

                @can ('delete', $ticket)
                    <form
                        id="delete-ticket-form"
                        action="{{ route('tickets.destroy', $ticket) }}"
                        method="POST"
                        class="hidden"
                    >
                        @csrf
                        @method ('DELETE')
                    </form>
                @endcan
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
