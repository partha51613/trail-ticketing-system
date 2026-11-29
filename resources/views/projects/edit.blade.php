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
            <a
                href="{{ route('projects.show', $project) }}"
                class="max-w-xs truncate transition-colors hover:text-gray-900 dark:hover:text-white"
            >
                {{ $project->name }}
            </a>
            <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
            <span class="font-medium text-gray-900 dark:text-white">{{ __('Edit') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <x-ui.card padding="p-6 sm:p-8">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ __('Edit project') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                            {{
                                __(
                                    'Update details and manager assignments for this project.',
                                )
                            }}
                        </p>
                    </div>
                    @can ('delete', $project)
                        <button
                            type="button"
                            @click="$dispatch('open-confirm-modal', {
                                title: '{{ __('Delete Project?') }}',
                                message: '{{ __('Are you sure you want to delete this project? Existing tickets will be preserved.') }}',
                                confirmText: '{{ __('Delete') }}',
                                isDanger: true,
                                form: 'delete-project-form'
                            })"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 transition-colors hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950/40 dark:hover:text-red-300"
                            title="{{ __('Delete Project') }}"
                        >
                            <x-heroicon-m-trash class="h-3.5 w-3.5" />
                            <span>{{ __('Delete') }}</span>
                        </button>
                    @endcan
                </div>

                <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-6">
                    @csrf
                    @method ('PUT')

                    @include ('projects.partials._form',
                        [
                            'project' => $project,
                            'submitLabel' => __('Save Changes'),
                            'cancelUrl' => route('projects.show', $project),
                            'managerHint' => __('Managers assigned here receive management permissions for tickets within this project.')
                        ])
                </form>

                @can ('delete', $project)
                    <form
                        id="delete-project-form"
                        method="POST"
                        action="{{ route('projects.destroy', $project) }}"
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
