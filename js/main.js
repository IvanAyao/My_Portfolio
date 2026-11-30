/* ==========================================================================
   Ivan Ayao — site script
   Shared chrome (header, menu, footer), page renderers, small interactions.
   All content comes from js/data.js.
   ========================================================================== */
{
  const S = window.SITE;
  const PROJECTS = window.PROJECTS;
  const SERVICES = window.SERVICES;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const params = new URLSearchParams(location.search);
  const pageName = document.body.dataset.page;
  const app = $("#app");
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch {} },
  };
  const svcById = Object.fromEntries(SERVICES.map((s) => [s.id, s]));
  const inService = (id) => PROJECTS.filter((p) => p.service === id);
  const plural = (n) => `${n} project${n === 1 ? "" : "s"}`;
  const ar = '<span class="ar" aria-hidden="true">→</span>';

  /* ---------------- Chrome ---------------- */
  const nav = [
    { href: "work.html", label: "Work", keys: ["work", "project"] },
    { href: "index.html#services", label: "Services", keys: [] },
    { href: "studio.html", label: "About", keys: ["studio"] },
    { href: "insights.html", label: "Journal", keys: ["insights", "article"] },
  ];

  function buildChrome() {
    const head = document.createElement("header");
    head.className = "site-head";
    head.innerHTML = `
      <a class="brand" href="index.html" aria-label="${esc(S.name)}, home"><img src="${esc(S.logo)}" alt="" width="28" height="28">${esc(S.name)}</a>
      <nav class="nav" aria-label="Main">
        ${nav.map((n) => `<a class="u ${n.keys.includes(pageName) ? "on" : ""}" href="${n.href}">${n.label}</a>`).join("")}
        <a class="pill" href="contact.html">Work with me</a>
      </nav>
      <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu">Menu</button>`;
    document.body.prepend(head);

    const menu = document.createElement("div");
    menu.className = "menu";
    menu.id = "menu";
    menu.setAttribute("role", "dialog");
    menu.setAttribute("aria-label", "Menu");
    menu.innerHTML = `
      <div class="menu-top"><a class="brand" href="index.html"><img src="${esc(S.logo)}" alt="" width="28" height="28">${esc(S.name)}</a><button class="menu-btn" style="display:block" type="button" data-close>Close</button></div>
      <nav class="menu-links" aria-label="Mobile">
        <a href="index.html">Home</a>
        ${nav.map((n) => `<a href="${n.href}">${n.label}</a>`).join("")}
        <a href="contact.html">Contact</a>
      </nav>
      <div class="menu-foot"><span class="muted">${esc(S.role)}, ${esc(S.location)}</span><span>${esc(S.email)}</span><span>${esc(S.phone)}</span></div>`;
    document.body.append(menu);

    const btn = $(".site-head .menu-btn");
    const setMenu = (open) => {
      menu.classList.toggle("open", open);
      btn.setAttribute("aria-expanded", String(open));
      document.documentElement.style.overflow = open ? "hidden" : "";
    };
    btn.addEventListener("click", () => setMenu(true));
    $("[data-close]", menu).addEventListener("click", () => setMenu(false));
    $$("a", menu).forEach((a) => a.addEventListener("click", () => setMenu(false)));
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });

    const foot = document.createElement("footer");
    foot.className = "site-foot";
    const year = new Date().getFullYear();
    foot.innerHTML = `
      <div class="f-cta">
        <h2 class="display">Work with me.</h2>
        <div class="f-mail">
          <span class="label">Have a project in mind? Say hello.</span>
          <button class="copy" type="button" data-copy="${esc(S.email)}"><span>${esc(S.email)}</span><span class="tip" aria-live="polite">Click to copy</span></button>
          <span>${esc(S.phone)}</span>
        </div>
      </div>
      <div class="f-cols">
        <div><h4>Work</h4><ul>${SERVICES.map((s) => `<li><a class="u" href="work.html?service=${s.id}">${esc(s.name)}</a></li>`).join("")}</ul></div>
        <div><h4>Site</h4><ul><li><a class="u" href="work.html">All work</a></li><li><a class="u" href="studio.html">About</a></li><li><a class="u" href="insights.html">Journal</a></li><li><a class="u" href="contact.html">Contact</a></li></ul></div>
        <div><h4>Follow</h4><ul>${S.socials.map((s) => `<li><a class="u" href="${esc(s.href)}" target="_blank" rel="noopener">${esc(s.label)}</a></li>`).join("")}</ul></div>
        <div><h4>Based in</h4><ul><li>${esc(S.location)}</li><li class="muted">Working with teams anywhere</li></ul></div>
      </div>
      <div class="f-word" aria-hidden="true">${esc(S.name)}</div>
      <div class="f-bottom">
        <span>© ${year} ${esc(S.name)}</span>
        <span><a href="privacy.html">Privacy</a> &nbsp;·&nbsp; <a href="terms.html">Terms</a></span>
        <a href="#top" data-top>Back to top ↑</a>
      </div>`;
    document.body.append(foot);

    // Header hides on scroll down, returns on scroll up.
    let lastY = scrollY, ticking = false;
    const onScroll = () => {
      const y = scrollY;
      head.classList.toggle("scrolled", y > 8);
      const hide = y > 240 && y > lastY && !menu.classList.contains("open");
      head.classList.toggle("hide", hide);
      document.body.classList.toggle("head-hidden", hide);
      lastY = y; ticking = false;
    };
    addEventListener("scroll", () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  }

  /* ---------------- Shared bits ---------------- */
  const card = (p, ratio = "r-34", opts = {}) => `
    <a class="card hover-zoom" href="project.html?slug=${esc(p.slug)}" data-cursor="View case">
      <div class="media ${ratio}" ${opts.parallax ? 'data-parallax="6"' : ""}><img src="${esc(p.cover)}" alt="${esc(p.title)} — ${esc(p.category)}" loading="lazy"></div>
      <div class="cap"><span class="t">${esc(titleCase(p.title))}</span><span class="m">${esc(p.tag)}</span></div>
      ${opts.excerpt ? `<p class="ex">${esc(p.excerpt)}</p>` : ""}
    </a>`;

  // Titles are stored in capitals; show them as proper names, keeping real acronyms.
  const ACRONYMS = new Set(["DAP", "COE", "PSP", "PEF", "ABC", "MD", "MGRP", "&"]);
  const SPECIAL = { INNOVATIONSCH: "InnovationsCH" };
  function titleCase(t) {
    return String(t).split(" ").map((w) => SPECIAL[w] || (ACRONYMS.has(w) ? w : w[0] + w.slice(1).toLowerCase())).join(" ");
  }

  const faqHTML = () => `<div class="faq">${window.FAQS.map((f) => `<details><summary>${esc(f.q)}</summary><p>${esc(f.a)}</p></details>`).join("")}</div>`;

  function initCopy() {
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
      if (e.target.closest("[data-top]")) { e.preventDefault(); scrollTo({ top: 0, behavior: "smooth" }); }
    });
  }

  function initCursor() {
    if (!matchMedia("(hover: hover)").matches) return;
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

  function initTransitions() {
    document.addEventListener("click", (e) => {
      const a = e.target.closest("a[href]");
      if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === "_blank") return;
      const url = new URL(a.href, location.href);
      if (url.origin !== location.origin || a.getAttribute("href").startsWith("#")) return;
      if (url.pathname === location.pathname && url.search === location.search) return;
      if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;
      e.preventDefault();
      document.body.classList.add("leaving");
      setTimeout(() => { location.href = url.href; }, 280);
    });
    addEventListener("pageshow", (e) => { if (e.persisted) document.body.classList.remove("leaving"); });
  }

  /* ---------------- Pages ---------------- */
  const pages = {
    home() {
      const reel = S.reel.map((r) => ({ ...r, p: PROJECTS.find((p) => p.slug === r.slug) })).filter((r) => r.p);
      const featured = PROJECTS.filter((p) => p.full);
      const ratios = ["r-45", "r-23", "r-11"];
      const playPicks = [
        ["illustration", "assets/projects/illustration/p12.jpg", "r-32"],
        ["kooki-kochi", "assets/projects/kooki-kochi/p03.jpg", "r-32"],
        ["game-art", "assets/projects/game-art/p06.jpg", "r-32"],
      ];
      app.innerHTML = `
        <section class="hero wrap">
          <div class="hero-top">
            <h1 class="display rise" data-drift=".12">${esc(S.headline)}</h1>
            <div class="hero-side rise" style="--d:.15s">
              <p>${esc(S.name)} is a ${esc(S.role.toLowerCase().replace("ui/ux", "UI/UX"))} in the ${esc(S.location)}, making websites, illustration and brand work for teams that want to stand out.</p>
              <a class="arrow-link u" href="work.html">See the work ${ar}</a>
            </div>
          </div>
          <div class="reel rise" style="--d:.25s" data-reel tabindex="0" aria-roledescription="carousel" aria-label="Featured projects">
            <div class="reel-inner">
              ${reel.map((r, i) => `<figure class="reel-slide" data-title="${esc(titleCase(r.p.title))} · ${esc(r.p.tag)}" data-href="project.html?slug=${esc(r.slug)}"><img src="${esc(r.src)}" alt="${esc(titleCase(r.p.title))}" draggable="false" ${i ? 'loading="lazy"' : ""}></figure>`).join("")}
            </div>
            <a class="reel-link" href="project.html?slug=${esc(reel[0].slug)}" data-cursor="View case" aria-label="View ${esc(titleCase(reel[0].p.title))}"></a>
            <div class="reel-ui">
              <span class="reel-cap"><span class="reel-count">01 / ${String(reel.length).padStart(2, "0")}</span><span data-reel-title>${esc(titleCase(reel[0].p.title))} · ${esc(reel[0].p.tag)}</span></span>
              <span class="reel-nav"><button type="button" data-reel-prev aria-label="Previous project">←</button><button type="button" data-reel-next aria-label="Next project">→</button></span>
            </div>
            <div class="reel-bar"><i></i></div>
          </div>
          <div class="facts">
            <div><b>${PROJECTS.length} selected projects</b><span>Web, product, illustration, print</span></div>
            <div><b>Fintech to faith</b><span>Government, NGOs, education, retail</span></div>
            <div><b>Design to handoff</b><span>Wireframes, UI, assets, dev support</span></div>
            <div><b>Figma, Photoshop, Illustrator</b><span>Tools of the trade</span></div>
          </div>
        </section>

        <section class="band">
          <div class="intro">
            <p class="label">Hello</p>
            <div>
              <p class="statement">${esc(S.intro)}</p>
              <a class="arrow-link u" href="studio.html">More about me ${ar}</a>
            </div>
          </div>
        </section>

        <section class="band" id="services">
          <div class="sec-head">
            <p class="label">Services</p>
            <h2 class="statement">Four ways I help brands look as good as they are.</h2>
          </div>
          <div class="svc-list">
            ${SERVICES.map((s) => `
              <a class="svc" href="work.html?service=${s.id}">
                <span class="name">${esc(s.name)}</span>
                <span class="line">${esc(s.line)}</span>
                <p>${esc(s.text)}</p>
                <span class="count">${plural(inService(s.id).length)} ${ar}</span>
                <span class="thumbs" aria-hidden="true">${inService(s.id).slice(0, 5).map((p) => `<img src="${esc(p.cover)}" alt="" loading="lazy">`).join("")}</span>
              </a>`).join("")}
          </div>
        </section>

        <section class="band" data-dark>
          <div class="sec-head">
            <p class="label">Selected work</p>
            <h2 class="statement">Websites for teams that wanted to be noticed.</h2>
          </div>
          <div class="slider" data-slider>
            <div class="slider-track" data-cursor="Drag">
              ${featured.map((p, i) => `
                <a class="slide card hover-zoom" href="project.html?slug=${esc(p.slug)}" draggable="false">
                  <div class="media ${ratios[i % ratios.length]}"><img src="${esc(p.cover)}" alt="${esc(titleCase(p.title))} — ${esc(p.category)}" loading="lazy" draggable="false"></div>
                  <div class="cap"><span class="t">${esc(titleCase(p.title))}</span><span class="m">${esc(p.tag)}</span></div>
                </a>`).join("")}
            </div>
            <div class="slider-ui">
              <div class="slider-progress" aria-hidden="true"><i></i></div>
              <div class="slider-btns"><button type="button" data-prev aria-label="Previous">←</button><button type="button" data-next aria-label="Next">→</button></div>
              <a class="pill" href="work.html">All work (${PROJECTS.length}) ${ar}</a>
            </div>
          </div>
        </section>

        <section class="band" data-dark>
          <div class="sec-head">
            <p class="label">Illustration</p>
            <h2 class="statement">Drawing is how I think.</h2>
            <div class="row-end"><a class="arrow-link u" href="work.html?service=illustration">All illustration ${ar}</a></div>
          </div>
          <div class="play">
            ${playPicks.map(([slug, src, r]) => { const p = PROJECTS.find((x) => x.slug === slug); return `
              <a class="card hover-zoom" href="project.html?slug=${slug}" data-cursor="View">
                <div class="media ${r}" data-parallax="7"><img src="${src}" alt="${esc(titleCase(p.title))} artwork" loading="lazy"></div>
                <div class="cap"><span class="t">${esc(titleCase(p.title))}</span><span class="m">${esc(p.category)}</span></div>
              </a>`; }).join("")}
          </div>
        </section>

        <section class="band" data-dark>
          <div class="sec-head">
            <p class="label">Clients &amp; projects</p>
            <h2 class="statement">Every project, at a glance.</h2>
          </div>
          <div class="clients">${PROJECTS.map((p) => `<a href="project.html?slug=${p.slug}" data-img="${esc(p.cover)}">${esc(titleCase(p.title))}<span>${esc(p.tag)}</span></a>`).join("")}</div>
        </section>`;

    },

    work() {
      const initial = svcById[params.get("service")] ? params.get("service") : "all";
      const view = store.get("workView") === "list" ? "list" : "grid";
      app.innerHTML = `
        <section class="page-hero wrap">
          <h1 class="display rise">Case studies</h1>
          <p class="lead rise" style="--d:.1s">Websites, products, characters and print — ${PROJECTS.length} projects for brands across fintech, government, nonprofits, faith and play.</p>
        </section>
        <div class="wrap" data-view="${view}" id="work">
          <div class="toolbar">
            <div class="chips" role="group" aria-label="Filter by service">
              <button class="chip" type="button" data-f="all" aria-pressed="${initial === "all"}">All<sup>${PROJECTS.length}</sup></button>
              ${SERVICES.map((s) => `<button class="chip" type="button" data-f="${s.id}" aria-pressed="${initial === s.id}">${esc(s.name)}<sup>${inService(s.id).length}</sup></button>`).join("")}
            </div>
            <div class="views" role="group" aria-label="Layout">
              <button type="button" data-v="grid" aria-pressed="${view === "grid"}">Grid</button>
              <button type="button" data-v="list" aria-pressed="${view === "list"}">List</button>
            </div>
          </div>
          <div class="index-grid"></div>
          <div class="index-list"></div>
        </div>`;
      const wrap = $("#work");
      const render = (f) => {
        const list = f === "all" ? PROJECTS : inService(f);
        $(".index-grid", wrap).innerHTML = list.map((p) => card(p, "r-34", { excerpt: true, parallax: true })).join("") || `<p class="empty">Nothing here yet.</p>`;
        $(".index-list", wrap).innerHTML = list.map((p) => `
          <a class="lrow" href="project.html?slug=${p.slug}">
            <span class="t">${esc(titleCase(p.title))}</span>
            <span class="m">${esc(p.category)}</span>
            <span class="m">${esc(p.tag)}</span>
            <span class="go">${ar}</span>
            <span class="peek media" aria-hidden="true"><img src="${esc(p.cover)}" alt="" loading="lazy"></span>
          </a>`).join("");
      };
      render(initial);
      $$(".chip", wrap).forEach((b) => b.addEventListener("click", () => {
        $$(".chip", wrap).forEach((x) => x.setAttribute("aria-pressed", String(x === b)));
        render(b.dataset.f);
        const u = new URL(location.href);
        b.dataset.f === "all" ? u.searchParams.delete("service") : u.searchParams.set("service", b.dataset.f);
        try { history.replaceState(null, "", u); } catch {}
      }));
      $$(".views button", wrap).forEach((b) => b.addEventListener("click", () => {
        wrap.dataset.view = b.dataset.v;
        store.set("workView", b.dataset.v);
        $$(".views button", wrap).forEach((x) => x.setAttribute("aria-pressed", String(x === b)));
      }));
    },

    project() {
      const idx = Math.max(0, PROJECTS.findIndex((p) => p.slug === params.get("slug")));
      const p = PROJECTS[idx];
      const next = PROJECTS[(idx + 1) % PROJECTS.length];
      const svc = svcById[p.service];
      document.title = `${titleCase(p.title)} — ${S.name}`;
      const texts = [["Overview", p.overview], ["Challenge", p.challenge], ["Approach", p.approach], ["Outcome", p.outcome]].filter(([, t]) => t);
      const gallery = p.gallery || [];
      app.innerHTML = `
        <section class="p-hero wrap">
          <div class="crumbs rise"><a class="u" href="work.html">Case studies</a>${svc ? `<a class="u" href="work.html?service=${svc.id}">${esc(svc.name)}</a>` : ""}<span>${esc(p.tag)}</span></div>
          <h1 class="display rise" style="--d:.05s">${esc(titleCase(p.title))}</h1>
          <p class="lead rise" style="--d:.12s">${esc(p.excerpt)}</p>
        </section>
        <div class="p-stage rise" style="--d:.2s">
          ${p.full
            ? `<div class="browser"><div class="browser-bar"><i></i><i></i><i></i><span>${esc(p.title.toLowerCase().replace(/\s+/g, ""))}</span></div><div class="browser-view" tabindex="0" aria-label="Full page design, scroll to view" data-cursor="Scroll"><img src="${esc(p.full)}" alt="${esc(titleCase(p.title))} — full page design"></div></div>`
            : `<div class="media r-34 cover-only"><img src="${esc(p.cover)}" alt="${esc(titleCase(p.title))}"></div>`}
        </div>
        <section class="band">
          <div class="p-info">
            <p class="about">${esc(p.about)}</p>
            <dl class="p-meta">
              <div><dt>Role</dt><dd>${esc(p.role)}</dd></div>
              <div><dt>Discipline</dt><dd>${esc(p.category)}</dd></div>
              <div><dt>Sector</dt><dd>${esc(p.tag)}</dd></div>
              <div><dt>Tools</dt><dd>${esc(p.tools)}</dd></div>
              ${p.credits ? `<div><dt>Credits</dt><dd>${p.credits.map(esc).join("<br>")}</dd></div>` : ""}
              ${p.url ? `<a class="pill" href="${esc(p.url)}" target="_blank" rel="noopener">Visit website ↗</a>` : ""}
            </dl>
          </div>
        </section>
        ${texts.length ? `<section class="band">${texts.map(([h, t]) => `<div class="p-text"><p class="label">${h}</p><p>${esc(t)}</p></div>`).join("")}</section>` : ""}
        ${gallery.length ? `<section class="band"><div class="p-gallery">${gallery.map((g, i) => `<div class="media ${i === 0 || (gallery.length % 2 === 0 && i === gallery.length - 1 && gallery.length > 4) ? "wide" : ""}"><img src="${esc(g)}" alt="${esc(titleCase(p.title))} artwork ${i + 1}" loading="lazy"></div>`).join("")}</div></section>` : ""}
        ${p.quote ? `<section class="band"><blockquote class="p-quote">“${esc(p.quote)}”</blockquote>${p.quoteBy ? `<p class="label" style="margin-top:16px">${esc(p.quoteBy)}</p>` : ""}</section>` : ""}
        <section class="band" data-dark>
          <a class="next hover-zoom" href="project.html?slug=${next.slug}" data-cursor="Next case">
            <div><p class="label">Next case study</p><h2 class="display">${esc(titleCase(next.title))}</h2><p class="muted" style="margin:16px 0 0;max-width:40ch">${esc(next.excerpt)}</p></div>
            <div class="media r-45" data-parallax="8"><img src="${esc(next.cover)}" alt="" loading="lazy"></div>
          </a>
        </section>`;
    },

    studio() {
      const caps = ["Client coordination", "Wireframing", "UI & UX design", "Graphic & icon design", "Illustration", "Character design", "Logo & avatar design", "Print layout", "Developer handoff", "Website maintenance"];
      const minis = ["udial-remit", "illustration", "destiny-church"].map((s) => PROJECTS.find((p) => p.slug === s));
      app.innerHTML = `
        <section class="page-hero wrap">
          <div class="about-hero">
            <div>
              <h1 class="display rise">Hi, I’m Ivan.</h1>
              <p class="lead rise" style="--d:.1s">A ${esc(S.role)} in the ${esc(S.location)}. I help ambitious teams make work that is clearer, sharper and harder to ignore — on screen and on paper.</p>
            </div>
            <div class="mosaic rise" style="--d:.2s">${minis.map((p) => `<div class="media r-34" data-parallax="10"><img src="${esc(p.cover)}" alt="${esc(titleCase(p.title))}"></div>`).join("")}</div>
          </div>
        </section>
        <section class="band">
          <div class="sec-head"><p class="label">How I work</p><h2 class="statement">Clarity, rhythm and intent. Every detail has to earn its place.</h2></div>
          <div class="principles">
            <div><h3>Start with the problem</h3><p>I ask what should stay, what should go and what needs to hit harder before anything gets drawn.</p></div>
            <div><h3>Stay close to the build</h3><p>Most of my sites were made side by side with developers. Clean files, clear specs, and I stay on through launch.</p></div>
            <div><h3>Small on purpose</h3><p>You work with me directly. Fast decisions, honest feedback and no hand-offs to a junior you’ve never met.</p></div>
          </div>
        </section>
        <section class="band" id="services">
          <div class="sec-head"><p class="label">Services</p><h2 class="statement">Four ways I can help.</h2></div>
          <div class="svc-list">${SERVICES.map((s) => `<a class="svc" href="work.html?service=${s.id}"><span class="name">${esc(s.name)}</span><span class="line">${esc(s.line)}</span><p>${esc(s.text)}</p><span class="count">${plural(inService(s.id).length)} ${ar}</span></a>`).join("")}</div>
        </section>
        <section class="band" data-dark>
          <div class="sec-head"><p class="label">Capabilities</p><h2 class="statement">What you get, start to finish.</h2></div>
          <div class="caps">
            <ul>${caps.slice(0, 5).map((c) => `<li>${c}</li>`).join("")}</ul>
            <ul>${caps.slice(5).map((c) => `<li>${c}</li>`).join("")}</ul>
          </div>
        </section>
        <section class="band" data-dark>
          <div class="sec-head"><p class="label">Questions</p><h2 class="statement">Questions, answered.</h2></div>
          ${faqHTML()}
        </section>`;
    },

    contact() {
      app.innerHTML = `
        <section class="page-hero wrap">
          <h1 class="display rise">Let’s make something worth noticing.</h1>
        </section>
        <section class="band" style="padding-top:0">
          <div class="contact">
            <div class="c-info">
              <div class="block"><span class="label">Email</span><button class="copy" type="button" data-copy="${esc(S.email)}" style="font-size:clamp(20px,2vw,28px)"><span>${esc(S.email)}</span><span class="tip" style="color:var(--muted)">Click to copy</span></button></div>
              <div class="block"><span class="label">Phone</span><span>${esc(S.phone)}</span></div>
              <div class="block"><span class="label">Based in</span><span>${esc(S.location)}, working with teams anywhere</span></div>
              <div class="block"><span class="label">Elsewhere</span><span>${S.socials.map((s) => `<a class="u" href="${esc(s.href)}" target="_blank" rel="noopener">${esc(s.label)}</a>`).join(" &nbsp; ")}</span></div>
            </div>
            <form class="form" id="contact-form" novalidate>
              <div class="two">
                <div class="field"><label for="f-name">Name*</label><input id="f-name" name="name" autocomplete="name" required><span class="msg">Please add your name.</span></div>
                <div class="field"><label for="f-email">Email*</label><input id="f-email" name="email" type="email" autocomplete="email" required><span class="msg">Please add a valid email.</span></div>
              </div>
              <div class="field"><label for="f-company">Company or organisation</label><input id="f-company" name="company" autocomplete="organization"></div>
              <fieldset class="field">
                <legend>What do you need?</legend>
                <div class="chips pick" style="margin-top:8px">${SERVICES.map((s) => `<label><input type="checkbox" name="service" value="${esc(s.name)}" id="f-s-${s.id}"><span>${esc(s.name)}</span></label>`).join("")}</div>
              </fieldset>
              <div class="field"><label for="f-msg">Tell me about the project</label><textarea id="f-msg" name="message" rows="4"></textarea></div>
              <div><button class="pill" type="submit">Prepare email ${ar}</button></div>
              <div class="form-done" role="status">
                <h3>Your message is ready.</h3>
                <p>I tried to open it in your email app. If nothing opened, copy the address above and paste your message — I usually reply within a day.</p>
              </div>
            </form>
          </div>
        </section>
        <section class="band" data-dark>
          <div class="sec-head"><p class="label">Questions</p><h2 class="statement">Questions, answered.</h2></div>
          ${faqHTML()}
        </section>`;
      const form = $("#contact-form");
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
        const body = [`Name: ${d.get("name")}`, `Email: ${d.get("email")}`, d.get("company") ? `Company: ${d.get("company")}` : "", d.getAll("service").length ? `Looking for: ${d.getAll("service").join(", ")}` : "", "", d.get("message") || ""].filter((l, i) => l || i === 4).join("\n");
        form.classList.add("done");
        location.href = `mailto:${S.email}?subject=${encodeURIComponent("Project enquiry from " + d.get("name"))}&body=${encodeURIComponent(body)}`;
      });
      $$("[required]", form).forEach((inp) => inp.addEventListener("input", () => inp.closest(".field").classList.remove("err")));
    },

    insights() {
      const A = window.ARTICLES;
      app.innerHTML = `
        <section class="page-hero wrap">
          <h1 class="display rise">Journal</h1>
          <p class="lead rise" style="--d:.1s">Notes and small experiments on design, image-making and building brands.</p>
        </section>
        <section class="band" style="padding-top:0">
          <div class="j-grid">${A.map((a, i) => `
            <a class="card hover-zoom" href="article.html?slug=${a.slug}" data-cursor="Read">
              <div class="media ${i === 0 ? "r-32" : "r-32"}"><img src="${esc(a.img)}" alt="" loading="lazy" onerror="this.remove()"></div>
              <div class="cap"><span class="t">${esc(a.title)}</span><span class="m">${esc(a.type)} · ${esc(a.date)}</span></div>
              <p class="ex">${esc(a.excerpt)}</p>
            </a>`).join("")}</div>
        </section>`;
    },

    article() {
      const A = window.ARTICLES;
      const idx = Math.max(0, A.findIndex((a) => a.slug === params.get("slug")));
      const a = A[idx];
      const body = a.body || window.ARTICLE_BODY;
      const more = [A[(idx + 1) % A.length], A[(idx + 2) % A.length], A[(idx + 3) % A.length]];
      document.title = `${a.title} — ${S.name}`;
      app.innerHTML = `
        <section class="page-hero wrap">
          <p class="label rise">${esc(a.type)} · ${esc(a.date)}</p>
          <h1 class="display rise" style="--d:.05s;margin-top:16px">${esc(a.title)}</h1>
          <p class="lead rise" style="--d:.1s">${esc(a.excerpt)}</p>
        </section>
        <div class="wrap"><div class="media r-169" data-parallax="8"><img src="${esc(a.img)}" alt="" onerror="this.remove()"></div></div>
        <section class="band">
          <div class="article">
            <div class="share"><span class="label">Share</span><a class="u" style="width:fit-content" href="https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(location.href)}" target="_blank" rel="noopener">LinkedIn</a><a class="u" style="width:fit-content" href="https://x.com/intent/tweet?url=${encodeURIComponent(location.href)}" target="_blank" rel="noopener">X</a></div>
            <div class="body">${body.map((t) => (t.startsWith("## ") ? `<h2>${esc(t.slice(3))}</h2>` : `<p>${esc(t)}</p>`)).join("")}</div>
          </div>
        </section>
        <section class="band">
          <div class="sec-head"><p class="label">Keep reading</p><h2 class="statement">More from the journal.</h2></div>
          <div class="j-grid">${more.map((m) => `<a class="card hover-zoom" href="article.html?slug=${m.slug}" data-cursor="Read"><div class="media r-32"><img src="${esc(m.img)}" alt="" loading="lazy" onerror="this.remove()"></div><div class="cap"><span class="t">${esc(m.title)}</span><span class="m">${esc(m.type)}</span></div></a>`).join("")}</div>
        </section>`;
      $$(".j-grid .card", app)[0].style.cssText = "grid-column:auto;grid-row:auto";
    },
  };

  /* ---------------- Boot ---------------- */
  document.body.id = "top";
  buildChrome();
  pages[pageName]?.();
  initCopy();
  initCursor();
  initTransitions();
}
