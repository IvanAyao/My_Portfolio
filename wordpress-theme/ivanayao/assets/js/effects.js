/* ==========================================================================
   Motion: hero reel (wipe slider), draggable work slider, scroll parallax.
   Works on any page that has the matching markup; safe to load everywhere.
   ========================================================================== */
{
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  /* ---------------- Hero reel: wipe slider ---------------- */
  function initReel(reel) {
    const slides = $$(".reel-slide", reel);
    if (!slides.length) return;
    const link = $(".reel-link", reel);
    const title = $("[data-reel-title]", reel);
    const count = $(".reel-count", reel);
    const bar = $(".reel-bar i", reel);
    const pad = (n) => String(n).padStart(2, "0");
    let i = 0, timer = null, busy = false, visible = true;

    const label = () => {
      const s = slides[i];
      if (title) title.textContent = s.dataset.title || "";
      if (count) count.textContent = `${pad(i + 1)} / ${pad(slides.length)}`;
      if (link) { link.href = s.dataset.href || link.href; link.setAttribute("aria-label", `View ${s.dataset.title || "project"}`); }
    };
    const runBar = () => { if (!bar) return; bar.classList.remove("run"); void bar.offsetWidth; if (!reduce) bar.classList.add("run"); };
    const go = (n, dir = 1) => {
      if (busy || slides.length < 2) return;
      n = (n + slides.length) % slides.length;
      if (n === i) return;
      busy = true;
      const prev = slides[i], next = slides[n];
      next.classList.remove("from-left", "from-right");
      next.classList.add("enter", dir > 0 ? "from-right" : "from-left");
      void next.offsetWidth;
      next.classList.add("on");
      prev.classList.add("leave");
      i = n;
      label();
      runBar();
      setTimeout(() => {
        prev.classList.remove("on", "leave");
        next.classList.remove("enter", "from-left", "from-right");
        busy = false;
      }, reduce ? 0 : 1150);
      restart();
    };
    const restart = () => {
      clearInterval(timer);
      if (reduce) return;
      timer = setInterval(() => { if (!document.hidden && visible) go(i + 1, 1); }, 5200);
    };

    slides[0].classList.add("on");
    label();
    runBar();
    restart();
    $("[data-reel-next]", reel)?.addEventListener("click", () => go(i + 1, 1));
    $("[data-reel-prev]", reel)?.addEventListener("click", () => go(i - 1, -1));
    reel.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight") go(i + 1, 1);
      if (e.key === "ArrowLeft") go(i - 1, -1);
    });

    // Swipe / drag to change slide.
    let sx = 0, sy = 0, down = false, swiped = false;
    reel.addEventListener("pointerdown", (e) => { if (e.target.closest("button")) return; down = true; swiped = false; sx = e.clientX; sy = e.clientY; });
    addEventListener("pointerup", (e) => {
      if (!down) return;
      down = false;
      const dx = e.clientX - sx, dy = e.clientY - sy;
      if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) { swiped = true; go(i + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1); }
    });
    link?.addEventListener("click", (e) => { if (swiped) { e.preventDefault(); e.stopPropagation(); swiped = false; } }, true);
    link?.addEventListener("dragstart", (e) => e.preventDefault());

    new IntersectionObserver((en) => { visible = en[0].isIntersecting; }).observe(reel);

    // Grow with the scroll: small framed box at the top of the page, full size (within the margins) once it reaches the top.
    if (!reduce) {
      const cs = getComputedStyle(reel);
      let q = false, last = -1;
      const start = () => ({ ix: parseFloat(cs.getPropertyValue("--ix")) || 0, iy: parseFloat(cs.getPropertyValue("--iy")) || 0 });
      reel.style.removeProperty("--ix");
      let base = start();
      const grow = () => {
        q = false;
        const top = reel.getBoundingClientRect().top + scrollY;
        // Spread over about a screen of scrolling; full size by the time the frame reaches the top.
        const range = Math.max(top, innerHeight * 0.9);
        const t = clamp(scrollY / range, 0, 1);
        const e = t * t * (3 - 2 * t);
        if (Math.abs(e - last) < 0.001 && e !== 0 && e !== 1) return;
        last = e;
        reel.style.setProperty("--ix", (base.ix * (1 - e)).toFixed(3) + "%");
        reel.style.setProperty("--iy", (base.iy * (1 - e)).toFixed(3) + "%");
        reel.style.setProperty("--ir", (12 * (1 - e)).toFixed(2) + "px");
        reel.style.setProperty("--rz", (1.12 - 0.12 * e).toFixed(4));
      };
      addEventListener("scroll", () => { if (!q) { q = true; requestAnimationFrame(grow); } }, { passive: true });
      addEventListener("resize", () => { ["--ix", "--iy", "--ir", "--rz"].forEach((p) => reel.style.removeProperty(p)); base = start(); last = -1; grow(); });
      grow();
    }
  }

  /* ---------------- Draggable slider ---------------- */
  function initSlider(el) {
    const track = $(".slider-track", el);
    if (!track) return;
    const bar = $(".slider-progress i", el);
    const slides = $$(".slide", track);
    let down = false, moved = 0, startX = 0, startLeft = 0, lastX = 0, lastT = 0, vel = 0, raf = 0;

    const update = () => {
      const max = track.scrollWidth - track.clientWidth;
      const p = max > 0 ? track.scrollLeft / max : 0;
      if (bar) bar.style.transform = `scaleX(${clamp(0.08 + p * 0.92, 0, 1)})`;
      if (reduce) return;
      // Horizontal parallax: each image drifts against the direction of travel.
      const mid = innerWidth / 2;
      slides.forEach((s) => {
        const r = s.getBoundingClientRect();
        if (r.right < -200 || r.left > innerWidth + 200) return;
        const off = (r.left + r.width / 2 - mid) / innerWidth;
        const img = $("img", s);
        if (img) img.style.translate = `${(-off * 9).toFixed(2)}% 0`;
      });
    };
    const glide = () => {
      vel *= 0.94;
      track.scrollLeft -= vel;
      track.style.setProperty("--skew", `${clamp(vel * 0.06, -2.5, 2.5).toFixed(2)}deg`);
      if (Math.abs(vel) > 0.4) raf = requestAnimationFrame(glide);
      else { track.style.setProperty("--skew", "0deg"); track.classList.remove("dragging"); }
    };

    track.addEventListener("pointerdown", (e) => {
      if (e.pointerType !== "mouse" || e.button !== 0) return; // touch uses native scrolling
      cancelAnimationFrame(raf);
      down = true; moved = 0; vel = 0;
      startX = lastX = e.clientX; lastT = performance.now();
      startLeft = track.scrollLeft;
      track.classList.add("dragging");
    });
    addEventListener("pointermove", (e) => {
      if (!down) return;
      const now = performance.now();
      track.scrollLeft = startLeft - (e.clientX - startX);
      moved = Math.max(moved, Math.abs(e.clientX - startX));
      vel = ((e.clientX - lastX) / Math.max(1, now - lastT)) * 16;
      track.style.setProperty("--skew", `${clamp(vel * 0.06, -2.5, 2.5).toFixed(2)}deg`);
      lastX = e.clientX; lastT = now;
    });
    addEventListener("pointerup", () => {
      if (!down) return;
      down = false;
      if (reduce) { track.classList.remove("dragging"); return; }
      raf = requestAnimationFrame(glide);
    });
    track.addEventListener("click", (e) => { if (moved > 6) { e.preventDefault(); e.stopPropagation(); moved = 0; } }, true);
    track.addEventListener("dragstart", (e) => e.preventDefault());
    track.addEventListener("scroll", () => requestAnimationFrame(update), { passive: true });
    addEventListener("resize", update);

    const step = (dir) => {
      const w = slides[0] ? slides[0].getBoundingClientRect().width + 24 : track.clientWidth * 0.8;
      track.scrollBy({ left: dir * w, behavior: reduce ? "auto" : "smooth" });
    };
    $("[data-prev]", el)?.addEventListener("click", () => step(-1));
    $("[data-next]", el)?.addEventListener("click", () => step(1));
    update();
  }

  /* ---------------- Parallax (images, layers, wordmark) ---------------- */
  function initParallax() {
    if (reduce) return;
    const wide = matchMedia("(min-width: 901px)");
    // Layered speeds: some blocks drift slower or faster than the page.
    const assign = (sel, speeds) => $$(sel).forEach((el, i) => { if (!el.dataset.speed) el.dataset.speed = speeds[i % speeds.length]; });
    assign(".play .card", ["0", "-0.10", "0.07"]);
    assign(".mosaic .media", ["0.06", "-0.08", "0.03"]);
    assign(".index-grid .card", ["0", "-0.07", "0.04"]);
    assign(".work-grid .card", ["0", "-0.08"]);
    assign(".sec-head .statement, .intro .statement", ["-0.035"]);
    assign(".next .media", ["-0.08"]);
    assign(".about-hero .lead, .p-hero .lead, .page-hero .lead", ["0.05"]);

    const items = $$("[data-parallax]");
    const layers = $$("[data-speed]");
    const reels = $$(".reel-inner");
    const drift = $$("[data-drift]");
    const words = $$(".f-word");
    const stages = $$(".p-stage .browser, .p-stage .cover-only");
    let queued = false;

    const frame = () => {
      queued = false;
      const vh = innerHeight;
      items.forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.bottom < -100 || r.top > vh + 100) return;
        const amt = parseFloat(el.dataset.parallax) || 12;
        const p = (r.top + r.height / 2 - vh / 2) / (vh / 2 + r.height / 2); // -1 … 1
        const img = el.querySelector("img");
        if (img) img.style.translate = `0 ${(p * amt).toFixed(2)}%`;
      });
      layers.forEach((el) => {
        const speed = parseFloat(el.dataset.speed) || 0;
        if (!speed || !wide.matches || el.hidden) { el.style.translate = ""; return; }
        const cur = parseFloat(el.dataset.ty || 0);
        const r = el.getBoundingClientRect();
        const top = r.top - cur;
        if (top > vh + 200 || top + r.height < -200) return;
        const ty = (top + r.height / 2 - vh / 2) * speed;
        el.dataset.ty = ty.toFixed(1);
        el.style.translate = `0 ${ty.toFixed(1)}px`;
      });
      reels.forEach((inner) => {
        const r = inner.parentElement.getBoundingClientRect();
        if (r.bottom < 0) return;
        const p = clamp(-r.top / r.height, 0, 1);
        inner.style.transform = `translate3d(0, ${(p * 26).toFixed(2)}%, 0) scale(${(1 + p * 0.1).toFixed(4)})`;
      });
      drift.forEach((el) => {
        const y = scrollY;
        if (y > vh * 1.2) return;
        el.style.transform = `translate3d(0, ${(y * (parseFloat(el.dataset.drift) || 0.18)).toFixed(1)}px, 0)`;
        el.style.opacity = String(clamp(1 - y / (vh * 0.8), 0, 1));
      });
      words.forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.top > vh || r.bottom < 0) return;
        const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
        el.style.translate = `${(14 - p * 18).toFixed(2)}% 0`;
      });
      stages.forEach((el) => {
        const r = el.getBoundingClientRect();
        if (r.top > vh || r.bottom < 0) return;
        const p = clamp((vh - r.top) / vh, 0, 1);
        el.style.scale = (0.9 + p * 0.1).toFixed(4);
      });
    };
    addEventListener("scroll", () => { if (!queued) { queued = true; requestAnimationFrame(frame); } }, { passive: true });
    addEventListener("resize", frame);
    addEventListener("load", frame);
    frame();
  }

  /* ---------------- Headlines rise word by word ---------------- */
  function splitWords() {
    if (reduce) return;
    $$(".display, .statement").forEach((el) => {
      if (el.children.length || el.dataset.split) return; // only plain-text headings
      const text = el.textContent.trim();
      if (!text) return;
      el.dataset.split = "1";
      el.setAttribute("aria-label", text);
      const words = text.split(/\s+/);
      const step = Math.min(0.06, 0.7 / words.length);
      el.innerHTML = words.map((w, i) => `<span class="w" aria-hidden="true"><span style="--wd:${(i * step).toFixed(3)}s">${w.replace(/[&<>"]/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]))}</span></span>`).join(" ");
    });
  }

  /* ---------------- Reveal on scroll ---------------- */
  function initReveal() {
    if (reduce || !("IntersectionObserver" in window)) return;
    const targets = [
      ...$$("[data-split]").map((el) => [el, "words"]),
      ...$$(".media:not(.peek):not(.reel-slide)").map((el) => [el, "clip"]),
      ...$$(".sec-head .label, .intro .label, .card .cap, .card .ex, .svc, .facts > div, .clients a, .p-meta > div, .p-info .about, .p-text, .principles > div, .caps li, .faq details, .lrow, .f-cta .f-mail, .f-cols > div, .slider-ui, .c-info .block, .form > *:not(.form-done), .arrow-link, .more-row, .crumbs").map((el) => [el, "up"]),
    ];
    // Clipped elements can't be observed directly (their visible area is zero), so watch a stand-in.
    const proxies = new Map();
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        (proxies.get(en.target) || [en.target]).forEach((t) => t.classList.add("in"));
        io.unobserve(en.target);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -6% 0px" });
    const groups = new Map();
    targets.forEach(([el, kind]) => {
      if ((el.closest(".rise") && kind !== "words") || el.closest(".menu") || el.closest(".slider-track")) return;
      el.classList.add("rv", "rv-" + kind);
      const parent = el.parentElement;
      const n = groups.get(parent) || 0;
      groups.set(parent, n + 1);
      if (kind !== "words") el.style.setProperty("--rd", `${Math.min(n, 6) * 0.07}s`);
      if (kind === "clip") {
        const watch = el.closest(".card, .next, .mosaic, .p-gallery, .wrap") || parent;
        if (!proxies.has(watch)) { proxies.set(watch, []); io.observe(watch); }
        proxies.get(watch).push(el);
      } else {
        io.observe(el);
      }
    });
    document.documentElement.classList.add("fx");
  }

  /* ---------------- Rolling text on buttons and nav links ---------------- */
  function initRoll() {
    if (reduce) return;
    $$(".nav a, .pill, .chip, .menu-links a, .f-cols a").forEach((el) => {
      if (el.dataset.rolled) return;
      el.dataset.rolled = "1";
      [...el.childNodes].forEach((n) => {
        if (n.nodeType !== 3 || !n.textContent.trim()) return;
        const t = n.textContent.trim();
        const span = document.createElement("span");
        span.className = "roll";
        span.innerHTML = `<span></span><span aria-hidden="true"></span>`;
        span.children[0].textContent = t;
        span.children[1].textContent = t;
        const lead = /^\s/.test(n.textContent) ? " " : "", tail = /\s$/.test(n.textContent) ? " " : "";
        el.replaceChild(span, n);
        if (lead) span.before(lead);
        if (tail) span.after(tail);
      });
    });
  }

  /* ---------------- Magnetic buttons ---------------- */
  function initMagnetic() {
    if (reduce || !matchMedia("(hover: hover)").matches) return;
    $$(".pill, .slider-btns button, .reel-nav button, .menu-btn").forEach((el) => {
      const strength = el.matches(".pill") ? 0.22 : 0.35;
      el.addEventListener("mousemove", (e) => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left - r.width / 2) * strength;
        const y = (e.clientY - r.top - r.height / 2) * strength;
        el.style.translate = `${x.toFixed(1)}px ${y.toFixed(1)}px`;
      });
      el.addEventListener("mouseleave", () => { el.style.translate = ""; });
    });
  }

  /* ---------------- Floating image preview on list rows ---------------- */
  function initPreview() {
    if (reduce || !matchMedia("(hover: hover) and (min-width: 901px)").matches) return;
    const rows = $$("[data-img]");
    if (!rows.length) return;
    const box = document.createElement("div");
    box.className = "float-peek";
    box.setAttribute("aria-hidden", "true");
    box.innerHTML = "<img alt=''>";
    document.body.append(box);
    const img = box.firstChild;
    let x = 0, y = 0, cx = 0, cy = 0, run = false, lastX = 0, rot = 0;
    const loop = () => {
      cx += (x - cx) * 0.14; cy += (y - cy) * 0.14;
      rot += (clamp((x - lastX) * 0.4, -10, 10) - rot) * 0.1;
      lastX = cx;
      box.style.transform = `translate(${cx.toFixed(1)}px, ${cy.toFixed(1)}px) translate(-50%, -50%) rotate(${rot.toFixed(2)}deg)`;
      if (run) requestAnimationFrame(loop);
    };
    rows.forEach((row) => {
      row.addEventListener("mouseenter", (e) => {
        img.src = row.dataset.img;
        x = cx = e.clientX; y = cy = e.clientY;
        box.classList.add("on");
        if (!run) { run = true; requestAnimationFrame(loop); }
      });
      row.addEventListener("mousemove", (e) => { x = e.clientX; y = e.clientY; });
      row.addEventListener("mouseleave", () => { box.classList.remove("on"); run = false; });
    });
  }

  /* ---------------- White at the top, blending to black as you scroll ---------------- */
  function initScrollFade() {
    const root = document.documentElement;
    const anchor = $(".p-stage") || $(".hero") || $(".p-hero") || $(".page-hero") || $("main > section, #app > section");
    if (!anchor) return;
    const L = { bg: [255, 255, 255, 1], ink: [14, 13, 12, 1], muted: [107, 104, 98, 1], line: [14, 13, 12, 0.12], plate: [241, 239, 235, 1] };
    const D = { bg: [14, 13, 12, 1], ink: [243, 241, 237, 1], muted: [161, 157, 150, 1], line: [243, 241, 237, 0.16], plate: [26, 25, 23, 1] };
    const mix = (a, b, t) => `rgba(${a.slice(0, 3).map((v, i) => Math.round(v + (b[i] - v) * t)).join(",")},${(a[3] + (b[3] - a[3]) * t).toFixed(3)})`;
    const ease = (t) => t * t * (3 - 2 * t);
    let last = -1, queued = false;
    const frame = () => {
      queued = false;
      const vh = innerHeight;
      const bottom = anchor.getBoundingClientRect().bottom + scrollY; // top section's bottom edge on the page
      // Pure white at the top; the blend starts as that edge nears the bottom of the screen
      // (never before you've scrolled a little) and finishes 60% of a screen later.
      const start = Math.max(bottom - vh * 0.85, 60);
      const t = ease(clamp((scrollY - start) / (vh * 0.6), 0, 1));
      if (Math.abs(t - last) < 0.002) return;
      last = t;
      for (const k in L) root.style.setProperty("--" + k, mix(L[k], D[k], t));
      root.classList.toggle("is-dark", t > 0.5);
    };
    addEventListener("scroll", () => { if (!queued) { queued = true; requestAnimationFrame(frame); } }, { passive: true });
    addEventListener("resize", frame);
    frame();
  }

  function boot() {
    initScrollFade();
    splitWords();
    initRoll();
    $$("[data-reel]").forEach(initReel);
    $$("[data-slider]").forEach(initSlider);
    initParallax();
    initReveal();
    initMagnetic();
    initPreview();
  }
  // Wait for the page to be built (the static site renders after its content files load).
  const ready = () => (window.CONTENT_READY ? window.CONTENT_READY.then(() => requestAnimationFrame(boot), () => {}) : boot());
  document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", ready) : ready();
}
