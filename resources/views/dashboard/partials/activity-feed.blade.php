<div class="card sticky top-6 overflow-hidden transition-all duration-200 hover:shadow-md">
    <!-- Header -->
    <div
        class="flex h-16 items-center justify-between border-b border-gray-100 bg-gray-50/50 px-6 dark:border-slate-800 dark:bg-slate-850/50"
    >
        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Recent Activity') }}</h3>
        <span
            class="inline-flex items-center rounded-full border border-emerald-200/60 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300"
        >
            <span class="mr-1.5 h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
            {{ __('Live') }}
        </span>
    </div>

    <div class="p-6">
        @if ($recentActivities->isEmpty())
            <p class="py-6 text-center text-xs text-gray-500 dark:text-slate-400">{{ __('No recent activity logged yet.') }}</p>
        @else
            <div class="flow-root">
                <ul class="-mb-6 divide-y divide-gray-100 dark:divide-slate-800">
                    @foreach ($recentActivities as $log)
                        <li class="py-3.5">
                            <div class="flex items-start space-x-3">
                                <x-ui.avatar
                                    :name="$log->user?->name ?? 'System'"
                                    size="lg"
                                    class="border-indigo-100 bg-indigo-50 text-indigo-700 dark:border-indigo-800/50 dark:bg-indigo-950/40 dark:text-indigo-300"
                                />
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-gray-800 dark:text-slate-300">
                                        <strong
                                            class="font-semibold text-gray-900 dark:text-white"
                                            >{{ $log->user?->name ?? __('System') }}</strong
                                        >
                                        {{ __('updated') }}
                                        <span
                                            class="font-medium text-indigo-600 dark:text-indigo-400"
                                            >{{ $log->formatted_field }}</span
                                        >
                                        {{ __('on') }}
                                        <a
                                            href="{{ route('tickets.show', $log->ticket_id) }}"
                                            class="font-semibold text-gray-900 hover:text-indigo-600 hover:underline dark:text-white dark:hover:text-indigo-400"
                                        >
                                            {{ $log->ticket?->reference_code ?? '#' . $log->ticket_id }}
                                        </a>
                                    </p>
                                    <div class="mt-1 text-[11px] text-gray-500 dark:text-slate-400">
                                        <span
                                            class="text-gray-400 line-through dark:text-slate-600"
                                            >{{ Str::limit($log->formatValue($log->old_value), 22) }}</span
                                        >
                                        &rarr;
                                        <span
                                            class="font-medium text-gray-700 dark:text-slate-200"
                                            >{{ Str::limit($log->formatValue($log->new_value), 22) }}</span
                                        >
                                    </div>
                                    <p class="mt-1.5 text-[10px] text-gray-400 dark:text-slate-500">{{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
