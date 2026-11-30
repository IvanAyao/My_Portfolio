# Ivan Ayao — portfolio site

A plain static site (HTML, CSS, vanilla JS). No build step.

## Run locally
```
python -m http.server 5173
```
Then open http://localhost:5173. (Opening `index.html` directly won’t load the content files.)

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
| `js/data.js` | Loads the content files in `content/` |
| `content/*.json` | **All content** (edit with Pages CMS, see below) |
| `.pages.yml` | Pages CMS form setup |
| `js/main.js` | Header, menu, footer, page renderers, small interactions |
| `css/style.css` | All styles; colours and font are CSS variables at the top |

## Editing content (CMS)
All text and images live in `content/*.json`. The easiest way to edit them is **Pages CMS** (free, no server):

1. Go to https://app.pagescms.org and sign in with GitHub.
2. Install the Pages CMS GitHub app when asked, and give it access to this repository.
3. Open **IvanAyao/My_Portfolio** (branch `main`). You'll see:
   - **Site settings**: name, contact details, logo, home headline and text, social links, home slider slides
   - **Projects**: add, edit, reorder or delete projects, with cover, screenshot and gallery images
   - **Services**, **Journal** and **FAQs**
4. Upload images straight from the forms (they go into `assets/`). Click **Save**: each save is a commit,
   and GitHub Pages republishes the site in about a minute.

The forms are defined in `.pages.yml`. If you add a new service, also add its ID to the "Service" options
under Projects in `.pages.yml` so projects can be assigned to it.

| File | What it holds |
|---|---|
| `content/settings.json` | Name, role, contact, logo, home headline/text/intro, social links, home slider |
| `content/projects.json` | Every project, in display order |
| `content/services.json` | Service groups (projects link to them by `id`) |
| `content/journal.json` | Journal posts |
| `content/faqs.json` | Questions and answers |

You can also edit these files directly on GitHub. The site needs a web server to load them,
so to preview locally run `python -m http.server 5173` instead of opening `index.html` directly.

