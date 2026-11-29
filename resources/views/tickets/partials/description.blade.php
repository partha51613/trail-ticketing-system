@if ($ticket->trashed())
    <!-- Deleted Status Banner -->
    <div
        class="flex items-start gap-3 rounded-2xl border border-gray-300/80 bg-gray-100 p-5 text-gray-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
    >
        <div class="shrink-0 rounded-xl bg-gray-200/80 p-2 text-gray-600 dark:bg-slate-700 dark:text-slate-400">
            <x-heroicon-m-archive-box-x-mark class="h-5 w-5" />
        </div>
        <div class="text-xs">
            <h4 class="mb-0.5 text-sm font-bold text-gray-900 dark:text-white">
                {{ __('This ticket has been deleted') }}
            </h4>
            <p class="text-gray-500 dark:text-slate-400">
                {{
                    __(
                        'It is archived for audit purposes. Editing, comments, priority adjustments, and status transitions are disabled.',
                    )
                }}
                @if ($ticket->deleted_at)
                    <span class="mt-1 block font-mono text-[11px] text-gray-400 dark:text-slate-500">
                        Deleted {{ $ticket->deleted_at->diffForHumans() }}
                        @if ($ticket->deletedBy) by{{ $ticket->deletedBy->name }} @endif
                    </span>
                @endif
            </p>
        </div>
    </div>
@endif

<!-- Description Card -->
<div
    class="bg-white dark:bg-slate-900 rounded-2xl border border-gray-100 dark:border-slate-800 p-6 sm:p-7 shadow-xs {{ $ticket->trashed() ? 'opacity-80 bg-gray-50/50 dark:bg-slate-900/50' : '' }}"
>
    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-slate-500">
        {{ __('Description') }}
    </h2>
    <div class="whitespace-pre-line text-sm leading-relaxed text-gray-700 dark:text-slate-300">
        {{
            $ticket->description ?:
                __('No detailed description provided.')
        }}
    </div>

    <!-- Ticket Attachments -->
    @if ($ticket->attachments && $ticket->attachments->isNotEmpty())
        <div class="mt-4 border-t border-gray-100 pt-4 dark:border-slate-800">
            <span class="mb-2.5 block text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500">
                {{ __('Attachments') }} ({{ $ticket->attachments->count() }})
            </span>
            <div class="flex flex-wrap gap-2.5">
                @foreach ($ticket->attachments as $attachment)
                    @if ($attachment->isImage())
                        <button
                            type="button"
                            @click="openLightbox('{{ route('attachments.show', $attachment) }}', '{{ addslashes($attachment->file_name) }}')"
                            class="shadow-2xs group relative block overflow-hidden rounded-xl border border-gray-200 bg-gray-50 text-left transition-all hover:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-500/30 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-brand-500"
                        >
                            <img
                                src="{{ route('attachments.thumb', $attachment) }}"
                                alt="{{ $attachment->file_name }}"
                                class="h-20 w-28 object-cover transition-transform duration-200 group-hover:scale-105"
                            />
                            <span
                                class="backdrop-blur-xs absolute inset-x-0 bottom-0 truncate bg-gray-900/60 px-1.5 py-0.5 text-[10px] font-medium text-white"
                            >
                                {{ $attachment->file_name }}
                            </span>
                        </button>
                    @else
                        <a
                            href="{{ route('attachments.show', $attachment) }}"
                            target="_blank"
                            class="shadow-2xs inline-flex items-center gap-2 rounded-xl border border-gray-200/90 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-all hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                        >
                            <x-heroicon-m-document class="h-4 w-4 shrink-0 text-brand-500" />
                            <span class="max-w-[150px] truncate">{{ $attachment->file_name }}</span>
                            <span class="text-[10px] text-gray-400 dark:text-slate-500"
                                >({{ $attachment->formatted_size }})</span
                            >
                            <x-heroicon-m-arrow-down-tray
                                class="ml-0.5 h-3.5 w-3.5 text-gray-400 dark:text-slate-500"
                            />
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif
</div>
