(function () {
    const header = document.getElementById("site-header");
    const toggleBtn = document.getElementById("btr-menu-toggle");
    const panel = document.getElementById("btr-mobile-panel");

    function onScroll() {
        if (!header) return;
        if (window.scrollY > 10) header.classList.add("is-scrolled");
        else header.classList.remove("is-scrolled");
    }
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    function setMenu(open) {
        if (!header || !toggleBtn || !panel) return;
        header.classList.toggle("is-menu-open", open);
        toggleBtn.setAttribute("aria-expanded", open ? "true" : "false");
        panel.setAttribute("aria-hidden", open ? "false" : "true");
        document.documentElement.style.overflow = open ? "hidden" : "";
    }

    if (toggleBtn) {
        toggleBtn.addEventListener("click", function () {
            const isOpen = header && header.classList.contains("is-menu-open");
            setMenu(!isOpen);
        });
    }

    // Close when clicking a link in the panel
    if (panel) {
        panel.addEventListener("click", function (e) {
            const t = e.target;
            if (t && t.tagName === "A") setMenu(false);
        });
    }

    // ESC closes
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") setMenu(false);
    });

    // Close menu when resizing to desktop
    window.addEventListener("resize", function () {
        if (window.innerWidth >= 1024) setMenu(false);
    });
})();

// Header Search Overlay
(function () {
    const openBtn = document.querySelector("[data-btr-hsearch-open]");
    const modal = document.querySelector("[data-btr-hsearch]");
    if (!openBtn || !modal) return;

    const closeEls = modal.querySelectorAll("[data-btr-hsearch-close]");
    const input = modal.querySelector("#btr-hsearch-input");

    const open = () => {
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.documentElement.style.overflow = "hidden";
        window.setTimeout(() => input && input.focus(), 50);
    };

    const close = () => {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        document.documentElement.style.overflow = "";
        openBtn.focus();
    };

    openBtn.addEventListener("click", (e) => {
        e.preventDefault();
        open();
    });

    closeEls.forEach((el) => el.addEventListener("click", close));

    document.addEventListener("keydown", (e) => {
        if (!modal.classList.contains("is-open")) return;
        if (e.key === "Escape") close();
    });
})();

// ===== Back to top =====
(function () {
    const btn = document.querySelector(".btr-backtotop");
    if (!btn) return;

    function toggle() {
        if (window.scrollY > 400) btn.classList.add("is-visible");
        else btn.classList.remove("is-visible");
    }
    window.addEventListener("scroll", toggle, { passive: true });
    toggle();

    btn.addEventListener("click", function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
})();

// ===== Home Hero Slider (lightweight) =====
(function () {
    const root = document.querySelector("[data-hero2-slider]");
    if (!root) return;

    const slides = Array.from(root.querySelectorAll(".btr-hero2__slide"));
    const dotsWrap = root.querySelector("[data-hero2-dots]");
    const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll(".btr-hero2__dot")) : [];
    const prevBtn = root.querySelector("[data-hero2-prev]");
    const nextBtn = root.querySelector("[data-hero2-next]");

    if (!slides.length) return;

    let index = 0;
    let timer = null;

    function setActive(i) {
        slides[index].classList.remove("is-active");
        if (dots[index]) dots[index].classList.remove("is-active");

        index = (i + slides.length) % slides.length;

        slides[index].classList.add("is-active");
        if (dots[index]) dots[index].classList.add("is-active");
    }

    function next() { setActive(index + 1); }
    function prev() { setActive(index - 1); }

    function start() { timer = window.setInterval(next, 4200); }
    function stop() { if (timer) window.clearInterval(timer); timer = null; }

    if (nextBtn) nextBtn.addEventListener("click", () => { stop(); next(); start(); });
    if (prevBtn) prevBtn.addEventListener("click", () => { stop(); prev(); start(); });

    dots.forEach((btn) => {
        btn.addEventListener("click", () => {
            stop();
            setActive(Number(btn.getAttribute("data-slide") || 0));
            start();
        });
    });

    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);

    start();
})();

