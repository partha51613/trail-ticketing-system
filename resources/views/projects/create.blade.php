<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
            <a
                href="{{ route('projects.index') }}"
                class="flex items-center gap-1 transition-colors hover:text-gray-900 dark:hover:text-white"
            >
                <x-heroicon-m-folder class="h-4 w-4 text-gray-400 dark:text-slate-500" />
                <span>{{ __('Projects') }}</span>
            </a>
            <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
            <span class="font-medium text-gray-900 dark:text-white">{{ __('Create Project') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <x-ui.card padding="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                        {{ __('Create new project') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                        {{
                            __(
                                'Set up project information and assign team managers.',
                            )
                        }}
                    </p>
                </div>

                <form method="POST" action="{{ route('projects.store') }}" class="space-y-6">
                    @csrf

                    @include ('projects.partials._form',
                        [
                            'submitLabel' => __('Create Project'),
                            'cancelUrl' => route('projects.index'),
                            'managerHint' => __('Assigned managers can close, reassign, and manage tickets in this project.')
                        ])
                </form>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
