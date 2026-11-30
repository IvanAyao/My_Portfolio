=== Ivan Ayao Portfolio ===
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
License: GPLv2 or later

A minimal studio-style portfolio theme with a project reel, draggable work slider,
scroll parallax, filterable case studies, journal and contact page.

== Installing ==
1. Appearance → Themes → Add New Theme → Upload Theme, choose ivanayao-portfolio.zip, Install, Activate.
   (If the upload is refused for size, unzip it and upload the "ivanayao" folder to
   wp-content/themes/ by FTP or your host's file manager, then activate it.)
2. On first activation the theme adds: 4 services, 14 sample projects (images are inside the theme),
   and Home, About, Contact and Journal pages. If your site still showed "latest posts" on the
   front page, it is switched to Home, with Journal as the posts page.
3. Settings → Permalinks → Save once if /work/ pages show "not found".

== Editing ==
* Your details, home headline and FAQs: Appearance → Customize → Portfolio settings.
* Projects: Projects in the admin menu. Title, main text (editor), Excerpt (one-line summary)
  and the "Project details" box: discipline, sector, role, tools, live URL, cover, full-page
  screenshot, home reel image, gallery and optional case-study text, credits and quote.
  Drag order: set "Order" under Page Attributes (lower numbers first).
* Services: Projects → Services (name, tagline, description, order).
* Journal: normal WordPress Posts. Featured images are used on the cards.
* Menu: optional. Assign a menu to "Main menu" under Appearance → Menus; otherwise the
  default Work / Services / About / Journal links are used.
* Contact form: opens the visitor's email app with their message filled in. To use a form
  plugin instead, put its block or shortcode in the Contact page's content.

== Notes ==
* The work index lives at /work/ and can be filtered with ?filter=web (product, web, illustration, print).
* Motion respects the visitor's "reduce motion" setting.
* Fonts: Inter Tight from Google Fonts.
