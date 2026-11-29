@props ([
    'name',
    'label' => null,
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'placeholderDisabled' => false,
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'wrapperClass' => '',
])

@php
    $fieldId = $id ?? $name;
    $resolvedSelected = old($name, $selected);
    $hasError = $errors->has($name);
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

    <select
        id="{{ $fieldId }}"
        name="{{ $name }}"
        @required ($required)
        @disabled ($disabled)
        {{
            $attributes->merge([
                'class' => "select-field {$errorClass}",
            ])
        }}
    >
        @if ($placeholder !== null)
            <option
                value=""
                @disabled ($placeholderDisabled)
                @selected ($resolvedSelected === null || $resolvedSelected === '')
            >
                {{ $placeholder }}
            </option>
        @endif

        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach ($options as $optionValue => $optionLabel)
                <option
                    value="{{ $optionValue }}"
                    @selected ($resolvedSelected !== null && (string) $resolvedSelected === (string) $optionValue)
                >
                    {{ $optionLabel }}
                </option>
            @endforeach
        @endif
    </select>

    <x-input-error class="mt-1.5" :messages="$errors->get($name)" />
</div>
