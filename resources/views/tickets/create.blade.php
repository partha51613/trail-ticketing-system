<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
            <a
                href="{{ route('tickets.index') }}"
                class="flex items-center gap-1 transition-colors hover:text-gray-900 dark:hover:text-white"
            >
                <x-heroicon-m-ticket class="h-4 w-4 text-gray-400 dark:text-slate-500" />
                <span>{{ __('Tickets') }}</span>
            </a>
            <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
            <span class="font-medium text-gray-900 dark:text-white">{{ __('Create Ticket') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-ui.card padding="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                        {{ __('Create new ticket') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                        {{
                            __(
                                'Fill in the ticket details to track and assign the issue.',
                            )
                        }}
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('tickets.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-6"
                    x-data="fileCollector()"
                >
                    @csrf

                    @include ('tickets.partials._form',
                        [
                            'submitLabel' => __('Create Ticket'),
                            'cancelUrl' => url()->previous() !== url()->current() ? url()->previous() : route('tickets.index')
                        ])
                </form>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
