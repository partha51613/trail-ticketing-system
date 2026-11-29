@php
    $project = $project ?? null;
    $assignedManagerIds = old('manager_ids', $project ? $project->managers->pluck('id')->all() : []);
@endphp

<!-- Project Name & Code Grid -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
    <x-form.field
        name="name"
        :label="__('Project Name')"
        :value="$project?->name"
        placeholder="e.g. Website Redesign"
        wrapper-class="sm:col-span-2"
        required
        autofocus
    />

    <x-form.field
        name="code"
        :label="__('Code / Key')"
        :hint="__('2-6 chars')"
        :value="$project?->code"
        maxlength="6"
        placeholder="e.g. WEB"
        class="font-mono uppercase tracking-wider placeholder:normal-case placeholder:tracking-normal"
        required
    />
</div>

<!-- Description -->
<x-form.textarea
    name="description"
    :label="__('Description')"
    :value="$project?->description"
    rows="3"
    placeholder="Brief summary of the goals and deliverables..."
/>

<!-- Project Managers Selection -->
<div class="pt-2">
    <x-input-label
        :value="__('Assign Project Managers')"
        class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
    />
    <p class="mb-3 mt-0.5 text-xs text-gray-400 dark:text-slate-500">{{ $managerHint }}</p>

    @if ($managers->isEmpty())
        <div
            class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-center dark:border-slate-700 dark:bg-slate-800/60"
        >
            <p class="text-xs italic text-gray-500 dark:text-slate-400">
                {{
                    __(
                        'No users with the "manager" role currently exist.',
                    )
                }}
            </p>
        </div>
    @else
        <div
            class="grid max-h-56 grid-cols-1 gap-2.5 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50/50 p-2.5 dark:border-slate-800 dark:bg-slate-950/60 sm:grid-cols-2"
        >
            @foreach ($managers as $manager)
                <label
                    class="flex cursor-pointer items-center gap-3 rounded-md border border-gray-200/60 bg-white p-2.5 shadow-sm transition-colors hover:border-gray-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700"
                >
                    <input
                        type="checkbox"
                        name="manager_ids[]"
                        value="{{ $manager->id }}"
                        class="rounded border-gray-300 bg-white text-brand-500 shadow-sm focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-800"
                        @checked (is_array($assignedManagerIds) && in_array($manager->id, $assignedManagerIds))
                    />
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium text-gray-900 dark:text-white">
                            {{ $manager->name }}
                        </div>
                        <div class="truncate text-xs text-gray-400 dark:text-slate-400">{{ $manager->email }}</div>
                    </div>
                </label>
            @endforeach
        </div>
    @endif
    <x-input-error class="mt-1.5" :messages="$errors->get('manager_ids')" />
</div>

<!-- Actions -->
<div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4 dark:border-slate-800">
    <a
        href="{{ $cancelUrl }}"
        class="px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-slate-400 dark:hover:text-white"
    >
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="btn-primary">
        <x-heroicon-m-check class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
