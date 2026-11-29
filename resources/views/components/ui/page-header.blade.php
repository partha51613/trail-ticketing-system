@props (['title', 'subtitle' => null, 'backUrl' => null, 'backTitle' => null,])

<div
    {{
        $attributes->merge([
            'class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4',
        ])
    }}
>
    <div class="flex min-w-0 items-start gap-3 sm:items-center">
        @if ($backUrl)
            <a
                href="{{ $backUrl }}"
                class="mt-0.5 shrink-0 rounded-xl border border-gray-200/90 bg-white p-2 text-gray-500 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:bg-slate-800 dark:hover:text-white sm:mt-0"
                title="{{ $backTitle ?? __('Go Back') }}"
            >
                <x-heroicon-m-arrow-left class="h-5 w-5" />
            </a>
        @endif

        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $title }}</h1>

                @if (isset($badge))
                    {{ $badge }}
                @endif
            </div>

            @if (isset($meta))
                <div class="mt-1 text-xs text-gray-500 dark:text-slate-400">{{ $meta }}</div>
            @elseif ($subtitle)
                <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    @if (isset($actions))
        <div class="flex shrink-0 flex-wrap items-center gap-2.5">{{ $actions }}</div>
    @elseif ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2.5">{{ $slot }}</div>
    @endif
</div>
