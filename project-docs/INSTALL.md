# Installation, staging and migration

Never install on the live site until the staging site is approved and a full backup of the current site exists.

## Requirements

WordPress 6.4 or newer, PHP 7.4 or newer (8.2+ recommended), MySQL 5.7+ or MariaDB 10.4+, HTTPS.

## 1. Staging install

1. Create a staging site, for example `staging.alphasolutions.com.np`, with a fresh WordPress. Protect it with a password (most hosts offer "Password protect directory") and tick **Settings > Reading > Discourage search engines**.
2. **Plugins > Add New > Upload Plugin**: upload `dist/alpha-core.zip` and activate it. Activation automatically creates the Home, About Us, Contact Us and Insights pages, the six services, three projects and four team members, sets the homepage, and turns on "Post name" permalinks.
3. **Appearance > Themes > Add New > Upload Theme**: upload `dist/alpha-theme.zip` and activate it.
4. Visit **Settings > Permalinks** once and click **Save** (refreshes URLs).
5. Fill in **Appearance > Customize > Alpha website settings** and upload the logo.
6. Replace the placeholders listed in `docs/phase-1-content-audit.md`, section 7.
7. Install a backup plugin (UpdraftPlus) and an SMTP plugin (WP Mail SMTP) so inquiry emails are delivered reliably.

## 2. Recommended wp-config.php settings

```php
define( 'DISALLOW_FILE_EDIT', true );   // no code editing from the admin
define( 'WP_POST_REVISIONS', 10 );
define( 'FORCE_SSL_ADMIN', true );
// After self-hosting fonts (see below):
// define( 'ALPHA_SELF_HOST_FONTS', true );
```

## 3. Fonts (before launch)

The theme uses one typeface, Mukta (it covers both English and Devanagari), loaded from Google Fonts at weights 400, 500, 600 and 700. For speed and privacy, download the woff2 files (google-webfonts-helper is convenient) into `wp-content/themes/alpha-theme/assets/fonts/`, add a `fonts.css` with the `@font-face` rules, then enable `ALPHA_SELF_HOST_FONTS`.

## 4. Caching

If a page-cache plugin is used, exclude `/contact/` from caching (the form contains a security token that expires).

## 5. Migration to alphasolutions.com.np

1. Take a **full backup** of the current live site (files + database) and download it. Keep it for at least 90 days.
2. Export the staging site with the backup plugin (or All-in-One WP Migration).
3. During a quiet period, restore it onto the live hosting, replacing staging URLs with `https://alphasolutions.com.np` (the migration plugin does this).
4. Untick **Discourage search engines**.
5. Check the redirects: `/team/`, `/service/...` and `/services/finance-services/` must return 301 to the new pages (the list is in `docs/phase-1-content-audit.md`, section 6).
6. Submit `/wp-sitemap.xml` in Google Search Console and watch the Coverage report for 404s for two weeks; add any missing old URLs to `alpha-core/includes/redirects.php`.
7. Send a test message from the Contact page and confirm it arrives by email and under **Inquiries**.

## 6. Rollback

If anything goes wrong, restore the backup from step 5.1. Nothing on the old site is deleted until the new site has been live and verified.
