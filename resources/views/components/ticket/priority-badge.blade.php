@props ([
    'priority' => 'medium',
    'size' => 'md',
    'showIcon' => false,
])

@php
    $normalizedPriority = strtolower(trim((string) $priority));
    $enum = \App\Enums\TicketPriority::tryFrom($normalizedPriority);

    $colorClasses =
        $enum?->badgeClasses() ??
        'text-gray-600 dark:text-slate-300 bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-700';

    $sizeClasses = match ($size) {
        'sm' => 'px-2 py-0.5 text-[11px] rounded-md gap-1',
        'pill' => 'px-2.5 py-0.5 text-[11px] rounded-full gap-1',
        'lg' => 'px-3 py-1 text-xs rounded-lg gap-1.5',
        default => 'px-2 py-0.5 text-xs rounded-md gap-1',
    };

    $label = $enum?->label() ?? ucfirst($normalizedPriority);
@endphp

<span
    {{
        $attributes->merge([
            'class' => "inline-flex items-center font-semibold border capitalize {$colorClasses} {$sizeClasses}",
        ])
    }}
>
    @if ($showIcon)
        @if ($normalizedPriority === 'urgent')
            <x-heroicon-m-exclamation-triangle class="h-3.5 w-3.5 shrink-0 text-red-600 dark:text-red-400" />
        @elseif ($normalizedPriority === 'high')
            <x-heroicon-m-chevron-double-up class="h-3.5 w-3.5 shrink-0 text-rose-600 dark:text-rose-400" />
        @elseif ($normalizedPriority === 'medium')
            <x-heroicon-m-chevron-up class="h-3.5 w-3.5 shrink-0 text-amber-600 dark:text-amber-400" />
        @elseif ($normalizedPriority === 'low')
            <x-heroicon-m-chevron-down class="h-3.5 w-3.5 shrink-0 text-slate-500 dark:text-slate-400" />
        @endif
    @endif
    <span>{{ $slot->isEmpty() ? $label : $slot }}</span>
</span>
