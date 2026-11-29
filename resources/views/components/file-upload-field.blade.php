@props ([
    'name' => 'attachments[]',
    'maxFiles' => 10,
    'maxSizeMb' => 10,
    'accept' => 'image/png,image/jpeg,image/webp,image/gif,application/pdf,.doc,.docx,.txt,.csv,.log,.zip',
])

<div>
    <!-- Hidden actual file input submitted with the form -->
    <input type="file" name="{{ $name }}" x-ref="actualFileInput" multiple class="hidden" />

    <!-- Queued File Previews (Thumbnails & File Badges with Remove 'X') -->
    <div x-show="selectedFiles.length > 0" x-cloak class="pt-1">
        <div class="flex flex-wrap gap-2.5">
            <template x-for="(item, index) in selectedFiles" :key="index">
                <div
                    class="shadow-2xs group relative flex items-center gap-2 rounded-xl border border-gray-200 bg-white p-1.5 transition-all hover:border-gray-300 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-slate-600"
                >
                    <!-- Image Thumbnail -->
                    <template x-if="item.isImage">
                        <img
                            :src="item.previewUrl"
                            class="h-12 w-12 shrink-0 rounded-lg border border-gray-100 bg-gray-50 object-cover dark:border-slate-700 dark:bg-slate-900"
                        />
                    </template>

                    <!-- Document Icon for Non-Images -->
                    <template x-if="!item.isImage">
                        <div
                            class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-lg border border-gray-100 bg-gray-50 text-brand-600 dark:border-slate-700 dark:bg-slate-900 dark:text-brand-400"
                        >
                            <x-heroicon-m-document class="h-5 w-5" />
                            <span
                                class="text-[9px] font-semibold uppercase tracking-wider text-gray-500 dark:text-slate-400"
                                x-text="item.name.split('.').pop() || 'FILE'"
                            ></span>
                        </div>
                    </template>

                    <!-- Name & Size -->
                    <div class="min-w-0 max-w-[140px] pr-6">
                        <p
                            class="truncate text-xs font-medium text-gray-800 dark:text-slate-200"
                            :title="item.name"
                            x-text="item.name"
                        ></p>
                        <p class="text-[10px] text-gray-400 dark:text-slate-500" x-text="item.size"></p>
                    </div>

                    <!-- Remove 'X' Button -->
                    <button
                        type="button"
                        @click="removeFile(index)"
                        title="{{ __('Remove file') }}"
                        class="absolute right-1 top-1 rounded-full bg-gray-100 p-1 text-gray-500 transition-colors hover:bg-rose-100 hover:text-rose-600 dark:bg-slate-700 dark:text-slate-400 dark:hover:bg-rose-950/60 dark:hover:text-rose-300"
                    >
                        <x-heroicon-m-x-mark class="h-3.5 w-3.5" />
                    </button>
                </div>
            </template>
        </div>
    </div>

    <!-- Error Message -->
    <div x-show="errorMessage" x-cloak class="mt-2 text-xs font-medium text-rose-600 dark:text-rose-400">
        <span x-text="errorMessage"></span>
    </div>

    <!-- Attachment Trigger Button Row -->
    <div class="flex items-center gap-2.5 pt-2">
        <label
            class="shadow-2xs inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-all hover:border-gray-300 hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-slate-750"
        >
            <x-heroicon-m-paper-clip class="h-4 w-4 text-gray-500 dark:text-slate-400" />
            <span>{{ __('Attach Files') }}</span>
            <input type="file" multiple class="hidden" @change="handleFileSelect($event)" accept="{{ $accept }}" />
        </label>

        <span
            x-show="selectedFiles.length > 0"
            x-cloak
            class="rounded-full border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-800/50 dark:bg-brand-950/50 dark:text-brand-300"
        >
            <span x-text="selectedFiles.length"></span>/{{ $maxFiles }} {{ __('files') }}
        </span>
        <span class="text-[11px] text-gray-400 dark:text-slate-500">
            {{
                __('Up to :max files (max :sizeMB each: images, PDF, docs, logs, zip)', [
                    'max' => $maxFiles,
                    'size' => $maxSizeMb,
                ])
            }}
        </span>
    </div>

    <!-- Oversized File Modal Dialog -->
    <div
        x-show="sizeErrorModal"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="backdrop-blur-xs fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4"
        @click.self="sizeErrorModal = false"
        @keydown.escape.window="sizeErrorModal = false"
        role="alertdialog"
        aria-modal="true"
    >
        <div
            class="w-full max-w-sm space-y-4 rounded-2xl border border-gray-100 bg-white p-6 text-center shadow-2xl dark:border-slate-800 dark:bg-slate-900"
            @click.stop
        >
            <div
                class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-rose-100 bg-rose-50 text-rose-600 dark:border-rose-800/40 dark:bg-rose-950/50 dark:text-rose-400"
            >
                <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
            </div>

            <div>
                <h4 class="text-base font-bold text-gray-900 dark:text-white">{{ __('File Too Large') }}</h4>
                <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">
                    {{ __('The maximum allowed file size is') }}
                    <strong class="text-gray-800 dark:text-slate-200">{{ $maxSizeMb }} MB</strong>.
                </p>
                <div
                    class="mt-3 rounded-xl border border-gray-200/80 bg-gray-50 p-2.5 text-left dark:border-slate-700 dark:bg-slate-800"
                >
                    <p
                        class="truncate text-xs font-semibold text-gray-800 dark:text-slate-200"
                        x-text="oversizedFileName"
                    ></p>
                    <p class="mt-0.5 text-[11px] font-medium text-rose-600 dark:text-rose-400">
                        {{ __('Size:') }} <span x-text="oversizedFileSize"></span> ({{ __('exceeds limit') }})
                    </p>
                </div>
            </div>

            <button
                type="button"
                @click="sizeErrorModal = false"
                class="shadow-xs w-full rounded-xl bg-gray-900 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-gray-800 dark:bg-brand-500 dark:hover:bg-brand-600"
            >
                {{ __('Got it') }}
            </button>
        </div>
    </div>
</div>
