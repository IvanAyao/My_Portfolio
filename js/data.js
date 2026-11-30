/* ==========================================================================
   Content loader. All text and images live in content/*.json, which you can
   edit through Pages CMS (see .pages.yml) or by hand on GitHub:
     content/settings.json  name, contact details, home headline, socials, hero reel
     content/services.json  the service groups
     content/projects.json  every project (images, text, gallery…)
     content/faqs.json      questions and answers
     content/journal.json   journal posts
   ========================================================================== */
{
  const files = ["settings", "services", "projects", "faqs", "journal"];
  const load = (name) =>
    fetch(`content/${name}.json`, { cache: "no-cache" }).then((r) => {
      if (!r.ok) throw new Error(`content/${name}.json: ${r.status}`);
      return r.json();
    });
  // Image paths: "/assets/x.jpg" would point outside the site on GitHub Pages
  // (it lives under /My_Portfolio/), so make them relative.
  const fixPath = (v) => (typeof v === "string" && /^\/assets\//.test(v) ? v.slice(1) : v);
  // Drop empty optional values so the page only shows what's filled in.
  const clean = (o) => {
    const out = {};
    for (const [k, v] of Object.entries(o || {})) {
      if (v === "" || v == null || (Array.isArray(v) && !v.filter(Boolean).length)) continue;
      out[k] = Array.isArray(v) ? v.filter(Boolean).map((x) => (x && typeof x === "object" ? clean(x) : fixPath(x))) : fixPath(v);
    }
    return out;
  };
  const toBody = (text) =>
    String(text || "").split(/\n\s*\n/).map((p) => p.trim()).filter(Boolean);

  window.CONTENT_READY = Promise.all(files.map(load))
    .then(([settings, services, projects, faqs, journal]) => {
      const s = clean(settings);
      window.SITE = {
        name: s.name || "",
        logo: s.logo || "assets/logo.png",
        email: s.email || "",
        phone: s.phone || "",
        role: s.role || "",
        location: s.location || "",
        headline: s.headline || "",
        heroText: s.heroText || "",
        intro: s.intro || "",
        socials: (s.socials || []).filter((x) => x && x.url).map((x) => ({ label: x.label || x.url, href: x.url })),
        reel: (s.reel || []).filter((x) => x && x.image).map((x) => ({ src: x.image, slug: x.project || "" })),
      };
      window.SERVICES = (services || []).map(clean).filter((x) => x.id && x.name);
      window.PROJECTS = (projects || []).map(clean).filter((p) => p.slug && p.title);
      window.FAQS = (faqs || []).map(clean).filter((f) => f.question).map((f) => ({ q: f.question, a: f.answer || "" }));
      window.ARTICLES = (journal || []).map(clean).filter((a) => a.slug && a.title)
        .map((a) => ({ ...a, img: a.image || "", type: a.type || "Article", body: toBody(a.body) }));
      window.ARTICLE_BODY = [];
    })
    .catch((err) => {
      console.error(err);
      const show = () => {
        const app = document.getElementById("app") || document.body;
        app.insertAdjacentHTML("afterbegin", '<p style="padding:24px;font:16px/1.5 sans-serif">The site content couldn’t be loaded. If you opened this file directly, run it through a web server (see README).</p>');
      };
      document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", show) : show();
      throw err;
    });
}
