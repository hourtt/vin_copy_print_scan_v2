// Append only the next batch, either to one filtered grid or to the catalog groups.
function initCatalogLoadMore() {
    const buttons = document.querySelectorAll("[data-load-more]");

    buttons.forEach((button) => {
        if (button.dataset.bound) return;
        button.dataset.bound = "true";

        button.addEventListener("click", async () => {
            if (button.disabled) return;
            if (button.dataset.refreshCatalog) {
                window.location.reload();
                return;
            }

            const isCatalog = button.hasAttribute("data-catalog-load-more");
            const target = isCatalog
                ? document.querySelector("[data-catalog-groups]")
                : button.closest("[data-category-section]")?.querySelector("[data-category-grid]");
            if (!target) return;

            button.disabled = true;
            button.textContent = button.dataset.loadingLabel || "Loading...";

            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 15000);

            try {
                const response = await fetch(button.dataset.loadMore, {
                    signal: controller.signal,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });

                if (response.status === 410) {
                    button.dataset.refreshCatalog = "true";
                    button.disabled = false;
                    button.textContent = button.dataset.refreshLabel || button.dataset.label || "Refresh catalog";
                    return;
                }

                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                const data = await response.json();
                if (isCatalog) {
                    const groups = new Map(Array.from(
                        target.querySelectorAll("[data-catalog-category]"),
                        (group) => [group.dataset.catalogCategory, group],
                    ));
                    for (const group of data.groups) {
                        const existing = groups.get(String(group.categoryId));
                        const fragment = document.createElement("template");
                        fragment.innerHTML = group.html;
                        if (existing) {
                            const cards = fragment.content.querySelector("[data-category-grid]");
                            existing.querySelector("[data-category-grid]").append(...cards.children);
                        } else {
                            target.append(fragment.content);
                        }
                    }
                    const lastItem = document.querySelector("[data-catalog-last-item]");
                    if (lastItem) lastItem.textContent = String(Number(lastItem.textContent) + data.count);
                } else {
                    target.insertAdjacentHTML("beforeend", data.html);
                }

                if (data.nextUrl) {
                    button.dataset.loadMore = data.nextUrl;
                    button.disabled = false;
                    button.textContent = button.dataset.label || "Load more";
                } else {
                    button.remove();
                }
            } catch {
                button.disabled = false;
                button.textContent = "Try again";
            } finally {
                clearTimeout(timeout);
            }
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCatalogLoadMore);
} else {
    initCatalogLoadMore();
}
