<x-app-layout>
    <x-slot name="header">
        @include ('projects.partials.header')
    </x-slot>

    <div class="min-h-screen bg-gray-50/60 py-8 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Project Context & Description Card -->
            @include ('projects.partials.details-card')

            <!-- Mini KPI Stat Row -->
            @include ('projects.partials.kpi-row')

            <!-- Server-Side Search, Filter & Sort Table -->
            @include ('projects.partials.tickets-table')
        </div>
    </div>
</x-app-layout>
