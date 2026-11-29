@props ([
    'status' => 'new',
    'size' => 'md',
    'showDot' => true,
])

@php
    $normalizedStatus = strtolower(trim((string) $status));
    $enum = \App\Enums\TicketStatus::tryFrom($normalizedStatus);

    $colorClasses =
        $enum?->badgeClasses() ??
        'bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-200/60 dark:border-slate-700';

    $dotColor = $enum?->dotClass() ?? 'bg-gray-400';

    $sizeClasses = match ($size) {
        'sm' => 'px-2 py-0.5 text-[11px] gap-1',
        'lg' => 'px-3 py-1.5 text-xs gap-1.5',
        default => 'px-2.5 py-0.5 text-xs gap-1',
    };

    $label = $enum?->label() ?? ucfirst(str_replace('_', ' ', $normalizedStatus));
@endphp

<span
    {{
        $attributes->merge([
            'class' => "inline-flex items-center rounded-full font-semibold border {$colorClasses} {$sizeClasses}",
        ])
    }}
>
    @if ($showDot)
        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dotColor }}"></span>
    @endif
    <span>{{ $slot->isEmpty() ? $label : $slot }}</span>
</span>
