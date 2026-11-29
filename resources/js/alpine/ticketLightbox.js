export default function ticketLightbox() {
    return {
        lightboxOpen: false,
        lightboxSrc: '',
        lightboxTitle: '',

        openLightbox(src, title) {
            this.lightboxSrc = src;
            this.lightboxTitle = title;
            this.lightboxOpen = true;
        },

        closeLightbox() {
            this.lightboxOpen = false;
            this.lightboxSrc = '';
            this.lightboxTitle = '';
        },
    };
}
