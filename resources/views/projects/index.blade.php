<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            :title="__('Projects')"
            :subtitle="__('Manage client workspaces, oversee assigned managers, and track ticket distributions.')">
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-primary py-2.5">
                    <x-heroicon-m-plus class="w-4 h-4" />
                    <span>{{ __('New Project') }}</span>
                </a>
            @endcan
        </x-ui.page-header>
    </x-slot>

    <div class="py-8 bg-gray-50/60 dark:bg-slate-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('projects.partials.index-kpi-row')

            @include('projects.partials.index-tabs')

            @include('projects.partials.index-list')
        </div>
    </div>
</x-app-layout>
