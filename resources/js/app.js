import Alpine from "alpinejs";
// Vercel analytics
import { inject } from '@vercel/analytics';

inject();
window.Alpine = Alpine;

document.addEventListener("alpine:init", () => {
    Alpine.data("productCarousel", () => ({
        scrollContainer: null,
        canScrollLeft: false,
        canScrollRight: true,
        autoplay: null,
        intersectionObserver: null,
        inView: false,

        init() {
            this.scrollContainer = this.$refs.track;

            const prefersReducedMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)",
            ).matches;

            if (!prefersReducedMotion && "IntersectionObserver" in window) {
                // Only run autoplay while the carousel is actually visible.
                this.intersectionObserver = new IntersectionObserver(
                    (entries) => {
                        this.inView = entries[0]?.isIntersecting ?? false;
                        if (this.inView) {
                            this.startAutoplay();
                        } else {
                            this.pauseAutoplay();
                        }
                    },
                    { threshold: 0.3 },
                );
                this.intersectionObserver.observe(this.$root);
            }

            setTimeout(() => this.updateButtons(), 100);

            this.$root.addEventListener("destroy", () => this.destroy());
        },
        destroy() {
            this.pauseAutoplay();
            if (this.intersectionObserver) {
                this.intersectionObserver.disconnect();
                this.intersectionObserver = null;
            }
        },
        updateButtons() {
            if (!this.scrollContainer) return;
            const el = this.scrollContainer;
            this.canScrollLeft = el.scrollLeft > 1;
            this.canScrollRight =
                Math.ceil(el.scrollLeft) < el.scrollWidth - el.clientWidth - 1;
        },
        scrollBy(direction) {
            if (!this.scrollContainer) return;
            const cardWidth =
                this.scrollContainer.querySelector("[data-carousel-card]")
                    ?.offsetWidth || 300;
            const gap = 24;
            this.scrollContainer.scrollBy({
                left: direction * (cardWidth + gap),
                behavior: "smooth",
            });
            setTimeout(() => this.updateButtons(), 350);
        },
        startAutoplay() {
            if (this.autoplay) return; // already running
            this.autoplay = setInterval(() => {
                if (!this.canScrollRight) {
                    this.scrollContainer.scrollTo({
                        left: 0,
                        behavior: "smooth",
                    });
                    setTimeout(() => this.updateButtons(), 350);
                } else {
                    this.scrollBy(1);
                }
            }, 4000);
        },
        pauseAutoplay() {
            clearInterval(this.autoplay);
            this.autoplay = null;
        },
        resumeAutoplay() {
            // Only resume when visible (manual hover/focus interaction).
            if (this.inView !== false) this.startAutoplay();
        },
    }));
});
Alpine.start();
