<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            :title="__('Projects')"
            :subtitle="__('Manage client workspaces, oversee assigned managers, and track ticket distributions.')"
        >
            @can ('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-primary py-2.5">
                    <x-heroicon-m-plus class="h-4 w-4" />
                    <span>{{ __('New Project') }}</span>
                </a>
            @endcan
        </x-ui.page-header>
    </x-slot>

    <div class="min-h-screen bg-gray-50/60 py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include ('projects.partials.index-kpi-row')

            @include ('projects.partials.index-tabs')

            @include ('projects.partials.index-list')
        </div>
    </div>
</x-app-layout>
