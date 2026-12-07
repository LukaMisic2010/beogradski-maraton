(function () {
    "use strict";

    // Tema se primenjuje pre CSS-a da pri otvaranju nema bljeska druge teme.
    const storageKey = "marathon.theme";
    let theme = "dark";
    try {
        if (localStorage.getItem(storageKey) === "light") theme = "light";
    } catch (_) {
        // Sajt radi i kada pregledač zabrani lokalno skladište.
    }

    function applyTheme(value) {
        theme = value === "light" ? "light" : "dark";
        document.documentElement.dataset.theme = theme;
        document.querySelectorAll("[data-theme-toggle]").forEach(function (button) {
            button.textContent = theme === "dark" ? "☀ Svetla tema" : "◐ Tamna tema";
            button.setAttribute("aria-label", theme === "dark" ? "Uključi svetlu temu" : "Uključi tamnu temu");
            button.setAttribute("aria-pressed", String(theme === "light"));
        });
    }

    applyTheme(theme);
    document.addEventListener("DOMContentLoaded", function () {
        applyTheme(theme);
        document.querySelectorAll("[data-theme-toggle]").forEach(function (button) {
            button.addEventListener("click", function () {
                applyTheme(theme === "dark" ? "light" : "dark");
                try { localStorage.setItem(storageKey, theme); } catch (_) {}
            });
        });
    });
    window.addEventListener("storage", function (event) {
        if (event.key === storageKey || event.key === null) applyTheme(event.newValue);
    });
})();
