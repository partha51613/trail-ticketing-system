<div
    x-data="{ filter: 'all' }"
    class="shadow-xs overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-slate-800 dark:bg-slate-900"
>
    <!-- Timeline Header & Filter Pills -->
    <div
        class="flex flex-col gap-3 border-b border-gray-100 px-6 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between"
    >
        <div class="flex items-center gap-2">
            <h3 class="text-sm font-bold tracking-tight text-gray-900 dark:text-white">{{ __('Timeline') }}</h3>
            <span
                class="inline-flex items-center rounded-full border border-gray-200/60 bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
            >
                {{ $timeline->count() }}
            </span>
        </div>

        <!-- Filter Pills (All / Comments / History) -->
        <div class="inline-flex items-center rounded-xl bg-gray-100/80 p-1 text-xs font-semibold dark:bg-slate-800">
            <button
                type="button"
                @click="filter = 'all'"
                :class="filter === 'all'
                    ? 'bg-white dark:bg-slate-700 text-gray-900 dark:text-white shadow-xs'
                    : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1 transition-all"
            >
                <span>{{ __('All') }}</span>
                <span class="text-[10px] opacity-75">({{ $timeline->count() }})</span>
            </button>

            <button
                type="button"
                @click="filter = 'comment'"
                :class="filter === 'comment'
                    ? 'bg-white dark:bg-slate-700 text-brand-600 dark:text-brand-400 shadow-xs'
                    : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1 transition-all"
            >
                <x-heroicon-m-chat-bubble-left-ellipsis class="h-3.5 w-3.5" />
                <span>{{ __('Comments') }}</span>
                <span class="text-[10px] opacity-75">({{ $ticket->comments->count() }})</span>
            </button>

            <button
                type="button"
                @click="filter = 'activity'"
                :class="filter === 'activity'
                    ? 'bg-white dark:bg-slate-700 text-gray-900 dark:text-white shadow-xs'
                    : 'text-gray-500 dark:text-slate-400 hover:text-gray-900 dark:hover:text-white'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1 transition-all"
            >
                <x-heroicon-m-clock class="h-3.5 w-3.5" />
                <span>{{ __('History') }}</span>
                <span class="text-[10px] opacity-75">({{ $ticket->activityLogs->count() }})</span>
            </button>
        </div>
    </div>

    <!-- Post New Comment Input Form (Hidden on Deleted or Closed Projects) -->
    @if ($ticket->trashed() || $ticket->project?->isClosed())
        <div class="border-b border-gray-100 bg-gray-50 p-5 text-center dark:border-slate-800 dark:bg-slate-850/50">
            <p class="text-xs font-medium italic text-gray-500 dark:text-slate-400">
                {{
                    $ticket->trashed()
                        ? __('Commenting is disabled on deleted tickets.')
                        : __('Commenting is disabled because this project workspace is closed.')
                }}
            </p>
        </div>
    @else
        <div
            class="border-b border-gray-100 bg-gray-50/30 p-6 dark:border-slate-800 dark:bg-slate-850/30"
            x-data="fileCollector()"
        >
            <form
                action="{{ route('comments.store', $ticket) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-3"
            >
                @csrf
                <div class="relative">
                    <textarea
                        name="body"
                        rows="3"
                        required
                        placeholder="{{ __('Write a comment or status update...') }}"
                        class="w-full rounded-xl border border-gray-200 bg-white p-3.5 text-sm text-gray-900 placeholder-gray-400 transition-all focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                    ></textarea>
                </div>

                <x-file-upload-field />

                <div class="flex items-center justify-end pt-1">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-sm shadow-brand-500/20 transition-all hover:bg-brand-600"
                    >
                        <x-heroicon-m-chat-bubble-left-right class="h-4 w-4" />
                        <span>{{ __('Post Comment') }}</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Unified Chronological Stream -->
    <div class="p-6">
        @if ($timeline->isEmpty())
            <div class="py-10 text-center">
                <div
                    class="mb-2 inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-gray-100 bg-gray-50 text-gray-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500"
                >
                    <x-heroicon-o-chat-bubble-bottom-center-text class="h-5 w-5" />
                </div>
                <h4 class="text-xs font-bold text-gray-800 dark:text-slate-200">{{ __('No activity yet') }}</h4>
                <p class="mt-0.5 text-[11px] text-gray-400 dark:text-slate-500">
                    {{
                        __(
                            'Be the first to leave a comment or track updates.',
                        )
                    }}
                </p>
            </div>
        @else
            <div
                class="relative space-y-6 pl-6 before:absolute before:bottom-2 before:left-2 before:top-2 before:w-0.5 before:bg-gray-200 dark:before:bg-slate-750"
            >
                @foreach ($timeline as $item)
                    @if ($item['type'] === 'comment')
                        <x-timeline.comment-card :comment="$item['data']" :ticket="$ticket" />
                    @elseif ($item['type'] === 'activity')
                        <x-timeline.activity-node :log="$item['data']" />
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
