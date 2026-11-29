<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('tickets.show', $ticket) }}"
                class="shadow-xs shrink-0 rounded-xl border border-gray-200/90 bg-white p-2 text-gray-500 transition-all hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:bg-slate-800 dark:hover:text-white"
                title="{{ __('Cancel and return to ticket') }}"
            >
                <x-heroicon-m-arrow-left class="h-5 w-5" />
            </a>
            <div class="flex min-w-0 items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
                <a
                    href="{{ route('tickets.index') }}"
                    class="flex items-center gap-1 transition-colors hover:text-gray-900 dark:hover:text-white"
                >
                    <x-heroicon-m-ticket class="h-4 w-4 text-gray-400 dark:text-slate-500" />
                    <span>{{ __('Tickets') }}</span>
                </a>
                <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
                <a
                    href="{{ route('tickets.show', $ticket) }}"
                    class="max-w-xs truncate font-mono font-bold text-gray-700 transition-colors hover:text-gray-900 dark:text-slate-300 dark:hover:text-white"
                >
                    {{ $ticket->reference_code }}
                </a>
                <x-heroicon-m-chevron-right class="h-3.5 w-3.5 text-gray-300 dark:text-slate-600" />
                <span class="font-medium text-gray-900 dark:text-white">{{ __('Edit') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div
                class="shadow-xs overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="p-6 sm:p-8">
                    <!-- Heading & Delete Action -->
                    <div class="mb-6 flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <span
                                    class="inline-flex items-center rounded-md border border-amber-200/80 bg-amber-50 px-2 py-0.5 font-mono text-xs font-bold text-amber-800 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-300"
                                >
                                    {{ $ticket->reference_code }}
                                </span>
                                <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                                    {{ __('Edit ticket details') }}
                                </h2>
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
                                {{
                                    __(
                                        'Update metadata, task scope, or assignment details.',
                                    )
                                }}
                            </p>
                        </div>

                        @can ('delete', $ticket)
                            <button
                                type="button"
                                @click="$dispatch('open-confirm-modal', {
                                    title: '{{ __('Delete Ticket?') }}',
                                    message: '{{ __('Are you sure you want to delete this ticket? It will be soft-deleted and preserved for audit.') }}',
                                    confirmText: '{{ __('Delete') }}',
                                    isDanger: true,
                                    form: 'delete-ticket-form'
                                })"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50 hover:text-rose-700 dark:text-rose-400 dark:hover:bg-rose-950/40 dark:hover:text-rose-300"
                            >
                                <x-heroicon-m-trash class="h-4 w-4" />
                                <span>{{ __('Delete') }}</span>
                            </button>
                        @endcan
                    </div>

                    <form
                        method="POST"
                        action="{{ route('tickets.update', $ticket) }}"
                        enctype="multipart/form-data"
                        class="space-y-6"
                        x-data="{
                            ...fileCollector(),
                            removedAttachments: [],
                            init() {
                                // If user arrived via browser Back button after submission, redirect forward to show page
                                window.addEventListener('pageshow', (event) => {
                                    if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
                                        window.location.replace('{{ route('tickets.show', $ticket) }}');
                                    }
                                });
                            },
                            markRemoved(attachmentId) {
                                if (!this.removedAttachments.includes(attachmentId)) {
                                    this.removedAttachments.push(attachmentId);
                                }
                            },
                            undoRemoval(attachmentId) {
                                this.removedAttachments = this.removedAttachments.filter(id => id !== attachmentId);
                            }
                        }"
                    >
                        @csrf
                        @method ('PUT')

                        <!-- Hidden inputs for removed existing attachments -->
                        <template x-for="id in removedAttachments" :key="id">
                            <input type="hidden" name="remove_attachments[]" :value="id" />
                        </template>

                        <!-- Project & Assignee Row -->
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <!-- Project Selector -->
                            <div>
                                <x-input-label
                                    for="project_id"
                                    :value="__('Project')"
                                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                />
                                <select
                                    id="project_id"
                                    name="project_id"
                                    required
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                                    @foreach ($projects as $project)
                                        <option
                                            value="{{ $project->id }}"
                                            @selected (old('project_id', $ticket->project_id) == $project->id)
                                        >
                                            {{ $project->name }} ({{ $project->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1.5" :messages="$errors->get('project_id')" />
                            </div>

                            <!-- Assignee Selector -->
                            <div>
                                <x-input-label
                                    for="assigned_to_id"
                                    :value="__('Assignee (Optional)')"
                                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                />
                                <select
                                    id="assigned_to_id"
                                    name="assigned_to_id"
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                                    <option value="">{{ __('Unassigned') }}</option>
                                    @foreach ($users as $user)
                                        <option
                                            value="{{ $user->id }}"
                                            @selected (old('assigned_to_id', $ticket->assigned_to_id) == $user->id)
                                        >
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-1.5" :messages="$errors->get('assigned_to_id')" />
                            </div>
                        </div>

                        <!-- Ticket Title -->
                        <div>
                            <x-input-label
                                for="title"
                                :value="__('Ticket Title')"
                                class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                            />
                            <x-text-input
                                id="title"
                                name="title"
                                type="text"
                                class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                                :value="old('title', $ticket->title)"
                                required
                                autofocus
                            />
                            <x-input-error class="mt-1.5" :messages="$errors->get('title')" />
                        </div>

                        <!-- Priority & Due Date Row -->
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <!-- Priority -->
                            <div>
                                <x-input-label
                                    for="priority"
                                    :value="__('Priority')"
                                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                />
                                <select
                                    id="priority"
                                    name="priority"
                                    required
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                                    <option value="low" @selected (old('priority', $ticket->priority) === 'low')>
                                        {{ __('Low') }}
                                    </option>
                                    <option value="medium" @selected (old('priority', $ticket->priority) === 'medium')>
                                        {{ __('Medium') }}
                                    </option>
                                    <option value="high" @selected (old('priority', $ticket->priority) === 'high')>
                                        {{ __('High') }}
                                    </option>
                                    <option value="urgent" @selected (old('priority', $ticket->priority) === 'urgent')>
                                        {{ __('Urgent') }}
                                    </option>
                                </select>
                                <x-input-error class="mt-1.5" :messages="$errors->get('priority')" />
                            </div>

                            <!-- Due Date -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label
                                        for="due_date"
                                        :value="__('Due Date (Optional)')"
                                        class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                    />
                                    <span
                                        class="text-[10px] font-medium text-gray-400 dark:text-slate-500"
                                        >{{ __('End of day IST') }}</span
                                    >
                                </div>
                                <x-text-input
                                    id="due_date"
                                    name="due_date"
                                    type="date"
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm text-gray-900 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:[color-scheme:dark]"
                                    :value="old('due_date', $ticket->due_date?->format('Y-m-d'))"
                                />
                                <x-input-error class="mt-1.5" :messages="$errors->get('due_date')" />
                            </div>
                        </div>

                        <!-- Description & Attachments -->
                        <div class="space-y-4">
                            <div>
                                <x-input-label
                                    for="description"
                                    :value="__('Description')"
                                    class="text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-slate-300"
                                />
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required
                                    class="shadow-xs mt-1.5 block w-full rounded-xl border-gray-200/90 bg-white text-sm leading-relaxed text-gray-900 placeholder-gray-400 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder-slate-500"
                                    >{{ old('description', $ticket->description) }}</textarea
                                >
                                <x-input-error class="mt-1.5" :messages="$errors->get('description')" />
                            </div>

                            <!-- Existing Attachments Management -->
                            @if ($ticket->attachments && $ticket->attachments->isNotEmpty())
                                <div class="pt-2">
                                    <span
                                        class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400"
                                    >
                                        {{ __('Current Attachments') }} ({{ $ticket->attachments->count() }})
                                    </span>
                                    <div class="flex flex-wrap gap-2.5">
                                        @foreach ($ticket->attachments as $attachment)
                                            <div
                                                class="group relative flex items-center gap-2.5 rounded-xl border p-2 transition-all"
                                                :class="removedAttachments.includes('{{ $attachment->id }}')
                                                    ? 'bg-rose-50/50 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/50 opacity-60'
                                                    : 'bg-white dark:bg-slate-800 border-gray-200 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600 shadow-2xs'"
                                            >
                                                @if ($attachment->isImage())
                                                    <img
                                                        src="{{ route('attachments.thumb', $attachment) }}"
                                                        alt="{{ $attachment->file_name }}"
                                                        class="h-10 w-10 shrink-0 rounded-lg border border-gray-100 bg-gray-50 object-cover dark:border-slate-700 dark:bg-slate-900"
                                                    />
                                                @else
                                                    <div
                                                        class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-lg border border-gray-100 bg-gray-50 text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-brand-400"
                                                    >
                                                        <x-heroicon-m-document class="h-5 w-5" />
                                                        <span
                                                            class="text-[8px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400"
                                                        >
                                                            {{
                                                                pathinfo($attachment->file_name, PATHINFO_EXTENSION) ?:
                                                                    'FILE'
                                                            }}
                                                        </span>
                                                    </div>
                                                @endif

                                                <div class="min-w-0 max-w-[140px] pr-6">
                                                    <p
                                                        class="truncate text-xs font-medium text-gray-800 dark:text-slate-200"
                                                        :class="removedAttachments.includes('{{ $attachment->id }}') ? 'line-through text-gray-400 dark:text-slate-500' : ''"
                                                        title="{{ $attachment->file_name }}"
                                                    >
                                                        {{ $attachment->file_name }}
                                                    </p>
                                                    <p class="text-[10px] text-gray-400 dark:text-slate-500">
                                                        <span
                                                            x-show="!removedAttachments.includes('{{ $attachment->id }}')"
                                                            >{{ $attachment->formatted_size }}</span
                                                        >
                                                        <span
                                                            x-show="removedAttachments.includes('{{ $attachment->id }}')"
                                                            class="font-semibold text-rose-600 dark:text-rose-400"
                                                            >{{ __('Marked for removal') }}</span
                                                        >
                                                    </p>
                                                </div>

                                                <!-- Remove / Undo Toggle -->
                                                <button
                                                    type="button"
                                                    x-show="!removedAttachments.includes('{{ $attachment->id }}')"
                                                    @click="markRemoved('{{ $attachment->id }}')"
                                                    title="{{ __('Remove this attachment') }}"
                                                    class="absolute right-1 top-1 rounded-full bg-gray-100 p-1 text-gray-400 transition-colors hover:bg-rose-100 hover:text-rose-600 dark:bg-slate-700 dark:text-slate-400 dark:hover:bg-rose-950/60 dark:hover:text-rose-300"
                                                >
                                                    <x-heroicon-m-x-mark class="h-3.5 w-3.5" />
                                                </button>

                                                <button
                                                    type="button"
                                                    x-show="removedAttachments.includes('{{ $attachment->id }}')"
                                                    @click="undoRemoval('{{ $attachment->id }}')"
                                                    title="{{ __('Keep this attachment') }}"
                                                    class="absolute right-1 top-1 rounded-full bg-emerald-100 p-1 text-emerald-700 transition-colors hover:bg-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:hover:bg-emerald-900/70"
                                                >
                                                    <x-heroicon-m-arrow-uturn-left class="h-3.5 w-3.5" />
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <x-file-upload-field />

                            <x-input-error class="mt-1.5" :messages="$errors->get('attachments')" />
                            <x-input-error class="mt-1.5" :messages="$errors->get('attachments.*')" />
                        </div>

                        <!-- Actions -->
                        <div
                            class="flex items-center justify-end gap-3 border-t border-gray-100 pt-4 dark:border-slate-800"
                        >
                            <a
                                href="{{ route('tickets.show', $ticket) }}"
                                class="px-4 py-2 text-xs font-semibold text-gray-600 transition-colors hover:text-gray-900 dark:text-slate-400 dark:hover:text-white"
                            >
                                {{ __('Cancel') }}
                            </a>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-5 py-2.5 text-xs font-semibold text-white shadow-sm shadow-brand-500/20 transition-all hover:bg-brand-600"
                            >
                                <x-heroicon-m-check class="h-4 w-4" />
                                <span>{{ __('Save Changes') }}</span>
                            </button>
                        </div>
                    </form>

                    <!-- Hidden Delete Form -->
                    @can ('delete', $ticket)
                        <form
                            id="delete-ticket-form"
                            action="{{ route('tickets.destroy', $ticket) }}"
                            method="POST"
                            class="hidden"
                        >
                            @csrf
                            @method ('DELETE')
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
