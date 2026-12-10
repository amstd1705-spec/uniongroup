(() => {
    "use strict";

    const i18n = Object.assign({
        countdownUnavailable: "The abstract deadline countdown is unavailable.",
        countdownExpired: "The proposed abstract submission deadline has passed.",
        word: "word",
        words: "words",
        formInvalid: "Please review the highlighted fields and complete the form requirements.",
        abstractWordRange: "The proposed abstract must contain 150–250 words. This draft contains :count words.",
        formPreviewSuccess: "Preview validated in this browser only. Nothing has been sent or stored.",
    }, window.ICSOLT_I18N || {});

    const MOBILE_NAV_QUERY = "(max-width: 1100px)";
    const isMobileNav = () => window.matchMedia(MOBILE_NAV_QUERY).matches;
    const menuToggle = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#primary-navigation");

    // Language switcher dropdown
    const langSwitcher = document.querySelector("[data-lang-switcher]");
    const langTrigger = langSwitcher?.querySelector(".lang-trigger");
    const langMenu = langSwitcher?.querySelector(".lang-menu");
    const langOptions = langMenu ? Array.from(langMenu.querySelectorAll(".lang-option")) : [];

    const closeLangSwitcher = (restoreFocus = false) => {
        if (!langSwitcher || !langTrigger) return;
        const wasOpen = langSwitcher.classList.contains("is-open");
        langSwitcher.classList.remove("is-open");
        langTrigger.setAttribute("aria-expanded", "false");
        if (restoreFocus && wasOpen) langTrigger.focus();
    };

    const openLangSwitcher = (focusIndex = null) => {
        if (!langSwitcher || !langTrigger) return;
        langSwitcher.classList.add("is-open");
        langTrigger.setAttribute("aria-expanded", "true");
        if (focusIndex !== null && langOptions[focusIndex]) {
            langOptions[focusIndex].focus();
        }
    };

    if (langSwitcher && langTrigger && langMenu) {
        langTrigger.addEventListener("click", (event) => {
            event.stopPropagation();
            const isOpen = langSwitcher.classList.contains("is-open");
            if (isOpen) {
                closeLangSwitcher();
            } else {
                if (navigation) {
                    navigation.querySelectorAll(".nav-item.has-sub.is-open").forEach((item) => {
                        item.classList.remove("is-open");
                        item.querySelector(":scope > .nav-trigger")?.setAttribute("aria-expanded", "false");
                    });
                }
                openLangSwitcher();
            }
        });

        langTrigger.addEventListener("keydown", (event) => {
            if (event.key === "ArrowDown" || event.key === "ArrowUp") {
                event.preventDefault();
                const activeIndex = Math.max(0, langOptions.findIndex((el) => el.classList.contains("is-active")));
                openLangSwitcher(event.key === "ArrowUp" ? langOptions.length - 1 : activeIndex);
            }
        });

        langOptions.forEach((option, index) => {
            option.addEventListener("keydown", (event) => {
                if (event.key === "ArrowDown") {
                    event.preventDefault();
                    langOptions[(index + 1) % langOptions.length].focus();
                } else if (event.key === "ArrowUp") {
                    event.preventDefault();
                    langOptions[(index - 1 + langOptions.length) % langOptions.length].focus();
                } else if (event.key === "Home") {
                    event.preventDefault();
                    langOptions[0].focus();
                } else if (event.key === "End") {
                    event.preventDefault();
                    langOptions[langOptions.length - 1].focus();
                } else if (event.key === "Escape") {
                    event.preventDefault();
                    closeLangSwitcher(true);
                }
            });
        });

        document.addEventListener("click", (event) => {
            if (!langSwitcher.contains(event.target)) {
                closeLangSwitcher();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && langSwitcher.classList.contains("is-open")) {
                closeLangSwitcher(true);
            }
        });
    }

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
            closeLangSwitcher();
            const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
            menuToggle.setAttribute("aria-expanded", String(!isOpen));
            navigation.classList.toggle("is-open", !isOpen);
        });

        // Dropdown triggers: click / Enter / Space toggle the submenu (touch and keyboard friendly).
        navigation.querySelectorAll(".nav-trigger").forEach((trigger) => {
            trigger.addEventListener("click", (event) => {
                event.stopPropagation();
                closeLangSwitcher();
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

        // Auto-open dropdown menu via URL parameter (supports EN & ID labels, e.g. /?menu=join-conference or /?menu=ikuti-konferensi)
        const menuParam = new URLSearchParams(window.location.search).get("menu");
        if (menuParam) {
            const toSlug = (val) => (val || "").trim().toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
            const menuAliases = {
                "join-conference": ["join-conference", "ikuti-konferensi"],
                "ikuti-konferensi": ["join-conference", "ikuti-konferensi"],
                "conference-info": ["conference-info", "info-konferensi"],
                "info-konferensi": ["conference-info", "info-konferensi"],
                "join-as-presenter": ["join-as-presenter", "gabung-sebagai-pemakalah"],
                "join-as-attendee": ["join-as-attendee", "gabung-sebagai-anggota", "gabung-sebagai-peserta"],
                "join-as-sponsor": ["join-as-sponsor", "gabung-sebagai-sponsor"],
                "join-as-partner": ["join-as-partner", "gabung-sebagai-mitra"],
            };
            const targetSlug = toSlug(menuParam);
            const candidates = menuAliases[targetSlug] || [targetSlug];
            const triggers = Array.from(navigation.querySelectorAll(".nav-trigger"));
            const match = triggers.find((tr) => {
                const labelSlug = toSlug(tr.textContent);
                const keySlug = toSlug(tr.getAttribute("data-menu-key"));
                return candidates.some((c) => labelSlug === c || labelSlug.includes(c) || keySlug === c);
            });
            if (match) {
                if (isMobileNav()) {
                    menuToggle.setAttribute("aria-expanded", "true");
                    navigation.classList.add("is-open");
                }
                let cur = match.parentElement;
                while (cur && cur.classList && cur.classList.contains("nav-item")) {
                    if (cur.classList.contains("has-sub")) {
                        cur.classList.add("is-open");
                        cur.querySelector(":scope > .nav-trigger")?.setAttribute("aria-expanded", "true");
                    }
                    cur = cur.parentElement?.closest(".nav-item");
                }
            }
        }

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
            closeLangSwitcher();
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
            if (liveRegion) liveRegion.textContent = i18n.countdownUnavailable;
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
                if (liveRegion) liveRegion.textContent = i18n.countdownExpired;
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
            wordCount.textContent = `${words} ${words === 1 ? i18n.word : i18n.words}`;
        });
    }

    document.querySelectorAll("[data-demo-form]").forEach((form) => {
        form.addEventListener("invalid", () => {
            const feedback = form.querySelector(".form-feedback");
            if (feedback) {
                feedback.dataset.state = "error";
                feedback.textContent = i18n.formInvalid;
            }
        }, true);

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const feedback = form.querySelector(".form-feedback");
            if (!feedback) return;

            if (!form.reportValidity()) {
                feedback.dataset.state = "error";
                feedback.textContent = i18n.formInvalid;
                return;
            }

            if (form.querySelector("#abstract-text")) {
                const words = form.querySelector("#abstract-text").value.trim().split(/\s+/).filter(Boolean).length;
                if (words < 150 || words > 250) {
                    feedback.dataset.state = "error";
                    feedback.textContent = i18n.abstractWordRange.replace(":count", String(words));
                    form.querySelector("#abstract-text").focus();
                    return;
                }
            }

            feedback.dataset.state = "success";
            feedback.textContent = i18n.formPreviewSuccess;
        });
    });

    // Horizontal slider for speakers
    document.querySelectorAll("[data-slider]").forEach((slider) => {
        const track = slider.querySelector("[data-slider-track]");
        const prevBtn = slider.querySelector("[data-slider-prev]");
        const nextBtn = slider.querySelector("[data-slider-next]");
        if (!track || !prevBtn || !nextBtn) return;

        const scrollStep = () => Math.max(280, Math.round(track.clientWidth * 0.72));
        prevBtn.addEventListener("click", () => {
            track.scrollBy({ left: document.dir === "rtl" ? scrollStep() : -scrollStep(), behavior: "smooth" });
        });
        nextBtn.addEventListener("click", () => {
            track.scrollBy({ left: document.dir === "rtl" ? -scrollStep() : scrollStep(), behavior: "smooth" });
        });
    });

    // Interactive excursion planner on Additional Program page
    document.querySelectorAll("[data-excursion-planner]").forEach((planner) => {
        const checkboxes = Array.from(planner.querySelectorAll("[data-excursion-checkbox]"));
        const emptyNote = planner.querySelector("[data-excursion-empty]");
        const list = planner.querySelector("[data-excursion-list]");
        if (!emptyNote || !list) return;

        const syncSummary = () => {
            const selected = checkboxes.filter((cb) => cb.checked);
            list.innerHTML = "";
            if (selected.length === 0) {
                emptyNote.hidden = false;
                list.hidden = true;
                return;
            }
            emptyNote.hidden = true;
            list.hidden = false;
            selected.forEach((cb) => {
                const li = document.createElement("li");
                li.textContent = `${cb.value} (${cb.dataset.day || ""})`;
                list.appendChild(li);
            });
        };

        checkboxes.forEach((cb) => cb.addEventListener("change", syncSummary));
        syncSummary();
    });

    // Password visibility toggle on login form
    document.querySelectorAll("[data-toggle-password]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const targetId = btn.getAttribute("data-toggle-password");
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const show = input.type === "password";
            input.type = show ? "text" : "password";
            btn.setAttribute("aria-pressed", show ? "true" : "false");

            const openIcon = btn.querySelector(".icon-eye-open");
            const closedIcon = btn.querySelector(".icon-eye-closed");
            if (openIcon) openIcon.hidden = show;
            if (closedIcon) closedIcon.hidden = !show;
        });
    });
})();
