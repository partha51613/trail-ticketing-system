@props ([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
])

<div
    {{
        $attributes->merge([
            'class' => 'card overflow-hidden',
        ])
    }}
>
    @if (isset($header))
        <div class="border-b border-gray-100 px-6 py-4 dark:border-slate-800">{{ $header }}</div>
    @elseif ($title)
        <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-6 py-4 dark:border-slate-800">
            <div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $title }}</h3>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-slate-400">{{ $subtitle }}</p>
                @endif
            </div>

            @if (isset($actions))
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endif
        </div>
    @endif

    <div @class ([$padding => $padding && $padding !== 'none'])>{{ $slot }}</div>

    @if (isset($footer))
        <div class="border-t border-gray-100 bg-gray-50/50 px-6 py-4 dark:border-slate-800 dark:bg-slate-850/40">
            {{ $footer }}
        </div>
    @endif
</div>
