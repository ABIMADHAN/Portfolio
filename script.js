/**
 * Public site interactions.
 *
 * All content is rendered server-side by PHP, so this file only handles
 * presentation: theme, reveal animations, counters, filters and the like.
 */
(() => {
  "use strict";

  const doc = document;
  const root = doc.documentElement;

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  const navOffset = 88;

  const on = (target, event, handler, options) => {
    if (target) target.addEventListener(event, handler, options);
  };

  const qs = (selector, scope = doc) => scope.querySelector(selector);
  const qsa = (selector, scope = doc) => [...scope.querySelectorAll(selector)];

  const initTheme = () => {
    let saved = null;
    try {
      saved = localStorage.getItem("portfolio-theme-v2");
    } catch (e) {}
    root.setAttribute("data-theme", saved === "dark" ? "dark" : "light");

    const button = qs("[data-theme-toggle]");
    if (!button) return;

    const icon = qs("[data-theme-icon]", button);
    const label = qs("[data-theme-label]", button);

    const paint = () => {
      const isLight = root.getAttribute("data-theme") === "light";
      button.setAttribute("aria-pressed", String(isLight));
      if (icon) icon.textContent = isLight ? "☀" : "🌙";
      if (label) label.textContent = isLight ? "Light" : "Dark";
    };

    paint();

    on(button, "click", () => {
      const next =
        root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      root.setAttribute("data-theme", next);
      try {
        localStorage.setItem("portfolio-theme-v2", next);
      } catch (e) {}
      paint();
    });
  };

  const initPreloader = () => {
    const preloader = qs("[data-preloader]");
    if (!preloader) return;
    on(window, "load", () => {
      setTimeout(() => preloader.classList.add("hidden"), 400);
    });
    // Safety net: never leave the overlay up if "load" already fired.
    setTimeout(() => preloader.classList.add("hidden"), 2500);
  };

  const initProgressBar = () => {
    const bar = qs("[data-scroll-progress]");
    if (!bar) return;

    const update = () => {
      const max = root.scrollHeight - root.clientHeight;
      bar.style.width = `${max > 0 ? (window.scrollY / max) * 100 : 0}%`;
    };

    on(window, "scroll", update, { passive: true });
    on(window, "resize", update);
    update();
  };

  const initMobileNav = () => {
    const nav = qs("[data-nav-links]");
    const toggle = qs("[data-menu-toggle]");
    if (!nav || !toggle) return;

    on(toggle, "click", () => {
      const open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(open));
    });

    qsa(".nav-link", nav).forEach((link) => {
      on(link, "click", () => {
        nav.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      });
    });

    on(doc, "click", (event) => {
      if (!nav.contains(event.target) && !toggle.contains(event.target)) {
        nav.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      }
    });
  };

  const initSmoothScroll = () => {
    qsa('a[href^="#"]').forEach((anchor) => {
      on(anchor, "click", (event) => {
        const href = anchor.getAttribute("href");
        if (!href || href === "#") return;

        const target = qs(href);
        if (!target) return;

        event.preventDefault();
        window.scrollTo({
          top: target.getBoundingClientRect().top + window.scrollY - navOffset,
          behavior: "smooth",
        });
      });
    });
  };

  const initBackToTop = () => {
    const button = qs("[data-back-top]");
    if (!button) return;

    const update = () => button.classList.toggle("show", window.scrollY > 420);

    on(window, "scroll", update, { passive: true });
    on(button, "click", () =>
      window.scrollTo({ top: 0, behavior: "smooth" }),
    );
    update();
  };

  const initTyping = () => {
    const target = qs("[data-typing]");
    if (!target) return;

    const words = (target.dataset.words || "")
      .split("|")
      .map((word) => word.trim())
      .filter(Boolean);

    if (!words.length) return;

    // Reduced motion: show the first phrase and stop.
    if (prefersReducedMotion) {
      target.textContent = words[0];
      return;
    }

    let wordIndex = 0;
    let charIndex = 0;
    let deleting = false;

    const step = () => {
      const word = words[wordIndex];
      charIndex += deleting ? -1 : 1;
      target.textContent = word.slice(0, charIndex);

      if (!deleting && charIndex === word.length) {
        deleting = true;
        setTimeout(step, 1400);
        return;
      }

      if (deleting && charIndex === 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % words.length;
      }

      setTimeout(step, deleting ? 55 : 90);
    };

    setTimeout(step, 600);
  };

  /** Shared "animate when it scrolls into view" helper. */
  const whenVisible = (nodes, threshold, apply) => {
    if (!nodes.length) return;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      nodes.forEach(apply);
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          apply(entry.target);
          obs.unobserve(entry.target);
        });
      },
      { threshold },
    );

    nodes.forEach((node) => observer.observe(node));
  };

  const initReveal = () =>
    whenVisible(qsa(".reveal"), 0.18, (node) => node.classList.add("visible"));

  const initSkillBars = () =>
    whenVisible(qsa("[data-skill]"), 0.3, (bar) => {
      const pct = Number(bar.getAttribute("data-skill")) || 0;
      bar.style.width = `${Math.min(Math.max(pct, 0), 100)}%`;
    });

  const initCounters = () =>
    whenVisible(qsa("[data-count]"), 0.5, (el) => {
      const target = Number(el.getAttribute("data-count"));
      const suffix = el.getAttribute("data-suffix") || "";
      if (!Number.isFinite(target)) return;

      if (prefersReducedMotion) {
        el.textContent = `${target}${suffix}`;
        return;
      }

      const duration = 1100;
      const start = performance.now();

      const run = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        el.textContent = `${Math.floor(progress * target)}${suffix}`;
        if (progress < 1) requestAnimationFrame(run);
      };

      requestAnimationFrame(run);
    });

  const initParallax = () => {
    if (prefersReducedMotion) return;

    const nodes = qsa("[data-parallax]");
    if (!nodes.length) return;

    const run = () => {
      const y = window.scrollY;
      nodes.forEach((node) => {
        const speed = Number(node.getAttribute("data-parallax")) || 0.08;
        node.style.transform = `translateY(${y * speed}px)`;
      });
    };

    on(window, "scroll", run, { passive: true });
    run();
  };

  const initTiltCards = () => {
    if (prefersReducedMotion || window.matchMedia("(max-width: 900px)").matches) {
      return;
    }

    qsa("[data-tilt]").forEach((card) => {
      on(card, "mousemove", (event) => {
        const rect = card.getBoundingClientRect();
        const rx = ((event.clientY - rect.top) / rect.height - 0.5) * -6;
        const ry = ((event.clientX - rect.left) / rect.width - 0.5) * 7;
        card.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg)`;
      });
      on(card, "mouseleave", () => {
        card.style.transform = "";
      });
    });
  };

  const initRippleButtons = () => {
    qsa(".btn").forEach((btn) => {
      on(btn, "click", (event) => {
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = doc.createElement("span");

        ripple.className = "ripple";
        ripple.style.width = ripple.style.height = `${size}px`;
        ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
        ripple.style.top = `${event.clientY - rect.top - size / 2}px`;

        btn.appendChild(ripple);
        setTimeout(() => ripple.remove(), 700);
      });
    });
  };

  const initProjectFilter = () => {
    const buttons = qsa("[data-filter-btn]");
    const cards = qsa("[data-project-category]");
    if (!buttons.length || !cards.length) return;

    buttons.forEach((button) => {
      on(button, "click", () => {
        const selected = button.getAttribute("data-filter-btn");

        buttons.forEach((b) => b.classList.remove("active"));
        button.classList.add("active");

        cards.forEach((card) => {
          const match =
            selected === "all" ||
            selected === card.getAttribute("data-project-category");
          card.style.display = match ? "" : "none";
        });
      });
    });
  };

  const initCursor = () => {
    if (prefersReducedMotion || window.matchMedia("(max-width: 900px)").matches) {
      return;
    }

    const dot = qs(".cursor-dot");
    const ring = qs(".cursor-ring");
    if (!dot || !ring) return;

    let ringX = 0;
    let ringY = 0;

    on(doc, "mousemove", (event) => {
      dot.style.opacity = "1";
      ring.style.opacity = "1";

      dot.style.transform = `translate(${event.clientX}px, ${event.clientY}px)`;

      ringX += (event.clientX - ringX) * 0.17;
      ringY += (event.clientY - ringY) * 0.17;
      ring.style.transform = `translate(${ringX}px, ${ringY}px)`;
    });
  };

  const initPageTransition = () => {
    const overlay = qs("[data-page-transition]");
    if (!overlay) return;

    qsa("a[href]").forEach((anchor) => {
      const href = anchor.getAttribute("href") || "";
      if (
        href.startsWith("#") ||
        href.startsWith("mailto:") ||
        href.startsWith("tel:") ||
        anchor.hasAttribute("download") ||
        anchor.target === "_blank"
      ) {
        return;
      }
      on(anchor, "click", () => overlay.classList.add("active"));
    });
  };

  const init = () => {
    initTheme();
    initPreloader();
    initProgressBar();
    initMobileNav();
    initSmoothScroll();
    initBackToTop();
    initTyping();
    initReveal();
    initSkillBars();
    initCounters();
    initParallax();
    initTiltCards();
    initRippleButtons();
    initProjectFilter();
    initCursor();
    initPageTransition();
  };

  on(doc, "DOMContentLoaded", init);
})();
