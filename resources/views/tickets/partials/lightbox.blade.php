<!-- Image Lightbox Modal -->
<div
    x-show="lightboxOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex cursor-pointer select-none items-center justify-center bg-gray-950/85 p-4 backdrop-blur-md sm:p-6 md:p-10"
    @click="closeLightbox()"
    role="dialog"
    aria-modal="true"
>
    <!-- Floating Modern Close Hint (Top Center) -->
    <div class="pointer-events-none fixed inset-x-0 top-5 z-10 flex justify-center">
        <span
            class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-medium text-gray-300 shadow-lg backdrop-blur-md"
        >
            <x-heroicon-m-x-mark class="h-3.5 w-3.5 text-gray-400" />
            <span>{{ __('Click anywhere outside the card to close') }}</span>
            <kbd
                class="ml-1 rounded border border-white/20 bg-white/10 px-1.5 py-0.5 text-[9px] font-semibold text-gray-200"
                >Esc</kbd
            >
        </span>
    </div>

    <!-- Modal Content Card (The bounded area: clicking inside will NOT close) -->
    <div
        class="relative flex max-h-[88vh] w-auto max-w-4xl cursor-default flex-col overflow-hidden rounded-2xl border border-white/20 bg-gray-900/95 shadow-2xl ring-1 ring-black/40"
        @click.stop
    >
        <!-- Top Header Bar inside the card boundary -->
        <div
            class="flex shrink-0 items-center justify-between gap-4 border-b border-white/10 bg-gray-900 px-4 py-3 text-white"
        >
            <div class="flex min-w-0 items-center gap-2">
                <x-heroicon-m-photo class="h-4 w-4 shrink-0 text-brand-400" />
                <span class="truncate text-xs font-semibold text-gray-200 sm:text-sm" x-text="lightboxTitle"></span>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <!-- Open in New Tab -->
                <a
                    :href="lightboxSrc"
                    target="_blank"
                    title="{{ __('Open original in new tab') }}"
                    class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs font-medium text-gray-300 transition-colors hover:bg-white/10 hover:text-white"
                >
                    <x-heroicon-m-arrow-top-right-on-square class="h-3.5 w-3.5" />
                    <span class="hidden sm:inline">{{ __('Open') }}</span>
                </a>

                <!-- Close Button -->
                <button
                    type="button"
                    @click="closeLightbox()"
                    title="{{ __('Close preview') }}"
                    class="rounded-lg border border-white/10 p-1.5 text-gray-300 transition-colors hover:bg-rose-500/80 hover:text-white"
                >
                    <x-heroicon-m-x-mark class="h-4 w-4" />
                </button>
            </div>
        </div>

        <!-- Inner Image Display Area -->
        <div class="flex max-h-[78vh] items-center justify-center overflow-auto bg-black/70 p-3">
            <img
                :src="lightboxSrc"
                :alt="lightboxTitle"
                class="max-h-[74vh] w-auto max-w-full select-none rounded-lg object-contain shadow-md"
            />
        </div>
    </div>
</div>
