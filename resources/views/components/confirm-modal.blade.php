<!-- Modern Project Confirmation Modal (Custom Theme Replacement for Browser Alerts) -->
<div
    x-data="{
    open: false,
    title: '',
    message: '',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    isDanger: true,
    formToSubmit: null,
    callback: null,
    showConfirm(options) {
        this.title = options.title || '{{ __('Confirm Action') }}';
        this.message = options.message || '{{ __('Are you sure you want to proceed?') }}';
        this.confirmText = options.confirmText || '{{ __('Confirm') }}';
        this.cancelText = options.cancelText || '{{ __('Cancel') }}';
        this.isDanger = options.isDanger !== undefined ? options.isDanger : true;
        this.formToSubmit = options.form || null;
        this.callback = options.onConfirm || null;
        this.open = true;
    },
    confirmAction() {
        this.open = false;
        if (this.formToSubmit) {
            if (typeof this.formToSubmit === 'string') {
                const el = document.getElementById(this.formToSubmit);
                if (el) el.submit();
            } else if (this.formToSubmit instanceof HTMLFormElement) {
                this.formToSubmit.submit();
            }
        } else if (this.callback) {
            this.callback();
        }
    }
}"
    @open-confirm-modal.window="showConfirm($event.detail)"
    x-show="open"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="backdrop-blur-xs fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4 dark:bg-slate-950/75"
    @click.self="open = false"
    @keydown.escape.window="open = false"
    role="dialog"
    aria-modal="true"
>
    <div
        class="relative w-full max-w-sm space-y-4 rounded-2xl border border-gray-100 bg-white p-6 text-center shadow-2xl dark:border-slate-800 dark:bg-slate-900"
        @click.stop
    >
        <!-- Icon -->
        <div
            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full"
            :class="isDanger
                ? 'bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-800/50'
                : 'bg-brand-50 dark:bg-brand-950/50 text-brand-600 dark:text-brand-400 border border-brand-100 dark:border-brand-800/50'"
        >
            <template x-if="isDanger">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6" />
            </template>
            <template x-if="!isDanger">
                <x-heroicon-o-question-mark-circle class="h-6 w-6" />
            </template>
        </div>

        <!-- Copy -->
        <div>
            <h4 class="text-base font-bold tracking-tight text-gray-900 dark:text-white" x-text="title"></h4>
            <p class="mt-1.5 text-xs leading-relaxed text-gray-500 dark:text-slate-400" x-text="message"></p>
        </div>

        <!-- Buttons -->
        <div class="flex items-center gap-2.5 pt-1">
            <button
                type="button"
                @click="open = false"
                class="shadow-2xs flex-1 rounded-xl border border-gray-200/90 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition-all hover:border-gray-300 hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-slate-600 dark:hover:bg-slate-700"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                @click="confirmAction()"
                class="shadow-xs flex-1 rounded-xl px-3.5 py-2 text-xs font-semibold text-white transition-all"
                :class="isDanger
                    ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20'
                    : 'bg-brand-500 hover:bg-brand-600 shadow-brand-500/20'"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>