// ===== Testimonials slider (infinite loop + arrows + 3 dots) =====
(function () {
    const root = document.querySelector("[data-testimonials]");
    if (!root) return;

    const viewport = root.querySelector("[data-ts-viewport]");
    const track = root.querySelector("[data-ts-track]");
    const prev = root.querySelector("[data-ts-prev]");
    const next = root.querySelector("[data-ts-next]");
    const dotsWrap = root.querySelector("[data-ts-dots]");

    if (!viewport || !track) return;

    // Grab original items
    const originalItems = Array.from(track.querySelectorAll("[data-ts-item]"));
    if (!originalItems.length) return;

    function perView() {
        const v = getComputedStyle(root).getPropertyValue("--btr-perview").trim();
        const n = Number(v);
        return Number.isFinite(n) && n > 0 ? n : 1;
    }

    function gapPx() {
        const g = getComputedStyle(track).gap || "16px";
        return Number(String(g).replace("px", "")) || 16;
    }

    function stepPx() {
        const first = track.querySelector("[data-ts-item]");
        if (!first) return 0;
        const w = first.getBoundingClientRect().width;
        return w + gapPx();
    }

    let clonesN = 1;
    let index = 0;          // index in the "rebuilt" track (includes clones)
    let timer = null;
    let isAnimating = false;

    // Build exactly 3 dots always
    function build3Dots() {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = "";
        for (let i = 0; i < 3; i++) {
            const b = document.createElement("button");
            b.type = "button";
            b.className = "btr-ts-dot";
            b.setAttribute("aria-label", `Testimonials position ${i + 1}`);
            b.addEventListener("click", () => {
                // Make the active dot match the clicked dot by shifting a small delta
                stop();
                const currentDot = getActiveDot();
                const delta = (i - currentDot + 3) % 3; // 0,1,2 forward
                go(index + delta, true);
                start();
            });
            dotsWrap.appendChild(b);
        }
        setDotActive();
    }

    function getActiveDot() {
        // realIndex is index without clones
        const realIndex = index - clonesN;
        const m = ((realIndex % 3) + 3) % 3;
        return m;
    }

    function setDotActive() {
        if (!dotsWrap) return;
        const dots = Array.from(dotsWrap.querySelectorAll(".btr-ts-dot"));
        const active = getActiveDot();
        dots.forEach((d, i) => d.classList.toggle("is-active", i === active));
    }

    function rebuild() {
        // Reset track content to infinite-loop structure
        clonesN = Math.max(1, perView());

        // Clone nodes (fresh clones avoid carrying listeners)
        const originals = originalItems.map((n) => n.cloneNode(true));
        const headClones = originals.slice(0, clonesN).map((n) => n.cloneNode(true));
        const tailClones = originals.slice(-clonesN).map((n) => n.cloneNode(true));

        // Clear and rebuild: tail clones + originals + head clones
        track.innerHTML = "";
        tailClones.forEach((n) => track.appendChild(n));
        originals.forEach((n) => track.appendChild(n));
        headClones.forEach((n) => track.appendChild(n));

        // Start on first real item
        index = clonesN;

        // Jump without animation to correct position
        track.style.transition = "none";
        track.style.transform = `translateX(${-index * stepPx()}px)`;
        // force reflow then enable transition
        track.offsetHeight; // eslint-disable-line no-unused-expressions
        track.style.transition = "transform .35s ease";

        build3Dots();
    }

    function go(i, animate) {
        if (isAnimating) return;
        index = i;

        if (!animate) {
            track.style.transition = "none";
        } else {
            track.style.transition = "transform .35s ease";
            isAnimating = true;
        }

        track.style.transform = `translateX(${-index * stepPx()}px)`;
        setDotActive();

        if (!animate) {
            track.offsetHeight; // force reflow
            track.style.transition = "transform .35s ease";
        }
    }

    function nextSlide() {
        go(index + 1, true);
    }

    function prevSlide() {
        go(index - 1, true);
    }

    function start() {
        timer = window.setInterval(nextSlide, 4200);
    }

    function stop() {
        if (timer) window.clearInterval(timer);
        timer = null;
    }

    // Seamless looping: when we land in clone zone, jump instantly to the matching real slide
    track.addEventListener("transitionend", () => {
        isAnimating = false;

        const totalReal = originalItems.length;
        const firstReal = clonesN;
        const lastReal = clonesN + totalReal - 1;

        // If moved past last real into head clone region
        if (index > lastReal) {
            index = firstReal;
            go(index, false); // jump without animation
        }

        // If moved before first real into tail clone region
        if (index < firstReal) {
            index = lastReal;
            go(index, false); // jump without animation
        }

        setDotActive();
    });

    if (next) next.addEventListener("click", () => { stop(); nextSlide(); start(); });
    if (prev) prev.addEventListener("click", () => { stop(); prevSlide(); start(); });

    // Pause on hover (desktop)
    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);

    // Rebuild on resize (keeps perView correct)
    let resizeT = null;
    window.addEventListener("resize", () => {
        window.clearTimeout(resizeT);
        resizeT = window.setTimeout(() => {
            stop();
            rebuild();
            start();
        }, 150);
    });

    rebuild();
    start();
})();

