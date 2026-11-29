import fileCollector from './fileCollector';

export default function ticketEditor(config = {}) {
    return {
        ...fileCollector(config),
        removedAttachments: [],

        init() {
            if (!config.redirectUrl) {
                return;
            }

            // If user arrived via browser Back button after submission, redirect forward to show page
            window.addEventListener('pageshow', (event) => {
                const isBackForward =
                    event.persisted ||
                    (window.performance && window.performance.navigation && window.performance.navigation.type === 2);

                if (isBackForward) {
                    window.location.replace(config.redirectUrl);
                }
            });
        },

        markRemoved(attachmentId) {
            if (!this.removedAttachments.includes(attachmentId)) {
                this.removedAttachments.push(attachmentId);
            }
        },

        undoRemoval(attachmentId) {
            this.removedAttachments = this.removedAttachments.filter((id) => id !== attachmentId);
        },
    };
}
