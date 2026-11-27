# Cornerstone: an editable block theme for Christ the Cornerstone

This repository contains:

| Folder | What it is |
|---|---|
| `wp-content/themes/cornerstone/` | **The theme.** A WordPress block theme in the editorial style of christthecornerstonecommunity.org: Newsreader + Archivo type, parchment, ink and rust. **It contains no church-specific text.** |
| `wp-content/plugins/ctc-starter-content/` | **Optional one-time importer.** It recreates the current site's pages, wording, menus, header, footer, logo and photos as normal editable content. Run it once, then delete it. |
| `dev/` | Build tooling for maintainers (see below). Not needed on the live site. |

## Everything is a section you can edit

Every page is built from **sections** (block patterns). In the page editor, click **+ → Patterns → Cornerstone: Sections** and insert any of these, as often as you like and in any order:

| Section | Looks like |
|---|---|
| Hero with dates | Dark photo banner, large headline with an emphasised word, intro, the next gatherings, two buttons |
| Scripture or quote | Reference in a narrow column beside a large quotation with a highlighted phrase |
| Three pillars | Three numbered columns (I, II, III) with an icon, title and text, separated by hairlines |
| Page header | Small label, big title, intro paragraph |
| Three facts | Three labelled answers side by side ("When / What to expect / Children") |
| Calendar | Title, a "regular gatherings" note and the live list of upcoming events |
| Giving | Heading and explanation beside a framed box of amount buttons and give-once / give-monthly links |
| Contact | Introduction and contact rows beside a working contact form |
| Members area | List of member resources beside a sign-in box |
| Text beside image, Text section, Full-width image, Dark statement band, Button row | General-purpose layouts |

Once a section is inserted, every word, link, image, colour and spacing value in it can be edited. You can delete, duplicate or move it up and down, or add any other WordPress block inside it. You can also save your own sections as reusable patterns.

* **Header and footer:** edit them in **Appearance → Editor → Patterns → Header / Footer**. The logo, title, menus, statement text and bottom line are all ordinary blocks.
* **Menus:** **Appearance → Editor → Navigation**. To make a menu item look like the dark "Members" button, choose the *Button* style for that item.
* **Colours and fonts:** **Appearance → Editor → Styles**. They change site-wide.
* **Events:** use the **Events** menu in the admin. The **Upcoming Events** block shows them either as rows (for the calendar) or as date facts (for the hero). Visitors see upcoming events by default, and past events are at `/events/?past=1`. You can turn events off or rename them under **Appearance → Theme Options**.
* **Contact form:** the **Contact Form** block emails messages to the address set in its sidebar, or to the site admin if left empty. All of its labels are editable.

The theme's only built-in wording is generic, translatable placeholder text inside the section patterns ("Heading", "Button text"…), which you replace when you insert a section, plus default form labels ("Name", "Email") that you can override.

## Install

1. Upload `wp-content/themes/cornerstone` to the site's `wp-content/themes/` folder and activate **Cornerstone**.
2. Under **Settings → Permalinks**, choose "Post name" and save.
3. *(Optional, to start from the current site.)* Upload `wp-content/plugins/ctc-starter-content`, activate it, open **Tools → Import Starter Content**, click **Import**, then deactivate and delete the plugin.

Requires WordPress 6.6+ and PHP 7.4+. The fonts are bundled, so nothing loads from Google.

### What the importer creates

* **Pages:** Home (hero, scripture, the three pillars) and New Here, both with the current site's wording. It also creates Calendar, Donations, Contact and Members. Those four don't exist on the live site yet, so they use the section designs with placeholder text for you to fill in.
* **Other content:** the main menu (Home, Members, New Here), the footer menu (New Here, Calendar, Donations, Contact), the header and footer, the logo, the header photo, the three icons, the site title and tagline, and the two upcoming "CTC Gathering" events.
* **What it leaves alone:** existing pages with the same address. It doesn't recreate the old "Sample Page".

## For maintainers: rebuilding patterns

Section sources live in `dev/src/` as block markup. `{{text}}` marks translatable placeholder text, and `{{IMG:file}}` marks a bundled image. `dev/build.sh` runs every block through WordPress's own parser (via Playwright) so the generated files always pass the editor's validation. It then writes `patterns/*.php`, `templates/`, `parts/` and the importer's content:

```
dev/build.sh http://localhost:8080 admin password   # any local WP with Cornerstone active
```
