@if ($project->isClosed())
    <div
        class="shadow-xs flex items-start gap-3 rounded-2xl border border-gray-300 bg-gray-100 p-5 text-gray-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"
    >
        <div class="shrink-0 rounded-xl bg-gray-200 p-2 text-gray-700 dark:bg-slate-700 dark:text-slate-300">
            <x-heroicon-m-lock-closed class="h-5 w-5" />
        </div>
        <div class="text-xs">
            <h4 class="mb-0.5 text-sm font-bold text-gray-900 dark:text-white">{{ __('This project is Closed') }}</h4>
            <p class="text-gray-600 dark:text-slate-300">
                {{
                    __(
                        'All tickets in this project are in read-only mode. New tickets, comments, and status transitions cannot be performed.',
                    )
                }}
                @if ($project->closed_at)
                    <span class="mt-1 block font-mono text-[11px] text-gray-500 dark:text-slate-400">
                        Closed {{ $project->closed_at->diffForHumans() }}
                        @if ($project->closedBy) by{{ $project->closedBy->name }} @endif
                    </span>
                @endif
            </p>
        </div>
    </div>
@endif

<div class="shadow-xs rounded-2xl border border-gray-100 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-7">
    <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
        <div class="flex-1 space-y-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
                {{ __('About Workspace') }}
            </span>
            <p class="max-w-3xl text-sm leading-relaxed text-gray-600 dark:text-slate-300">
                {{
                    $project->description ?:
                        __('No detailed workspace description provided for this project.')
                }}
            </p>
        </div>

        <div
            class="flex shrink-0 flex-col gap-4 border-t border-gray-100 pt-4 dark:border-slate-800 sm:flex-row sm:items-center md:border-t-0 md:pt-0"
        >
            <div class="space-y-1">
                <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
                    {{ __('Assigned Managers') }}
                </span>
                @if ($project->managers->isEmpty())
                    <span
                        class="text-xs italic text-gray-400 dark:text-slate-500"
                        >{{ __('No managers assigned') }}</span
                    >
                @else
                    <div class="flex items-center gap-2">
                        <div class="flex items-center -space-x-1.5 overflow-hidden">
                            @foreach ($project->managers->take(5) as $manager)
                                <x-ui.avatar
                                    :name="$manager->name"
                                    size="lg"
                                    class="border border-brand-100 bg-brand-50 text-brand-700 ring-2 ring-white dark:border-brand-800/50 dark:bg-brand-950/50 dark:text-brand-300 dark:ring-slate-900"
                                />
                            @endforeach
                        </div>
                        <span class="text-xs font-medium text-gray-600 dark:text-slate-300">
                            {{ $project->managers->pluck('name')->join(', ') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
