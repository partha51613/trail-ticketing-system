<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            :title="__('Dashboard')"
            :subtitle="__('Welcome back, :name. Here is an overview of what needs your attention today.', ['name' => Auth::user()->name])" />
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12">
            @include('dashboard.partials.kpi-row')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <div class="lg:col-span-2">
                    @include('dashboard.partials.attention-list')
                </div>

                <div class="lg:col-span-1">
                    @include('dashboard.partials.activity-feed')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
