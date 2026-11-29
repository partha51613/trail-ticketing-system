export default function confirmModal(defaults = {}) {
    return {
        open: false,
        title: '',
        message: '',
        confirmText: defaults.confirmText || 'Confirm',
        cancelText: defaults.cancelText || 'Cancel',
        isDanger: true,
        formToSubmit: null,
        callback: null,

        showConfirm(options = {}) {
            this.title = options.title || defaults.title || 'Confirm Action';
            this.message = options.message || defaults.message || 'Are you sure you want to proceed?';
            this.confirmText = options.confirmText || defaults.confirmText || 'Confirm';
            this.cancelText = options.cancelText || defaults.cancelText || 'Cancel';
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
        },
    };
}
