<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            :title="__('Workload Statistics')"
            :subtitle="__('Real-time workload distribution by team member to monitor bandwidth and prevent bottlenecks.')"
        />
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include ('workload.partials.filter-bar')

            @include ('workload.partials.velocity-chart')

            @include ('workload.partials.kpi-row')

            <div class="pt-2">
                @include ('workload.partials.leaderboard-table')
            </div>
        </div>
    </div>
</x-app-layout>
