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
// Keep the storefront language selector active after Alpine soft navigation.
const bindLanguageSwitcher = () => {
    document.querySelectorAll("[data-locale]").forEach((button) => {
        if (button.dataset.localeBound) return;
        button.dataset.localeBound = "true";
    });
};

// Session is updated before navigating so the next HTML response uses the new locale.
const switchLocale = async (locale) => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const response = await fetch("/language", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": token || "" },
        body: JSON.stringify({ locale }),
    });
    if (!response.ok) throw new Error("Unable to save language preference.");
    if (window.Alpine?.navigate && !document.querySelector('[data-livewire-snapshot]')) {
        window.Alpine.navigate(window.location.href);
    } else {
        // Preserve Filament's unsaved form warning on admin pages.
        window.location.assign(window.location.href);
    }
};

document.addEventListener("click", async (event) => {
    const button = event.target.closest("[data-locale]");
    if (!button) return;
    event.preventDefault();
    const locale = button.dataset.locale;
    const switcher = button.closest(".language-switch");
    const previousIndex = switcher?.style.getPropertyValue("--language-index");
    if (switcher && button.dataset.localeIndex !== undefined) {
        switcher.style.setProperty("--language-index", button.dataset.localeIndex);
        switcher.querySelectorAll(".language-option").forEach((item) => item.classList.toggle("is-active", item === button));
    }
    document.querySelectorAll("[data-locale]").forEach((item) => (item.disabled = true));
    try {
        await switchLocale(locale);
    } catch (error) {
        document.querySelectorAll("[data-locale]").forEach((item) => (item.disabled = false));
        if (switcher && previousIndex !== "") switcher.style.setProperty("--language-index", previousIndex);
        switcher?.querySelectorAll(".language-option").forEach((item) => item.classList.toggle("is-active", item.hasAttribute("aria-current")));
        console.error(error);
    }
});

window.openLogoutModal = () => {
    const overlay = document.getElementById("modal-logout");
    if (!overlay) return;
    overlay.classList.add("active");
    document.body.style.overflow = "hidden";
};
window.closeLogoutModal = () => {
    const overlay = document.getElementById("modal-logout");
    if (!overlay) return;
    overlay.classList.remove("active");
    document.body.style.overflow = "";
};
document.addEventListener("click", (event) => {
    if (event.target.id === "modal-logout") window.closeLogoutModal();
});
document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") window.closeLogoutModal();
});
document.addEventListener("alpine:navigated", bindLanguageSwitcher);
bindLanguageSwitcher();
Alpine.start();
