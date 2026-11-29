@props ([
    'name',
    'label' => null,
    'id' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'wrapperClass' => '',
])

@php
    $fieldId = $id ?? $name;
    $resolvedValue = old($name, $value);
    $hasError = $errors->has($name);
    $dateClass = $type === 'date' ? 'dark:[color-scheme:dark]' : '';
    $errorClass = $hasError ? 'border-rose-400 dark:border-rose-500 focus:border-rose-500 focus:ring-rose-500/20' : '';
@endphp

<div class="{{ $wrapperClass }}">
    @if ($label || $hint)
        <div class="mb-1.5 flex items-center justify-between gap-2">
            @if ($label)
                <x-input-label
                    :for="$fieldId"
                    :value="$label"
                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                />
            @endif

            @if ($hint)
                <span class="text-[10px] font-medium text-gray-400 dark:text-slate-500">{{ $hint }}</span>
            @endif
        </div>
    @endif

    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $resolvedValue }}"
            @required ($required)
            @disabled ($disabled)
            {{
                $attributes->merge([
                    'class' => "input-field {$dateClass} {$errorClass}",
                ])
            }}
        />
    @endif

    <x-input-error class="mt-1.5" :messages="$errors->get($name)" />
</div>
