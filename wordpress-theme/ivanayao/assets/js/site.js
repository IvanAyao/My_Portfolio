/* ==========================================================================
   Ivan Ayao theme — interactions (header, menu, copy, cursor, page fade,
   work filters, contact form). Motion effects live in effects.js.
   ========================================================================== */
{
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch {} },
  };

  /* Menu */
  const menu = $("#menu");
  const btn = $(".site-head .menu-btn");
  if (menu && btn) {
    const setMenu = (open) => {
      menu.classList.toggle("open", open);
      btn.setAttribute("aria-expanded", String(open));
      document.documentElement.style.overflow = open ? "hidden" : "";
    };
    btn.addEventListener("click", () => setMenu(true));
    $("[data-close]", menu)?.addEventListener("click", () => setMenu(false));
    $$("a", menu).forEach((a) => a.addEventListener("click", () => setMenu(false)));
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });
  }

  /* Header hides on scroll down, returns on scroll up */
  const head = $(".site-head");
  if (head) {
    let lastY = scrollY, ticking = false;
    const onScroll = () => {
      const y = scrollY;
      head.classList.toggle("scrolled", y > 8);
      const hide = y > 240 && y > lastY && !(menu && menu.classList.contains("open"));
      head.classList.toggle("hide", hide);
      document.body.classList.toggle("head-hidden", hide);
      lastY = y; ticking = false;
    };
    addEventListener("scroll", () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  }

  /* Copy email + back to top */
  document.addEventListener("click", (e) => {
    const b = e.target.closest("[data-copy]");
    if (b) {
      const tip = $(".tip", b);
      const done = (ok) => {
        b.classList.add("done");
        if (tip) tip.textContent = ok ? "Email copied" : "Select to copy";
        setTimeout(() => { b.classList.remove("done"); if (tip) tip.textContent = "Click to copy"; }, 1800);
      };
      try { navigator.clipboard.writeText(b.dataset.copy).then(() => done(true), () => done(false)); } catch { done(false); }
    }
    if (e.target.closest("[data-top]")) { e.preventDefault(); scrollTo({ top: 0, behavior: reduce ? "auto" : "smooth" }); }
  });

  /* Cursor label */
  if (matchMedia("(hover: hover)").matches) {
    const c = document.createElement("div");
    c.className = "cursor";
    c.setAttribute("aria-hidden", "true");
    document.body.append(c);
    addEventListener("mousemove", (e) => {
      const t = e.target.closest("[data-cursor]");
      c.style.left = e.clientX + "px";
      c.style.top = e.clientY + "px";
      if (t) { c.textContent = t.dataset.cursor; c.classList.add("on"); } else c.classList.remove("on");
    }, { passive: true });
  }

  /* Page fade between internal links */
  document.addEventListener("click", (e) => {
    const a = e.target.closest("a[href]");
    if (!a || reduce || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === "_blank" || a.hasAttribute("download")) return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || a.getAttribute("href").startsWith("#")) return;
    if (url.pathname === location.pathname && url.search === location.search) return;
    if (/\/wp-(admin|login)/.test(url.pathname) || document.body.classList.contains("customize-partial-edit-shortcuts-shown")) return;
    e.preventDefault();
    document.body.classList.add("leaving");
    setTimeout(() => { location.href = url.href; }, 280);
  });
  addEventListener("pageshow", (e) => { if (e.persisted) document.body.classList.remove("leaving"); });

  /* Work index: filters + grid/list */
  const work = $("#work");
  if (work) {
    const apply = (f) => {
      $$(".chip", work).forEach((x) => x.setAttribute("aria-pressed", String(x.dataset.f === f)));
      $$("[data-service]", work).forEach((el) => { el.hidden = f !== "all" && el.dataset.service !== f; });
    };
    apply(work.dataset.initial || "all");
    $$(".chip", work).forEach((b) => b.addEventListener("click", () => {
      apply(b.dataset.f);
      const u = new URL(location.href);
      b.dataset.f === "all" ? u.searchParams.delete("filter") : u.searchParams.set("filter", b.dataset.f);
      try { history.replaceState(null, "", u); } catch {}
      dispatchEvent(new Event("resize"));
    }));
    const setView = (v) => {
      work.dataset.view = v;
      $$(".views button", work).forEach((x) => x.setAttribute("aria-pressed", String(x.dataset.v === v)));
    };
    if (store.get("workView") === "list") setView("list");
    $$(".views button", work).forEach((b) => b.addEventListener("click", () => { setView(b.dataset.v); store.set("workView", b.dataset.v); }));
  }

  /* Contact form: opens a pre-filled email (no plugin needed) */
  const form = $("#contact-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      let ok = true;
      $$("[required]", form).forEach((inp) => {
        const valid = inp.value.trim() && (inp.type !== "email" || /.+@.+\..+/.test(inp.value));
        inp.closest(".field").classList.toggle("err", !valid);
        if (!valid) ok = false;
      });
      if (!ok) return;
      const d = new FormData(form);
      const lines = [`Name: ${d.get("name")}`, `Email: ${d.get("email")}`];
      if (d.get("company")) lines.push(`Company: ${d.get("company")}`);
      if (d.getAll("service").length) lines.push(`Looking for: ${d.getAll("service").join(", ")}`);
      lines.push("", d.get("message") || "");
      form.classList.add("done");
      location.href = `mailto:${form.dataset.email}?subject=${encodeURIComponent("Project enquiry from " + d.get("name"))}&body=${encodeURIComponent(lines.join("\n"))}`;
    });
    $$("[required]", form).forEach((inp) => inp.addEventListener("input", () => inp.closest(".field").classList.remove("err")));
  }
}
