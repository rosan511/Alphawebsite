# Alpha Financial Solutions: new website (WordPress)

Source code for the redesigned https://alphasolutions.com.np/. The live site is not touched; everything here is built and tested separately and migrated only in Phase 9 after approval and a full backup.

## Status (13 Dec 2026, v1.3.0)

| Phase | Scope | Status |
|---|---|---|
| 1 | Content audit, URL redirect map | Done: `docs/phase-1-content-audit.md` |
| 2 | Design system | Done (revised to editorial style 8 Dec): `docs/design-system.md` |
| 3 | Homepage | Done |
| 4 | Six service pages (intro, offerings, benefits, uses, FAQs, inquiry button) | Done: `single-alpha_service.php`, `/services/` overview |
| 5 | About, Projects, Insights, Notices, Contact | Done |
| 6 | Admin: content types, editing boxes, inquiries inbox, dashboard shortcuts, starter content | Done |
| 7 | SEO (titles, descriptions, Open Graph, Organization + FAQ schema, sitemap), security hardening, spam-protected form, performance basics | Done |
| 8 | Device testing | Done on a local WordPress 6.5 / PHP 8.3 install at 1440 px and 390 px. Re-test on staging with real content |
| 6b | v1.2 (13 Dec): client quotes, WhatsApp/Viber, VAT price note, FAQ page, Downloads (4 PDFs), 5 Insights articles + amnesty notice, privacy policy, stock photos, placeholder clean-up | Done. Staging: https://alpha-financial-solutions-preview.netlify.app |
| 9 | Staging, backup, migration | Ready to start: needs hosting access and the company's confirmations |

## Folder structure

```
alpha-website/
├── README.md                  This file
├── docs/
│   ├── phase-1-content-audit.md   Content to keep/drop, facts to confirm, 301 map
│   ├── design-system.md           Colours, type, spacing, components
│   ├── INSTALL.md                 Install, staging and migration steps
│   └── ADMIN-GUIDE.md             How staff update the website
├── preview/                   Static snapshot of the whole site (for review only)
├── dist/                      Ready-to-upload ZIPs of the theme and plugin
└── wp-content/
    ├── themes/alpha-theme/    Custom theme (presentation only)
    │   ├── style.css          Theme header
    │   ├── functions.php      Loads the files in inc/
    │   ├── inc/
    │   │   ├── setup.php            Theme supports, menus, image sizes
    │   │   ├── enqueue.php          CSS/JS/fonts
    │   │   ├── icons.php            Inline SVG icon set
    │   │   ├── content-defaults.php Default homepage copy and [PLACEHOLDER]s
    │   │   ├── template-tags.php    Helpers and data queries
    │   │   ├── customizer.php       Company details + homepage text settings
    │   │   ├── nav-walker.php       Accessible menu + fallback menu
    │   │   └── seo.php              Meta, Open Graph, Organization schema
    │   ├── template-parts/
    │   │   ├── home/          One file per homepage section
    │   │   └── components/    Reusable pieces (post card, illustrations)
    │   ├── assets/css/main.css    Design system + all component styles
    │   ├── assets/js/main.js      Menu, sticky header, reveal animations
    │   ├── front-page.php                 Homepage
    │   ├── single-alpha_service.php       Service page; archive-alpha_service.php = /services/
    │   ├── page-about-us.php, page-contact.php
    │   ├── archive-alpha_project.php, single-alpha_project.php
    │   ├── home.php, archive.php, single.php   Insights (blog)
    │   ├── archive-alpha_notice.php, single-alpha_notice.php
    │   └── header.php, footer.php, page.php, index.php, 404.php
    └── plugins/alpha-core/    Companion plugin (content that must survive a theme change)
        ├── alpha-core.php
        └── includes/
            ├── post-types.php   Services, Projects, Notices, Team, Client quotes, FAQs, Downloads, Inquiries
            ├── meta-boxes.php   Simple custom fields + per-page SEO box (nonce + capability checked)
            ├── contact-form.php Consultation form, spam protection, Inquiries inbox
            ├── starter-content.php  Six services, projects, team and pages created on activation
            ├── starter-library.php  Articles, amnesty notice, FAQs, downloads, privacy text (checked 13 Dec 2026)
            ├── admin.php        Dashboard shortcuts, security hardening, upload rules
            └── redirects.php    301s from the old site's URLs
```

## Principles

- **No unnecessary plugins.** Content types, fields, SEO basics and redirects are in the theme and `alpha-core`. Recommended extras at launch: a backup plugin (e.g. UpdraftPlus) and, optionally, a security plugin. Decided in Phase 7.
- **No invented facts.** Anything still to be supplied shows a dashed gold tag on the page to logged-in editors only.
- **Rebuilding the preview:** run a local WordPress on localhost:8080, then `python3 -I build_site.py <outdir>` (script kept in `docs/tools/`).
- **Editable without code.** Text and images on the homepage are in Appearance > Customize > Alpha website settings. Services, Projects and Insights sections fill automatically from the admin.
- **Requirements:** WordPress 6.4+ (tested on 6.5), PHP 7.4+ (tested on PHP 8.3), MySQL 5.7+ or MariaDB 10.4+.

## Version control

There is no Git repository yet. Connecting a GitHub repository to the project would give full change history and make staging deployment easier.
