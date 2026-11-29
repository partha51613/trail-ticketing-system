@props (['comment', 'ticket'])

<div x-show="filter === 'all' || filter === 'comment'" class="group relative flex items-start gap-3">
    <!-- Node Marker on Timeline -->
    <div
        class="absolute -left-6 top-1 h-4 w-4 rounded-full border-2 border-brand-500 bg-white ring-2 ring-white dark:bg-slate-900 dark:ring-slate-900"
    ></div>

    <!-- Comment Card -->
    <div
        class="shadow-2xs hover:shadow-xs flex-1 rounded-2xl border border-gray-100 bg-white p-4 transition-shadow dark:border-slate-800 dark:bg-slate-900"
    >
        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <x-ui.avatar :name="$comment->user->name" size="sm" />
                <span class="text-xs font-bold text-gray-900 dark:text-white"> {{ $comment->user->name }} </span>
                @if ($comment->user_id === $ticket->created_by_id)
                    <span
                        class="rounded border border-brand-200/60 bg-brand-50 px-1.5 py-0.5 text-[10px] font-semibold text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/60 dark:text-brand-300"
                    >
                        {{ __('Author') }}
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2 text-[11px] text-gray-400 dark:text-slate-500">
                <span title="@ist($comment->created_at)" class="cursor-help">
                    {{ $comment->created_at->diffForHumans() }}
                </span>

                <!-- Edit Comment Action -->
                @can ('update', $comment)
                    <div class="ml-1 flex items-center gap-1 opacity-0 transition-opacity group-hover:opacity-100">
                        <button
                            type="button"
                            @click="editing = !editing"
                            class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-slate-300"
                            title="{{ __('Edit comment') }}"
                        >
                            <x-heroicon-m-pencil class="h-3.5 w-3.5" />
                        </button>
                    </div>
                @endcan
            </div>
        </div>

        <!-- Comment Body & Inline Edit -->
        <div x-data="{ editing: false, body: '{{ addslashes($comment->body) }}' }">
            <div
                x-show="!editing"
                class="whitespace-pre-line text-xs leading-relaxed text-gray-700 dark:text-slate-300"
            >
                {{ $comment->body }}
            </div>

            <!-- Comment Attachments -->
            @if ($comment->attachments && $comment->attachments->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2 border-t border-gray-100 pt-3 dark:border-slate-800">
                    @foreach ($comment->attachments as $att)
                        @if ($att->isImage())
                            <button
                                type="button"
                                @click="openLightbox('{{ route('attachments.show', $att) }}', '{{ addslashes($att->file_name) }}')"
                                class="overflow-hidden rounded-lg border border-gray-200 transition-all hover:border-brand-400 dark:border-slate-700"
                            >
                                <img src="{{ route('attachments.thumb', $att) }}" class="h-14 w-20 object-cover" />
                            </button>
                        @else
                            <a
                                href="{{ route('attachments.show', $att) }}"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-[11px] font-medium text-gray-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                            >
                                <x-heroicon-m-document class="h-3.5 w-3.5 text-brand-500" />
                                <span class="max-w-[120px] truncate">{{ $att->file_name }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif

            <!-- Inline Edit Form -->
            <div x-show="editing" x-cloak class="mt-2">
                <form action="{{ route('comments.update', $comment) }}" method="POST" class="space-y-2">
                    @csrf
                    @method ('PATCH')
                    <textarea
                        name="body"
                        rows="2"
                        required
                        x-model="body"
                        class="w-full rounded-xl border border-gray-200 bg-white p-2.5 text-xs text-gray-900 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                    ></textarea>
                    <div class="flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="editing = false"
                            class="px-2.5 py-1 text-xs text-gray-500 hover:text-gray-700 dark:text-slate-400 dark:hover:text-slate-200"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="shadow-xs rounded-lg bg-brand-500 px-3 py-1 text-xs font-semibold text-white hover:bg-brand-600"
                        >
                            {{ __('Save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
