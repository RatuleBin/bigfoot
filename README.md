# Bigfoot BDS WordPress Theme

A classic WordPress theme converted from the current Bigfoot BDS site content. It keeps the six public sections in one responsive landing page, replaces the duplicate text logo with a text-free forest/footprint mark, and includes a custom 12-second motion graphic built from the published team locations, values, and working process.

## Install

1. Upload `bigfoot-bds-wordpress-theme.zip` in **Appearance → Themes → Add New → Upload Theme**. You can also copy this repository into `wp-content/themes/bigfoot-bds/`.
2. Activate **Bigfoot BDS**.
3. Set a static homepage in **Settings → Reading** if your installation already has other pages. The theme's `front-page.php` renders the complete landing page on the front page.
4. Create and assign a menu under **Appearance → Menus → Manage Locations → Primary navigation**. If no menu is assigned, the theme provides section links automatically.
5. Update the phone, contact email, and booking URL in **Appearance → Customize → Bigfoot contact details**. The WordPress site icon can be set under **Appearance → Customize → Site Identity**.

The homepage content is authored in `front-page.php`; use the WordPress editor for standard pages and posts. The static prototype remains available at `index.html` for a no-WordPress preview.

## Contact forms

The partner and website-review forms submit through WordPress and use `wp_mail()` to send messages to the configured contact email. The handler includes nonce verification, server-side validation and sanitization, and a honeypot field. Configure a working mail transport (often an SMTP plugin) on the WordPress host before launch; no form data is stored by this theme.

## Theme files

- `style.css` — WordPress theme metadata.
- `functions.php` — theme supports, asset enqueueing, Customizer controls, navigation, and form processing.
- `header.php`, `footer.php`, `front-page.php` — site shell and landing page.
- `index.php`, `page.php` — standard WordPress content fallbacks.
- `styles.css`, `main.js` — responsive styles and interactions. Typography is self-hosted: the humanist Source Sans 3 family for interface/body text, paired with Newsreader for editorial headings.
- `assets/` — bundled logo, font, video, and poster assets. License notes are in `ASSETS_LICENSE.md`.
- `CONTENT_AUDIT.md` — content checklist retained from the design build.

## Local static preview

To preview the original static prototype without a WordPress installation:

```bash
python3 -m http.server 4173 --bind 0.0.0.0
```

Then open `/` in a browser. The theme itself requires a WordPress 6.0+ installation and PHP 7.4+.
