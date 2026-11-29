<x-ui.card x-data="velocityChart({{ Js::from($velocityData) }})">
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">
                    {{ __('Weekly Throughput & Velocity') }}
                </h3>
                <p class="mt-0.5 text-xs text-gray-400 dark:text-slate-400">
                    {{ __('Tickets created vs. closed over the last 8 weeks') }}
                </p>
            </div>

            <div class="flex items-center gap-4 text-xs font-semibold">
                <span class="flex items-center gap-1.5 text-gray-600 dark:text-slate-300">
                    <span class="h-3 w-3 rounded-full bg-amber-500"></span>
                    {{ __('Created') }}
                </span>
                <span class="flex items-center gap-1.5 text-gray-600 dark:text-slate-300">
                    <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
                    {{ __('Closed') }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="h-64 sm:h-72">
        <canvas x-ref="canvas"></canvas>
    </div>
</x-ui.card>