// FAQ: allow only one <details> open at a time
(function () {
    const wrap = document.querySelector("[data-faq2]");
    if (!wrap) return;

    const items = Array.from(wrap.querySelectorAll("details"));
    items.forEach((d) => {
        d.addEventListener("toggle", () => {
            if (!d.open) return;
            items.forEach((other) => {
                if (other !== d) other.open = false;
            });
        });
    });
})();

// ===== GHL form =====
(function () {
    const wraps = Array.from(document.querySelectorAll("[data-ghl-form]"));
    if (!wraps.length) return;

    function init(wrap) {
        const mount = wrap.querySelector("[data-ghl-mount]");
        const skel = wrap.querySelector("[data-ghl-skeleton]");
        if (!mount) return;

        let loaded = false;
        const delay = Number(wrap.getAttribute("data-ghl-delay") || "0");

        function loadGHL() {
            if (loaded) return;
            loaded = true;

            // delay to protect first paint
            setTimeout(() => {
                mount.innerHTML = `
                    <iframe
                        src="https://app.billstreeremoval.com/widget/form/5pOWNjxyg1sG31BVX6Qd"
                        style="width:100%;height:1087px;border:none;border-radius:12px"
                        id="inline-5pOWNjxyg1sG31BVX6Qd"
                        data-layout="{'id':'INLINE'}"
                        data-trigger-type="alwaysShow"
                        data-trigger-value=""
                        data-activation-type="alwaysActivated"
                        data-activation-value=""
                        data-deactivation-type="neverDeactivate"
                        data-deactivation-value=""
                        data-form-name="Form 2"
                        data-height="1087"
                        data-layout-iframe-id="inline-5pOWNjxyg1sG31BVX6Qd"
                        data-form-id="5pOWNjxyg1sG31BVX6Qd"
                        title="Form 2">
                    </iframe>
                `;

                const src = "https://app.billstreeremoval.com/js/form_embed.js";
                if (!document.querySelector(`script[src="${src}"]`)) {
                    const s = document.createElement("script");
                    s.src = src;
                    s.async = true;
                    document.body.appendChild(s);
                }


                if (skel) skel.style.display = "none";
            }, delay);
        }

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        loadGHL();
                        io.disconnect();
                    }
                });
            },
            { rootMargin: "500px 0px" }
        );

        io.observe(wrap);
    }

    wraps.forEach(init);
})();


