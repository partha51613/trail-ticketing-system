@php
    $ticket = $ticket ?? null;
    $projectOptions = $projects->mapWithKeys(fn($p) => [$p->id => $ticket ? "{$p->name} ({$p->code})" : $p->name]);
    $assigneeOptions = $users->pluck('name', 'id');
@endphp

<!-- Project & Assignee Row -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.select
        name="project_id"
        :label="__('Project')"
        :placeholder="$ticket ? null : __('Select a project...')"
        :placeholder-disabled="true"
        :options="$projectOptions"
        :selected="$ticket?->project_id ?? request('project_id')"
        required
    />

    <x-form.select
        name="assigned_to_id"
        :label="__('Assignee (Optional)')"
        :placeholder="__('Unassigned')"
        :options="$assigneeOptions"
        :selected="$ticket?->assigned_to_id"
    />
</div>

<!-- Ticket Title -->
<x-form.field
    name="title"
    :label="__('Ticket Title')"
    :value="$ticket?->title"
    placeholder="e.g. Fix SSL renewal failure on staging"
    required
    autofocus
/>

<!-- Priority & Due Date Row -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form.select
        name="priority"
        :label="__('Priority')"
        :selected="$ticket?->priority ?? \App\Enums\TicketPriority::Medium->value"
        :options="\App\Enums\TicketPriority::options()"
        required
    />

    <x-form.field
        name="due_date"
        type="date"
        :label="__('Due Date (Optional)')"
        :hint="__('End of day IST')"
        :value="$ticket?->due_date?->format('Y-m-d')"
    />
</div>

<!-- Description & Attachments -->
<div class="space-y-4">
    <x-form.textarea
        name="description"
        :label="__('Description')"
        :value="$ticket?->description"
        rows="5"
        placeholder="Describe the steps to reproduce, expected vs actual behavior, or task scope..."
        required
    />

    @if ($ticket && $ticket->attachments && $ticket->attachments->isNotEmpty())
        @include ('tickets.partials.existing-attachments', ['attachments' => $ticket->attachments])
    @endif

    <x-file-upload-field />

    <x-input-error class="mt-1.5" :messages="$errors->get('attachments')" />
    <x-input-error class="mt-1.5" :messages="$errors->get('attachments.*')" />
</div>

<!-- Actions -->
<div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4 dark:border-slate-800">
    <a
        href="{{ $cancelUrl }}"
        class="px-4 py-2 text-xs font-semibold text-gray-600 transition-colors hover:text-gray-900 dark:text-slate-400 dark:hover:text-white"
    >
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="btn-primary px-5 py-2.5 text-xs">
        <x-heroicon-m-check class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
