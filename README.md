# Altitude

An animated concept site for a fictional mountain expedition studio, built as a **custom WordPress theme**.

**Live demo:** https://ivezagod.github.io/altitude/

The demo is a static export of the WordPress site (GitHub Pages cannot run PHP). The theme itself is in [`theme/altitude`](theme/altitude).

## What it demonstrates

| Area | Where to look |
|---|---|
| **WordPress** | Custom post type with meta fields and a secured meta box, Customizer settings, menu location, template hierarchy, starter content on activation |
| **PHP** | [`inc/`](theme/altitude/inc), one file per concern, every function documented, all output escaped |
| **HTML** | Semantic landmarks, skip link, labelled navigation, content readable without JavaScript |
| **CSS** | Custom properties, grid, `clamp()` fluid type, `clip-path` reveals, `position: sticky`, no framework |
| **JavaScript** | One dependency-free file: IntersectionObserver, a single `requestAnimationFrame` loop, canvas |
| **Responsive** | Fluid from 360 px up; the sideways-scrolling section becomes a swipe carousel on touch screens |
| **Documentation** | This file, [HOW-IT-WORKS.md](HOW-IT-WORKS.md), [CHANGELOG.md](CHANGELOG.md), and docblocks throughout |

## Repository layout

```
theme/altitude/        The WordPress theme
  functions.php        Loads the files in inc/
  inc/
    setup.php          Theme supports, image sizes, menu location
    enqueue.php        Stylesheet, deferred script, font preload
    expeditions.php    "Expedition" post type, fields, meta box, starter content
    customizer.php     Editable home page text
    template-tags.php  Helpers used by templates
  front-page.php       Home page
  single-expedition.php  One expedition
  template-parts/      Reusable card markup
  assets/              CSS for the editor, JavaScript, fonts, images
bin/export-static.py   Turns the running site into the static demo
docs/                  The static demo served by GitHub Pages (generated, do not edit)
```

## Running it locally

Requirements: WordPress 6.3 or newer, PHP 7.4 or newer.

1. Copy `theme/altitude` into `wp-content/themes/` of any WordPress install ([Local](https://localwp.com) is the quickest way to get one).
2. Activate **Altitude** under *Appearance → Themes*. Five starter expeditions are created the first time.
3. Check *Settings → Permalinks* is not set to "Plain", so `/expeditions/…` URLs work.

## Editing content

| To change | Go to |
|---|---|
| An expedition's title, text, photo or facts | *Expeditions* in the admin menu |
| The order of the cards | *Order* field in the expedition's *Page Attributes* panel (lowest first) |
| Headline, intro, manifesto, contact email | *Appearance → Customize → Altitude home page* |
| Header links | *Appearance → Menus*, assign a menu to **Primary menu** |
| Hero, gallery and background photos | Replace the files in `assets/img` (names listed in `assets/img/README.txt`) |

An expedition with no featured image falls back to a bundled photo, and a slot with no photo at all shows generated SVG artwork, so the layout never breaks.

## Updating the live demo

With the WordPress site running:

```bash
python3 bin/export-static.py --site http://localhost:10003 --theme theme/altitude --out docs
git add -A && git commit -m "Update demo" && git push
```

The script needs only the Python standard library. It fetches the home page and each expedition, rewrites URLs to relative paths, and copies the theme's assets.

## Decisions and trade-offs

- **Classic theme, not a block theme.** The page is a fixed, heavily animated design where markup and script are tightly coupled; PHP templates keep that under version control. `theme.json` is still included so the block editor offers the theme's colours and fonts when writing an expedition.
- **No animation library.** Everything scroll-driven runs in one `requestAnimationFrame` loop that only writes `transform` and `opacity`, which keeps the page smooth without shipping a dependency.
- **Progressive enhancement.** Content is hidden for reveal animations only when a `.js` class is present, and `prefers-reduced-motion` switches the motion off.
- **Design text stays in the template.** The approach steps, stats and gallery captions are part of the layout, so they live in `front-page.php` (translation-ready) instead of adding more settings than an editor needs.

## Known limitations

- The contact button is a `mailto:` link; there is no form handling.
- Gallery photos are theme files, not Media Library items.
- The static demo has to be re-exported by hand after content changes.

## Credits

Fonts: Manrope and Platypi (SIL Open Font License). Photos: [Unsplash](https://unsplash.com) (Unsplash License). The company, routes and figures are fictional.
