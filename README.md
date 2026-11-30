# Ivan Ayao — portfolio site

A plain static site (HTML, CSS, vanilla JS). No build step.

## Run locally
```
python -m http.server 5173
```
Then open http://localhost:5173. You can also open `index.html` directly in a browser.

## Files
| File | What it is |
|---|---|
| `index.html` | Home: headline, project reel, services, selected work, illustration, client list |
| `work.html` | All case studies with service filters and grid / list views (`?service=web` etc.) |
| `project.html?slug=…` | Case study template (rendered from data) |
| `studio.html` | About: approach, services, capabilities, FAQ |
| `insights.html`, `article.html?slug=…` | Journal list and article template |
| `contact.html` | Contact details, enquiry form (opens a pre-filled email), FAQ |
| `privacy.html`, `terms.html`, `404.html` | Legal pages and not-found page |
| `js/data.js` | **All content**: name, email, headline, reel frames, services, projects, articles, FAQs |
| `js/main.js` | Header, menu, footer, page renderers, small interactions |
| `css/style.css` | All styles; colours and font are CSS variables at the top |

## Common edits
- **Name, email, phone, headline, intro:** edit `SITE` in `js/data.js`.
- **Social links:** `SITE.socials` still points at the LinkedIn / Instagram / X home pages — swap in your profile URLs.
- **Home reel:** 16:9 images in `assets/hero/`, listed in `SITE.reel`.
- **Add a project:** create `assets/projects/<slug>/` with `cover.jpg` (3:4), optional `full.jpg` (full-page screenshot) and gallery images, then add an entry to `PROJECTS` with a `service` id from `SERVICES`. Optional fields: `url`, `overview`, `challenge`, `approach`, `outcome`, `credits`, `quote`, `quoteBy` — they only show when set.
- **Journal images** are still `picsum.photos` placeholders.

## WordPress theme
`wordpress-theme/ivanayao/` is the same design as a WordPress theme. Projects are a custom post type with their own fields,
and site details live in Appearance → Customize → Portfolio settings. On first activation it adds the services, the 14 projects
and the Home / About / Contact / Journal pages. See `wordpress-theme/ivanayao/readme.txt` for details.

To install it, zip the `ivanayao` folder (or download the zip from the latest release / PR), then go to
Appearance → Themes → Add New Theme → Upload Theme.
