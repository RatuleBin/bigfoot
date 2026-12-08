# Bigfoot BDS — Design 1 reference build

A responsive, single-page implementation of the user-selected pasted reference. The layout uses a compact utility bar and navigation, a muted forest-video opener, a sector ticker, editorial sections, a flat seven-service list, the Indigenous-partnership feature, two intake/contact forms, an experience section, four working steps, the YouTube archive, FAQs, and a complete contact/footer area.

## Preview

Open `index.html` in a browser, or run a local server from this folder:

```bash
python3 -m http.server 4173 --bind 0.0.0.0
```

## Project files

- `index.html` — semantic page content and all locally rendered archive cards.
- `styles.css` — responsive styles, locally hosted Archivo type, motion preferences and mobile layout.
- `main.js` — mobile navigation, motion toggle, click-to-play local footage and YouTube embeds, form mail drafts, and current-year footer.
- `assets/bigfoot-original-logo.png` — source logo; `assets/bigfoot-logo-web.png` is a smaller web copy used by the page.
- `assets/media/` — Mixkit Free License video clips and local poster images used for the forest hero, construction footage and excavation footage.
- `assets/videos/` — local thumbnails for Bigfoot BDS YouTube videos.
- `assets/fonts/archivo-latin.woff2` and `ARCHIVO-OFL.txt` — self-hosted Archivo font and SIL Open Font License.
- `CONTENT_AUDIT.md` — page-by-page source-content checklist.
- `ASSETS_LICENSE.md` — media/font/logo source and license notes.

## Reference behavior

- The forest background is muted and has an in-page play/pause control. It starts automatically only on larger screens when reduced motion is not requested. On mobile and for reduced-motion visitors, it starts as a still poster and can be played manually.
- The sector ticker stops for reduced-motion preferences.
- The site-walk and excavation Mixkit clips are muted and do not load until a visitor selects Play.
- Bigfoot YouTube players use `youtube-nocookie.com` and are inserted only after a visitor activates a local poster. Without JavaScript, poster links still lead to the original YouTube videos.
- Both forms keep the reference fields and open an email draft to `steve@bigfootbds.com`; this static concept does not send or store form data. Connect a production form handler before launch.
- No remote fonts, CSS, scripts, or stock images are required for the page preview. The YouTube iframe connects externally only after an explicit play action; contact/calendar/map links also leave the page.

## Brand and copy

The palette follows the current Bigfoot logo: forest `#204C39`, green `#295F48`, leaf `#859F3D`, and gold `#F7DC78`. The copy was checked against Bigfoot BDS’s six canonical public pages on 8 December 2026. See the audit for what is carried over and where repeated shared text is consolidated.

This is an independent redesign concept, not the official Bigfoot BDS website.
