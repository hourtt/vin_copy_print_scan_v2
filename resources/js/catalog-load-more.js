// "Load more" for the filtered product catalog.
//
// Each category section on the catalog renders a capped first page. Clicking
// its button fetches the next page for that category only and appends the
// cards to the section's grid, so a category's products stay together instead
// of being spread over catalog pages.

function initCatalogLoadMore() {
    const buttons = document.querySelectorAll("[data-load-more]");

    buttons.forEach((button) => {
        if (button.dataset.bound) return;
        button.dataset.bound = "true";

        button.addEventListener("click", async () => {
            const section = button.closest("[data-category-section]");
            const grid = section?.querySelector("[data-category-grid]");
            if (!grid) return;

            const url = new URL(button.dataset.loadMore, window.location.origin);
            const page = Number(button.dataset.nextPage || 2);

            // Keep the active filters and sort from the current URL.
            new URLSearchParams(window.location.search).forEach((value, key) => {
                if (key !== "page" && key !== "per_page") {
                    url.searchParams.append(key, value);
                }
            });

            url.searchParams.set("page", String(page));
            url.searchParams.set(
                "per_page",
                button.dataset.perPage || "24",
            );

            button.disabled = true;
            button.textContent = "Loading...";

            try {
                const response = await fetch(url, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });

                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                const data = await response.json();
                grid.insertAdjacentHTML("beforeend", data.html);

                const loaded = section.querySelector("[data-loaded-count]");
                if (loaded) {
                    loaded.textContent = String(
                        grid.children.length,
                    );
                }

                if (data.hasMore) {
                    button.dataset.nextPage = String(page + 1);
                    button.disabled = false;
                    button.textContent = "Load more";
                } else {
                    button.remove();
                }
            } catch {
                button.disabled = false;
                button.textContent = "Try again";
            }
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCatalogLoadMore);
} else {
    initCatalogLoadMore();
}
