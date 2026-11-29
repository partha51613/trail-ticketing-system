@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    @if (isset($header))
        <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800">
            {{ $header }}
        </div>
    @elseif ($title)
        <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-gray-900 dark:text-white">{{ $title }}</h3>
                @if ($subtitle)
                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>

            @if (isset($actions))
                <div class="flex items-center gap-2 shrink-0">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div @class([$padding => $padding && $padding !== 'none'])>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-850/40">
            {{ $footer }}
        </div>
    @endif
</div>
