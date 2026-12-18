(function () {
    "use strict";

    const THEME_STORAGE_KEY = "gcet_jammu_theme_mode";
    const DARK_CLASS = "dark-mode";

    const state = {
        mode: "light", 
        modalEl: null,
        scrollBtnEl: null
    };

    document.addEventListener("DOMContentLoaded", () => {
        injectBaseThemeStyles();
        state.mode = resolveInitialTheme();
        applyTheme(state.mode, false);

        setupThemeToggleButton();
        setupSystemThemeListener();
        highlightActiveNavigationLink();
        setupAdmissionFormHandler();
        setupLoginFormHandler();
        setupGalleryLightbox();
        setupScrollToTopButton();
    });


    function resolveInitialTheme() {
        try {
            const savedMode = localStorage.getItem(THEME_STORAGE_KEY);
            if (savedMode === "dark" || savedMode === "light") {
                return savedMode;
            }
        } catch (err) {
            // Ignore storage access errors in restricted browser contexts
        }

        if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
            return "dark";
        }
        return "light";
    }

    function applyTheme(mode, shouldPersist = true) {
        const normalizedMode = mode === "dark" ? "dark" : "light";
        const isDark = normalizedMode === "dark";

        state.mode = normalizedMode;
        document.documentElement.setAttribute("data-theme", normalizedMode);
        document.body.classList.toggle(DARK_CLASS, isDark);

        if (shouldPersist) {
            try {
                localStorage.setItem(THEME_STORAGE_KEY, normalizedMode);
            } catch (err) {
                // Ignore storage quota or privacy mode errors
            }
        }

        updateThemeButtonLabel();
        document.dispatchEvent(
            new CustomEvent("gcet:themechange", { detail: { mode: normalizedMode } })
        );
    }

    function toggleTheme() {
        const nextMode = state.mode === "dark" ? "light" : "dark";
        applyTheme(nextMode, true);
    }

    function updateThemeButtonLabel() {
        const toggleBtn = document.getElementById("theme-mode-toggle");
        if (!toggleBtn) return;

        const isDark = state.mode === "dark";
        toggleBtn.textContent = isDark ? "Light Mode" : "Dark Mode";
        toggleBtn.setAttribute("aria-pressed", String(isDark));
        toggleBtn.setAttribute(
            "aria-label",
            isDark ? "Switch to Light Mode" : "Switch to Dark Mode"
        );
        toggleBtn.setAttribute(
            "title",
            isDark ? "Currently Dark Mode - Click for Light Mode" : "Currently Light Mode - Click for Dark Mode"
        );
    }

    function setupThemeToggleButton() {
        const nav = document.querySelector("nav");
        if (!nav || document.getElementById("theme-mode-toggle")) return;

        const button = document.createElement("button");
        button.id = "theme-mode-toggle";
        button.type = "button";
        button.className = "theme-toggle-btn";

        button.addEventListener("click", () => {
            toggleTheme();
        });

        nav.appendChild(button);
        updateThemeButtonLabel();
    }

    function setupSystemThemeListener() {
        if (!window.matchMedia) return;

        const mediaQuery = window.matchMedia("(prefers-color-scheme: dark)");
        const handleChange = (event) => {
            let hasExplicitPreference = false;
            try {
                hasExplicitPreference = Boolean(localStorage.getItem(THEME_STORAGE_KEY));
            } catch (err) {
                hasExplicitPreference = false;
            }

            if (!hasExplicitPreference) {
                applyTheme(event.matches ? "dark" : "light", false);
            }
        };

        if (typeof mediaQuery.addEventListener === "function") {
            mediaQuery.addEventListener("change", handleChange);
        } else if (typeof mediaQuery.addListener === "function") {
            mediaQuery.addListener(handleChange);
        }
    }

    function injectBaseThemeStyles() {
        if (document.getElementById("gcet-dynamic-theme-styles")) return;

        const style = document.createElement("style");
        style.id = "gcet-dynamic-theme-styles";
        style.textContent = `
            body,
            header,
            nav,
            main,
            section,
            footer,
            .faculty-card,
            .menu-item,
            .info-box,
            .about-section,
            .photo,
            .container {
                transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease;
            }

            .theme-toggle-btn {
                margin-left: 12px;
                padding: 6px 14px;
                border-radius: 6px;
                border: 1px solid #1b365d;
                background-color: #1b365d;
                color: #ffffff;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                vertical-align: middle;
            }

            .theme-toggle-btn:hover {
                opacity: 0.9;
            }

            .theme-toggle-btn:focus-visible {
                outline: 2px solid #ffb703;
                outline-offset: 2px;
            }

            body.dark-mode {
                background-color: #121417;
                color: #e6e9ef;
            }

            body.dark-mode header {
                background-color: #1a1f29;
                color: #f3f5f8;
                border-bottom: 1px solid #2c3442;
            }

            body.dark-mode nav {
                background-color: #171b24;
                border-bottom: 1px solid #2c3442;
            }

            body.dark-mode nav a {
                color: #9ec5fe;
            }

            body.dark-mode nav a.gcet-active-nav {
                color: #ffffff;
                background-color: #263248;
                border-radius: 4px;
                padding: 4px 8px;
            }

            body.dark-mode .theme-toggle-btn {
                background-color: #f1f5f9;
                color: #121417;
                border-color: #f1f5f9;
            }

            body.dark-mode main,
            body.dark-mode .container,
            body.dark-mode .welcome,
            body.dark-mode .about-section,
            body.dark-mode .info-box,
            body.dark-mode .faculty-card,
            body.dark-mode .menu-item,
            body.dark-mode .photo {
                background-color: #1b2029;
                color: #e6e9ef;
                border-color: #2e3748;
            }

            body.dark-mode h1,
            body.dark-mode h2,
            body.dark-mode h3 {
                color: #f8fafc;
            }

            body.dark-mode a {
                color: #8ab4f8;
            }

            body.dark-mode input,
            body.dark-mode select,
            body.dark-mode textarea {
                background-color: #242b38;
                color: #f8fafc;
                border: 1px solid #475569;
            }

            body.dark-mode footer {
                background-color: #171b24;
                color: #cbd5e1;
                border-top: 1px solid #2c3442;
            }

            .gcet-scroll-top-btn {
                position: fixed;
                right: 20px;
                bottom: 20px;
                z-index: 990;
                display: none;
                padding: 8px 14px;
                border-radius: 6px;
                border: 1px solid #1b365d;
                background-color: #1b365d;
                color: #ffffff;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            }

            body.dark-mode .gcet-scroll-top-btn {
                background-color: #263248;
                border-color: #64748b;
                color: #f8fafc;
            }
        `;
        document.head.appendChild(style);
    }

    function highlightActiveNavigationLink() {
        const navLinks = document.querySelectorAll("nav a[href]");
        if (!navLinks.length) return;

        const pathParts = window.location.pathname.split("/");
        const currentFile = (pathParts[pathParts.length - 1] || "home.html").toLowerCase();

        navLinks.forEach((link) => {
            const href = (link.getAttribute("href") || "").trim();
            if (!href || href.startsWith("http://") || href.startsWith("https://")) {
                return;
            }

            const cleanHref = href.split("?")[0].split("#")[0].toLowerCase();
            if (cleanHref === currentFile) {
                link.classList.add("gcet-active-nav");
                link.setAttribute("aria-current", "page");
                link.style.fontWeight = "700";
            }
        });
    }

    function setupAdmissionFormHandler() {
        const form = document.querySelector("main form:not(#student-login-form)");
        if (!form) return;

        const statusBox = document.createElement("div");
        statusBox.id = "admission-form-status";
        statusBox.setAttribute("role", "status");
        statusBox.setAttribute("aria-live", "polite");
        statusBox.style.marginTop = "14px";
        statusBox.style.fontWeight = "600";
        form.appendChild(statusBox);

        form.addEventListener("submit", (event) => {
            event.preventDefault();

            const fullNameInput = form.querySelector('input[type="text"]');
            const emailInput = form.querySelector('input[type="email"]');
            const phoneInput = form.querySelector('input[type="tel"]');
            const dobInput = form.querySelector('input[type="date"]');
            const courseSelect = form.querySelector("select");
            const addressInput = form.querySelector("textarea");
            const selectedGender = form.querySelector('input[name="gender"]:checked');

            const fullName = fullNameInput ? fullNameInput.value.trim() : "";
            const email = emailInput ? emailInput.value.trim() : "";
            const phone = phoneInput ? phoneInput.value.trim() : "";
            const dob = dobInput ? dobInput.value.trim() : "";
            const course = courseSelect ? courseSelect.value.trim() : "";
            const address = addressInput ? addressInput.value.trim() : "";

            if (!fullName) {
                showFormMessage(statusBox, "Please enter your full name.", true);
                fullNameInput?.focus();
                return;
            }

            if (!email || !emailInput.checkValidity()) {
                showFormMessage(statusBox, "Please enter a valid email address.", true);
                emailInput?.focus();
                return;
            }

            const digitsOnlyPhone = phone.replace(/\D/g, "");
            if (digitsOnlyPhone.length !== 10) {
                showFormMessage(statusBox, "Please enter a valid 10-digit mobile number.", true);
                phoneInput?.focus();
                return;
            }

            if (!selectedGender) {
                showFormMessage(statusBox, "Please select a gender option.", true);
                return;
            }

            if (!dob) {
                showFormMessage(statusBox, "Please select your date of birth.", true);
                dobInput?.focus();
                return;
            }

            if (!course) {
                showFormMessage(statusBox, "Please select a course.", true);
                courseSelect?.focus();
                return;
            }

            if (!address) {
                showFormMessage(statusBox, "Please enter your address.", true);
                addressInput?.focus();
                return;
            }

            const targetPage = (form.getAttribute("action") || "thanku.html").trim() || "thanku.html";
            window.location.href = targetPage;
        });

        form.addEventListener("reset", () => {
            statusBox.textContent = "";
        });
    }

    function setupLoginFormHandler() {
        const loginForm = document.getElementById("student-login-form");
        if (!loginForm) return;

        const statusBox = document.createElement("div");
        statusBox.id = "login-form-status";
        statusBox.setAttribute("role", "status");
        statusBox.setAttribute("aria-live", "polite");
        statusBox.style.marginTop = "14px";
        statusBox.style.fontWeight = "600";
        loginForm.appendChild(statusBox);

        loginForm.addEventListener("submit", (event) => {
            event.preventDefault();

            const emailInput = document.getElementById("student-email");
            const passwordInput = document.getElementById("student-password");

            const email = emailInput ? emailInput.value.trim() : "";
            const password = passwordInput ? passwordInput.value.trim() : "";

            if (!email || (emailInput && !emailInput.checkValidity())) {
                showFormMessage(statusBox, "Please enter a valid email address.", true);
                emailInput?.focus();
                return;
            }

            if (!password) {
                showFormMessage(statusBox, "Please enter your password.", true);
                passwordInput?.focus();
                return;
            }

            const targetAction = (loginForm.getAttribute("action") || "result.html").trim() || "result.html";
            window.location.href = targetAction;
        });

        loginForm.addEventListener("reset", () => {
            statusBox.textContent = "";
        });
    }

    function showFormMessage(container, message, isError) {
        container.textContent = message;
        container.style.color = isError ? "#d92d20" : "#15803d";
    }

    function setupGalleryLightbox() {
        const photos = document.querySelectorAll(".gallery-grid .photo img");
        if (!photos.length) return;

        const overlay = document.createElement("div");
        overlay.id = "gcet-gallery-modal";
        overlay.setAttribute("role", "dialog");
        overlay.setAttribute("aria-modal", "true");
        overlay.setAttribute("aria-label", "Expanded gallery photo");
        overlay.style.cssText = [
            "position: fixed",
            "inset: 0",
            "z-index: 1000",
            "display: none",
            "flex-direction: column",
            "align-items: center",
            "justify-content: center",
            "padding: 24px",
            "background-color: rgba(0, 0, 0, 0.85)"
        ].join(";");

        const closeBtn = document.createElement("button");
        closeBtn.type = "button";
        closeBtn.textContent = "Close";
        closeBtn.style.cssText = [
            "align-self: flex-end",
            "margin-bottom: 12px",
            "padding: 6px 14px",
            "border-radius: 6px",
            "border: 1px solid #ffffff",
            "background-color: #1f2937",
            "color: #ffffff",
            "font-weight: 600",
            "cursor: pointer"
        ].join(";");

        const modalImg = document.createElement("img");
        modalImg.style.cssText = [
            "max-width: 90vw",
            "max-height: 75vh",
            "border-radius: 8px",
            "object-fit: contain",
            "background-color: #111827"
        ].join(";");

        const captionText = document.createElement("p");
        captionText.style.cssText = [
            "margin-top: 12px",
            "color: #f9fafb",
            "font-size: 16px",
            "font-weight: 600",
            "text-align: center"
        ].join(";");

        overlay.appendChild(closeBtn);
        overlay.appendChild(modalImg);
        overlay.appendChild(captionText);
        document.body.appendChild(overlay);
        state.modalEl = overlay;

        const closeModal = () => {
            overlay.style.display = "none";
            modalImg.src = "";
        };

        closeBtn.addEventListener("click", closeModal);
        overlay.addEventListener("click", (event) => {
            if (event.target === overlay) {
                closeModal();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && overlay.style.display === "flex") {
                closeModal();
            }
        });

        photos.forEach((img) => {
            img.style.cursor = "pointer";
            img.setAttribute("tabindex", "0");
            img.setAttribute("role", "button");

            const openModal = () => {
                const cardLabel =
                    img.closest(".photo")?.querySelector("p")?.textContent?.trim() ||
                    img.getAttribute("alt") ||
                    "GCET Jammu Photo";
                modalImg.src = img.currentSrc || img.src;
                modalImg.alt = img.getAttribute("alt") || cardLabel;
                captionText.textContent = cardLabel;
                overlay.style.display = "flex";
                closeBtn.focus();
            };

            img.addEventListener("click", openModal);
            img.addEventListener("keydown", (event) => {
                if (event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    openModal();
                }
            });
        });
    }

    function setupScrollToTopButton() {
        const button = document.createElement("button");
        button.id = "gcet-scroll-top";
        button.type = "button";
        button.className = "gcet-scroll-top-btn";
        button.textContent = "Top";
        button.setAttribute("aria-label", "Scroll back to top");

        button.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        const updateVisibility = () => {
            button.style.display = window.scrollY > 240 ? "inline-block" : "none";
        };

        window.addEventListener("scroll", updateVisibility, { passive: true });
        document.body.appendChild(button);
        state.scrollBtnEl = button;
        updateVisibility();
    }
})();