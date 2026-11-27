(() => {
    "use strict";

    const MOBILE_NAV_QUERY = "(max-width: 1100px)";
    const isMobileNav = () => window.matchMedia(MOBILE_NAV_QUERY).matches;
    const menuToggle = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#primary-navigation");

    if (menuToggle && navigation) {
        const closeAllSubmenus = (except) => {
            navigation.querySelectorAll(".nav-item.has-sub.is-open").forEach((item) => {
                if (except && item.contains(except)) return;
                item.classList.remove("is-open");
                const trigger = item.querySelector(":scope > .nav-trigger");
                if (trigger) trigger.setAttribute("aria-expanded", "false");
            });
        };

        const closeMobileMenu = () => {
            menuToggle.setAttribute("aria-expanded", "false");
            navigation.classList.remove("is-open");
        };

        menuToggle.addEventListener("click", () => {
            const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
            menuToggle.setAttribute("aria-expanded", String(!isOpen));
            navigation.classList.toggle("is-open", !isOpen);
        });

        // Dropdown triggers: click / Enter / Space toggle the submenu (touch and keyboard friendly).
        navigation.querySelectorAll(".nav-trigger").forEach((trigger) => {
            trigger.addEventListener("click", (event) => {
                event.stopPropagation();
                const item = trigger.parentElement;
                const willOpen = !item.classList.contains("is-open");
                closeAllSubmenus(item); // keep ancestors open, close everything else
                item.querySelectorAll(".nav-item.has-sub.is-open").forEach((child) => {
                    if (child !== item) {
                        child.classList.remove("is-open");
                        child.querySelector(":scope > .nav-trigger")?.setAttribute("aria-expanded", "false");
                    }
                });
                item.classList.toggle("is-open", willOpen);
                trigger.setAttribute("aria-expanded", String(willOpen));
            });
        });

        navigation.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => {
                closeAllSubmenus();
                if (isMobileNav()) closeMobileMenu();
            });
        });

        document.addEventListener("click", (event) => {
            if (!navigation.contains(event.target)) closeAllSubmenus();
        });

        document.addEventListener("keydown", (event) => {
            if (event.key !== "Escape") return;
            const openItem = navigation.querySelector(".nav-item.has-sub.is-open");
            closeAllSubmenus();
            if (openItem) openItem.querySelector(":scope > .nav-trigger")?.focus();
        });

        window.matchMedia(MOBILE_NAV_QUERY).addEventListener("change", () => {
            closeAllSubmenus();
            closeMobileMenu();
        });
    }

    // Section menu on content pages (collapsible on small screens).
    const sectionToggle = document.querySelector(".section-nav-toggle");
    const sectionBody = document.querySelector("#section-nav-body");
    if (sectionToggle && sectionBody) {
        sectionToggle.addEventListener("click", () => {
            const isOpen = sectionToggle.getAttribute("aria-expanded") === "true";
            sectionToggle.setAttribute("aria-expanded", String(!isOpen));
            sectionBody.classList.toggle("is-open", !isOpen);
        });
    }

    document.querySelectorAll("[data-countdown]").forEach((counter) => {
        const deadline = new Date(counter.dataset.deadline);
        const fields = {
            days: counter.querySelector("[data-days]"),
            hours: counter.querySelector("[data-hours]"),
            minutes: counter.querySelector("[data-minutes]"),
            seconds: counter.querySelector("[data-seconds]"),
        };
        const liveRegion = counter.querySelector("[data-countdown-live]");

        if (Number.isNaN(deadline.getTime()) || Object.values(fields).some((field) => !field)) {
            counter.setAttribute("data-countdown-error", "true");
            if (liveRegion) liveRegion.textContent = "The abstract deadline countdown is unavailable.";
            return;
        }

        const updateCountdown = () => {
            const remainingSeconds = Math.max(0, Math.floor((deadline.getTime() - Date.now()) / 1000));
            const days = Math.floor(remainingSeconds / 86400);
            const hours = Math.floor((remainingSeconds % 86400) / 3600);
            const minutes = Math.floor((remainingSeconds % 3600) / 60);
            const seconds = remainingSeconds % 60;

            fields.days.textContent = String(days).padStart(2, "0");
            fields.hours.textContent = String(hours).padStart(2, "0");
            fields.minutes.textContent = String(minutes).padStart(2, "0");
            fields.seconds.textContent = String(seconds).padStart(2, "0");

            if (remainingSeconds === 0) {
                counter.classList.add("is-expired");
                if (liveRegion) liveRegion.textContent = "The proposed abstract submission deadline has passed.";
            }
        };

        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    });

    document.querySelectorAll("[data-tabs]").forEach((tabGroup) => {
        const tabs = Array.from(tabGroup.querySelectorAll('[role="tab"]'));
        const panels = tabs.map((tab) => document.getElementById(tab.getAttribute("aria-controls")));

        if (tabs.length === 0 || panels.some((panel) => !panel)) return;

        const activateTab = (activeTab, moveFocus) => {
            tabs.forEach((tab, index) => {
                const isActive = tab === activeTab;
                tab.setAttribute("aria-selected", String(isActive));
                tab.tabIndex = isActive ? 0 : -1;
                panels[index].hidden = !isActive;
            });
            if (moveFocus) activeTab.focus();
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener("click", () => activateTab(tab, false));
            tab.addEventListener("keydown", (event) => {
                let nextIndex;
                if (event.key === "ArrowRight" || event.key === "ArrowDown") nextIndex = (index + 1) % tabs.length;
                if (event.key === "ArrowLeft" || event.key === "ArrowUp") nextIndex = (index - 1 + tabs.length) % tabs.length;
                if (event.key === "Home") nextIndex = 0;
                if (event.key === "End") nextIndex = tabs.length - 1;
                if (nextIndex !== undefined) {
                    event.preventDefault();
                    activateTab(tabs[nextIndex], true);
                }
            });
        });
    });

    const abstractInput = document.querySelector("#abstract-text");
    const wordCount = document.querySelector("[data-word-count]");
    if (abstractInput && wordCount) {
        abstractInput.addEventListener("input", () => {
            const words = abstractInput.value.trim().split(/\s+/).filter(Boolean).length;
            wordCount.textContent = `${words} ${words === 1 ? "word" : "words"}`;
        });
    }

    document.querySelectorAll("[data-demo-form]").forEach((form) => {
        form.addEventListener("invalid", () => {
            const feedback = form.querySelector(".form-feedback");
            if (feedback) {
                feedback.dataset.state = "error";
                feedback.textContent = "Please review the highlighted fields and complete the form requirements.";
            }
        }, true);

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const feedback = form.querySelector(".form-feedback");
            if (!feedback) return;

            if (!form.reportValidity()) {
                feedback.dataset.state = "error";
                feedback.textContent = "Please review the highlighted fields and complete the form requirements.";
                return;
            }

            if (form.querySelector("#abstract-text")) {
                const words = form.querySelector("#abstract-text").value.trim().split(/\s+/).filter(Boolean).length;
                if (words < 150 || words > 250) {
                    feedback.dataset.state = "error";
                    feedback.textContent = `The proposed abstract must contain 150–250 words. This draft contains ${words} words.`;
                    form.querySelector("#abstract-text").focus();
                    return;
                }
            }

            feedback.dataset.state = "success";
            feedback.textContent = "Preview validated in this browser only. Nothing has been sent or stored.";
        });
    });
})();
