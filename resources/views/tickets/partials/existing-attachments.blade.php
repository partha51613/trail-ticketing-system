<div class="pt-2">
    <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400">
        {{ __('Current Attachments') }} ({{ $attachments->count() }})
    </span>

    <div class="flex flex-wrap gap-2.5">
        @foreach ($attachments as $attachment)
            <div
                class="group relative flex items-center gap-2.5 rounded-xl border p-2 transition-all"
                :class="removedAttachments.includes('{{ $attachment->id }}')
                    ? 'bg-rose-50/50 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/50 opacity-60'
                    : 'bg-white dark:bg-slate-800 border-gray-200 dark:border-slate-700 hover:border-gray-300 dark:hover:border-slate-600 shadow-sm'"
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
                        <span class="text-[8px] font-bold uppercase tracking-wider text-gray-500 dark:text-slate-400">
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
                        <span x-show="!removedAttachments.includes('{{ $attachment->id }}')">
                            {{ $attachment->formatted_size }}
                        </span>
                        <span
                            x-show="removedAttachments.includes('{{ $attachment->id }}')"
                            class="font-semibold text-rose-600 dark:text-rose-400"
                        >
                            {{ __('Marked for removal') }}
                        </span>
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
