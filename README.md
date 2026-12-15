# Hearth: a WordPress block theme for independent restaurants

[![CI](https://github.com/codeROCK-IZZY/hearth-restaurant-theme/actions/workflows/ci.yml/badge.svg)](https://github.com/codeROCK-IZZY/hearth-restaurant-theme/actions/workflows/ci.yml)

A restaurant's site has two jobs: tell people when you're open and let them order. Hearth is a full-site-editing theme built for that. It has a hero with "Order for pickup" and "See the menu", opening hours and the phone number in every footer, and a menu page pattern made with the [Restaurant Menu & Pickup Orders](https://github.com/codeROCK-IZZY/restaurant-menu-orders) plugin (dietary filters, open-now badge, Schema.org markup, a pickup form that can't be overbooked).

It is also small. It loads no web fonts and no theme JavaScript, and its one stylesheet is under 1 KB, printed inline. On the same three pages, Hearth sends **less than half the bytes** of WordPress's default theme (124 KB vs 285 KB). axe finds **no WCAG 2.2 AA violations** in either theme.

| Home | Menu with ordering | Phone |
|---|---|---|
| ![Home page](docs/images/hearth-home-desktop.png) | ![Menu page](docs/images/hearth-menu-desktop.png) | ![Home page on a phone](docs/images/hearth-home-phone.png) |

## Measured against Twenty Twenty-Five

`eval/run.sh` starts WordPress 7.1 and MariaDB in Docker and seeds a restaurant: 11 menu items in 4 sections, a Menu page, an Our story page, a news post and a navigation menu. It then measures both themes in a real browser on the same content. The shared pages use only core blocks and the plugin's blocks, with no theme-specific colour or style names, so neither theme gets content written for it.

| Shared pages (`/menu/`, `/our-story/`, `/truffle-season/`) | Hearth | Twenty Twenty-Five |
|---|---|---|
| axe-core violations, WCAG 2.0 to 2.2 A/AA, at 1280 px and 412 px | **0** | **0** |
| Bytes transferred, three pages together | **124 KB** | 285 KB |
| Requests, three pages together | **18** | 22 |
| Web fonts downloaded per page | **0 KB** | 52.6 KB |
| PHP notices or warnings, all templates (404, search, archive, single, page) | 0 | 0 |

Per-page numbers are in [eval/reports/comparison.md](eval/reports/comparison.md). The JavaScript on both themes (23 to 25 KB) is WordPress core's: the navigation block's mobile menu and the menu plugin's filters.

**Timing is not a result here.** The script also records server response time (TTFB), first paint and largest paint: the median of 9 loads on an emulated phone (150 ms round trip, 1.6 Mbps, CPU slowed 4x), after 3 warm-up loads so the theme measured first does not pay for cold caches. On this laptop, with WordPress in Docker Desktop, server response time alone differed between the themes by up to 400 ms, in both directions depending on the page, and the same page's largest paint moved by more than a second between runs. Those swings are bigger than anything the theme controls, so this README claims weight and request counts, and not speed. Those are stable: across the last four runs Hearth's total stayed at 124 KB and 18 requests, and Twenty Twenty-Five's ranged from 285 to 289 KB and 22 to 23 requests. 160 KB less over a slow connection should show up on real hosting, but that has not been measured.

The comparison also found and fixed three problems in Hearth before release:

* The phone link in the footer was cobalt on near-black, 1.9:1. It is now mustard, 9.5:1.
* The theme stylesheet was a separate render-blocking request. It is now registered with a `path`, so WordPress prints it inline.
* The home page hero sat inside the content column. `front-page.html` now lets post content run full width.

## Colour contrast in every palette

A style variation swaps the palette, so a colour pair that passes in one palette can fail in another. `tests/contrast.cjs` lists every text and background pair the templates and patterns use: body text, links, the header band, the hero, buttons, the footer and the quote sign. It checks each pair against WCAG AA in the default palette and in every file in `styles/`. CI fails if any pair is below 4.5:1 (3:1 for large text and focus outlines).

This check removed a "Night" variation. Its inverted palette made the header text 1.07:1 on its background, and the footer headings 1.46:1. A dark mode needs separate colour roles for "text on a dark band" and "page text", and the templates don't have those yet. The Garden variation's leaf green was darkened slightly so its hero kicker passes (5.2:1).

## What's in the theme

```
theme.json            palette, slab and system font stacks, fluid type, spacing scale, element styles
templates/            index, front-page, page, page-no-title, single, 404
parts/                header (site title + navigation), footer (hours, address, phone)
patterns/             home, hero, story, hours-location, menu-page
styles/garden.json    second palette
assets/css/theme.css  the few rules theme.json cannot express (under 1 KB, inlined)
functions.php         enqueues that stylesheet, registers the "Enamel sign" quote style
```

The fonts are system stacks: Rockwell where it exists (Windows, macOS), then Roboto Slab, DejaVu Serif and Georgia. The type looks slightly different on each platform, and in return there is no font download or layout shift.

## Running it

```
# Theme only: copy or symlink this folder into wp-content/themes/hearth and activate it.

# The comparison (Docker and Node 20+):
cd eval && npm install && npx playwright-core install chromium
git clone https://github.com/codeROCK-IZZY/restaurant-menu-orders ../../restaurant-menu-orders
bash run.sh                 # writes eval/reports/ and docs/images/

node tests/contrast.cjs     # colour pairs, every palette
composer install && vendor/bin/phpcs
```

CI runs WordPress coding standards, PHP 8.1 syntax, theme.json schema version, block markup balance and the contrast check. It then runs the full comparison on WordPress 6.6 (the oldest version Hearth supports, the first with theme.json version 3) and on the latest release. A Hearth page with any axe violation fails the build.

## Limitations

* axe-core finds only part of what an accessibility audit would. Keyboard order, screen reader wording and 200% zoom have not been tested by hand.
* The seeded site has no photos. A restaurant site with large food photography will be dominated by image weight whatever the theme, and Hearth does nothing special for images beyond core's lazy loading.
* Opening hours in the footer are pattern text. The owner edits them in the Site Editor; they are not read from the plugin's hours settings, so the two can disagree.
* There is no dark mode (see above).

## License

GPL-2.0-or-later, like WordPress.
