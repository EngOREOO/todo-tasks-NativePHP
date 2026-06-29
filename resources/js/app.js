// Alpine is bundled with Livewire. Register reusable helpers on init.
document.addEventListener('alpine:init', () => {
    // Swipe-to-delete row. Pass a callback to run when the swipe passes the threshold.
    window.Alpine.data('swipeRow', (onDelete) => ({
        x: 0,
        startX: 0,
        dragging: false,
        threshold: 96,

        start(e) {
            this.dragging = true;
            this.startX = e.touches[0].clientX;
            // Disable the snap transition while the finger is down.
            this.$refs.card.style.transition = 'none';
        },

        move(e) {
            if (!this.dragging) return;
            const delta = e.touches[0].clientX - this.startX;
            // Only allow swiping left (negative), with a little rubber-banding.
            this.x = delta < 0 ? Math.max(delta, -160) : delta * 0.2;
        },

        end() {
            this.dragging = false;
            this.$refs.card.style.transition = 'transform .18s ease';
            if (this.x < -this.threshold) {
                // Fling off-screen, then delete.
                this.x = -window.innerWidth;
                setTimeout(() => onDelete(), 140);
            } else {
                this.x = 0;
            }
        },
    }));
});
