@props([
    'title',
    'subtitle' => null,
    'backUrl' => null,
    'backTitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4']) }}>
    <div class="flex items-start sm:items-center gap-3 min-w-0">
        @if ($backUrl)
            <a href="{{ $backUrl }}"
                class="p-2 rounded-xl text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-900 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-slate-800 border border-gray-200/90 dark:border-slate-800 hover:border-gray-300 dark:hover:border-slate-700 shadow-sm transition-all shrink-0 mt-0.5 sm:mt-0"
                title="{{ $backTitle ?? __('Go Back') }}">
                <x-heroicon-m-arrow-left class="w-5 h-5" />
            </a>
        @endif

        <div class="min-w-0">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                    {{ $title }}
                </h1>

                @if (isset($badge))
                    {{ $badge }}
                @endif
            </div>

            @if (isset($meta))
                <div class="mt-1 text-xs text-gray-500 dark:text-slate-400">
                    {{ $meta }}
                </div>
            @elseif ($subtitle)
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>

    @if (isset($actions))
        <div class="flex items-center gap-2.5 flex-wrap shrink-0">
            {{ $actions }}
        </div>
    @elseif ($slot->isNotEmpty())
        <div class="flex items-center gap-2.5 flex-wrap shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
