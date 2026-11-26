# Cornerstone: a fully customizable church WordPress theme

`wp-content/themes/cornerstone` is a classic WordPress theme. Nothing about a specific site is hardcoded in it: no name, wording, times, addresses, links, people or images.

Every visible piece of content lives in the WordPress database and is edited in WordPress itself:

| What | Where it's edited |
|---|---|
| Logo, site title, tagline, favicon | **Appearance → Customize → Site Identity** |
| Colours (15 tokens), fonts (20 + any Google Font), sizes, corner radius, button shape, layouts | **Customize → Theme: Brand & Design** |
| Address, phone, email, map, office hours | **Customize → Theme: Brand & Design → Contact Details** |
| Header layout, sticky/transparent header, header button, announcement bar | **Customize → Theme: Header** |
| Home page: 17 sections, drag-to-reorder, each can be turned on or off | **Customize → Theme: Front Page Sections** |
| Sermons, events, ministries, staff: rename, change URL slug, change listing headings, or disable | **Customize → Theme: Content Types** |
| Footer text, widget columns, copyright line (`{year}`, `{site}`), social links | **Customize → Theme: Footer** |
| **Every interface word** ("Menu", "Search", "Read more", "Watch", "Register", the 404 text…) | **Customize → Theme: Interface Text** |
| Menus (primary and footer) | **Appearance → Menus** |
| Footer widget columns and sidebar | **Appearance → Widgets** |
| Pages and posts | Block editor, using your colours and fonts |
| Back up or move all settings | **Appearance → Theme Settings** (JSON export/import) |

## Front-page sections

Hero (image or video background, overlay, up to 3 buttons) · Gathering/service times · Welcome (text + image) · Feature cards · Featured video/livestream (any oEmbed or embed code) · Latest sermons · Upcoming events · Ministries · Staff · Latest blog posts · Giving (buttons and/or your provider's embed) · Call-to-action banner · Front page editor content · 3 × "embedded page" (build anything in the block editor, then drop it in) · Contact & map.

Each section has its own label, heading, intro, background (page/alt/dark/primary/accent/image), alignment, spacing and anchor ID, so menu items can link to `#anchor`. A section with no content is skipped automatically, so a fresh install shows only your site title and nothing else.

## Content types

| Type | Detail fields |
|---|---|
| **Sermons** (+ Series taxonomy) | speaker, scripture, video URL (oEmbed), audio MP3, notes PDF |
| **Events** | start/end date, free-text time, recurrence note, location, address, registration link and label. The listing shows upcoming events, with a past-events tab |
| **Ministries** | tagline, contact name and email, optional external link |
| **Staff** | role, email, phone. Ordered by "Order" |

## About the defaults

* **Content defaults are empty.** If you leave a heading blank, it is not printed.
* **Design defaults** (a neutral navy/gold palette, Playfair Display + Source Sans 3) are only starting values. Change them in the Customizer.
* **Interface labels** have generic, translatable fallbacks such as "Search" and "Menu", so the site works before you configure it. Each one is shown as a placeholder in *Theme: Interface Text* and can be replaced. Enter a single space to hide a label.
* Developers can filter anything: `ctc_schema`, `ctc_text_defaults`, `ctc_front_sections`, `ctc_font_choices`, `ctc_icons`, `ctc_mod`, `ctc_text`.

## Install

1. Copy `wp-content/themes/cornerstone` into your site's `wp-content/themes/`, or zip that folder and upload it under **Appearance → Themes → Add New → Upload**.
2. Activate it. Permalinks are refreshed automatically.
3. Open **Appearance → Customize** and work through the *Theme:* panels.

Requires WordPress 6.3+ and PHP 7.4+.

## Code map

```
inc/schema.php          one declarative map of every setting (drives Customizer, sanitising, export)
inc/defaults.php        generic interface-label fallbacks
inc/customizer.php      builds the Customizer from the schema
inc/customizer-controls.php + assets/js/customizer-controls.js   repeater & sortable controls
inc/post-types.php      sermons, series, events, ministries, staff
inc/meta-boxes.php      detail fields for those types
inc/dynamic-css.php     CSS variables from colour/typography/layout settings
inc/template-tags.php   rendering helpers
template-parts/sections one template per front-page section
```
