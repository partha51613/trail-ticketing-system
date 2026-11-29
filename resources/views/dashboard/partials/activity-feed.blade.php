<div class="card overflow-hidden hover:shadow-md transition-all duration-200 sticky top-6">
    <!-- Header -->
    <div class="h-16 px-6 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between bg-gray-50/50 dark:bg-slate-850/50">
        <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ __('Recent Activity') }}</h3>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/50">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
            {{ __('Live') }}
        </span>
    </div>

    <div class="p-6">
        @if ($recentActivities->isEmpty())
            <p class="text-xs text-gray-500 dark:text-slate-400 py-6 text-center">{{ __('No recent activity logged yet.') }}</p>
        @else
            <div class="flow-root">
                <ul class="-mb-6 divide-y divide-gray-100 dark:divide-slate-800">
                    @foreach ($recentActivities as $log)
                        <li class="py-3.5">
                            <div class="flex items-start space-x-3">
                                <x-ui.avatar :name="$log->user?->name ?? 'System'" size="lg"
                                    class="bg-indigo-50 dark:bg-indigo-950/40 border-indigo-100 dark:border-indigo-800/50 text-indigo-700 dark:text-indigo-300" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-gray-800 dark:text-slate-300">
                                        <strong class="font-semibold text-gray-900 dark:text-white">{{ $log->user?->name ?? __('System') }}</strong>
                                        {{ __('updated') }}
                                        <span class="font-medium text-indigo-600 dark:text-indigo-400">{{ $log->formatted_field }}</span>
                                        {{ __('on') }}
                                        <a href="{{ route('tickets.show', $log->ticket_id) }}"
                                            class="font-semibold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
                                            {{ $log->ticket?->reference_code ?? ('#' . $log->ticket_id) }}
                                        </a>
                                    </p>
                                    <div class="text-[11px] text-gray-500 dark:text-slate-400 mt-1">
                                        <span class="line-through text-gray-400 dark:text-slate-600">{{ Str::limit($log->formatValue($log->old_value), 22) }}</span>
                                        &rarr;
                                        <span class="text-gray-700 dark:text-slate-200 font-medium">{{ Str::limit($log->formatValue($log->new_value), 22) }}</span>
                                    </div>
                                    <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-1.5">{{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
