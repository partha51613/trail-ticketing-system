@props (['log'])

<div x-show="filter === 'all' || filter === 'activity'" class="relative flex items-start gap-3">
    <!-- Node Marker on Timeline -->
    <div
        class="absolute -left-6 top-1 h-4 w-4 rounded-full border-2 border-gray-400 bg-white ring-2 ring-white dark:border-slate-600 dark:bg-slate-900 dark:ring-slate-900"
    ></div>

    <!-- Audit Log Content -->
    <div class="min-w-0 flex-1 py-0.5">
        <p class="text-xs text-gray-800 dark:text-slate-300">
            <strong class="font-semibold text-gray-900 dark:text-white">{{ $log->user?->name ?? __('System') }}</strong>
            @if ($log->field_changed === 'attachment_added')
                {{ __('added attachment') }}
                <span class="font-semibold text-gray-900 dark:text-white">{{ $log->new_value }}</span>
            @elseif ($log->field_changed === 'attachment_removed')
                {{ __('removed attachment') }}
                <span class="font-semibold text-gray-900 line-through dark:text-white">{{ $log->old_value }}</span>
            @else
                {{ __('changed') }}
                <span
                    class="font-medium text-gray-700 underline decoration-gray-300 dark:text-slate-300 dark:decoration-slate-600"
                    >{{ str_replace('_', ' ', $log->formatted_field) }}</span
                >
            @endif
        </p>

        <!-- Old vs New Value Badges -->
        @if ($log->field_changed !== 'attachment_added' && $log->field_changed !== 'attachment_removed')
            <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-xs font-medium">
                <span
                    class="inline-flex items-center rounded-lg border border-rose-200/60 bg-rose-50 px-2 py-0.5 text-[11px] text-rose-700 line-through dark:border-rose-800/50 dark:bg-rose-950/40 dark:text-rose-300"
                >
                    {{ $log->formatValue($log->old_value) ?: __('empty') }}
                </span>
                <x-heroicon-m-arrow-right class="h-3.5 w-3.5 shrink-0 text-gray-400 dark:text-slate-500" />
                <span
                    class="inline-flex items-center rounded-lg border border-emerald-200/60 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300"
                >
                    {{ $log->formatValue($log->new_value) }}
                </span>
            </div>
        @endif

        <!-- Timestamp & Relative Time Tooltip -->
        <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px] text-gray-400 dark:text-slate-500">
            <div class="group relative inline-flex cursor-default items-center">
                <span class="font-medium transition-colors group-hover:text-brand-600 dark:group-hover:text-brand-400">
                    @ist ($log->created_at)
                </span>
                <div
                    class="pointer-events-none absolute bottom-full left-1/2 z-30 mb-1 hidden -translate-x-1/2 items-center whitespace-nowrap rounded bg-gray-900 px-2 py-0.5 text-[10px] font-semibold text-white shadow-md group-hover:flex dark:bg-slate-800 dark:ring-1 dark:ring-slate-700"
                >
                    <span>{{ $log->created_at->diffForHumans() }}</span>
                    <div
                        class="absolute left-1/2 top-full -translate-x-1/2 border-4 border-transparent border-t-gray-900 dark:border-t-slate-800"
                    ></div>
                </div>
            </div>

            @if ($log->created_at->diffInHours() < 24)
                <span>&bull;</span>
                <span class="font-normal text-gray-400 dark:text-slate-500">
                    {{ $log->created_at->diffForHumans() }}
                </span>
            @endif
        </div>
    </div>
</div>
