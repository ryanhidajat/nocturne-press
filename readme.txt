=== Nocturne Press ===
Contributors: dewitech
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A dark-first Full Site Editing (FSE) magazine and portfolio block theme crafted for design journals, photography publications, and creative studios.

== Description ==

Nocturne Press is a modern WordPress Block Theme built on the DubstrapX7 dark-mode design lineage and engineered for Full Site Editing (`theme.json` v3). It pairs expressive editorial serif headlines with crisp system typography, generous breathing room, and high-contrast visual framing for both magazine stories and portfolio case studies.

**Key Features:**
* **Full Site Editing (FSE):** Built with `theme.json` v3, modular templates (`front-page`, `home`, `single`, `page`, `page-portfolio`, `archive`, `search`, `404`), and reusable `header` and `footer` template parts.
* **Three Built-in Style Variations:** Nocturne Obsidian (default dark), Alabaster Edition (warm light magazine), and Monochrome Studio (high-contrast B&W photography).
* **Magazine & Portfolio Patterns:** Ready-to-insert editorial lead hero, 3-column magazine grid, visual portfolio showcase, manifesto pull-quote banner, and studio colophon CTA.
* **Zero External Dependencies:** 100% local CSS and deferred Vanilla ES6+ JavaScript — no Google Fonts CDN, no jQuery bloat, and no third-party tracking.
* **Accessible & Theme Unit Test Ready:** Semantic HTML5 landmarks, visible keyboard `:focus-visible` states, WCAG 2.1 AA+ color contrast across all style variations, and resilient typography/media handling.

== Installation ==

1. In your WordPress admin panel, go to **Appearance > Themes** and click **Add New**.
2. Click **Upload Theme**, select `nocturne-press.zip`, and click **Install Now**.
3. Click **Activate** to start using Nocturne Press.
4. Open **Appearance > Editor** to customize templates, switch style variations, or insert Nocturne Magazine & Portfolio patterns.

== Frequently Asked Questions ==

= Does Nocturne Press load external fonts or scripts? =
No. Nocturne Press uses curated system editorial serif, sans-serif, and monospace font stacks along with local compiled CSS and deferred Vanilla JS for fast Core Web Vitals and full privacy compliance.

= How do I switch between dark and light editorial modes? =
Go to **Appearance > Editor > Styles** and choose between the default **Nocturne Obsidian**, **Alabaster Edition** (light), or **Monochrome Studio** (B&W).

= How do I build a Portfolio page? =
Create a new page, assign the **Portfolio Showcase** page template in the Page sidebar, and insert or customize the **Nocturne Portfolio** block patterns.

== Changelog ==

= 1.0.0 =
* Initial public release of Nocturne Press.
* Added `theme.json` v3 global design tokens and 2 additional style variations (Alabaster Edition, Monochrome Studio).
* Added 9 FSE templates, 2 template parts, and 7 translatable block patterns for Magazine and Portfolio workflows.
* Added Tailwind token-bridge stylesheet (`assets/css/theme.css`) and deferred reading-progress Vanilla JS (`assets/js/theme.js`).

== Copyright ==

Nocturne Press WordPress Theme, Copyright 2026 Dewitech.
Nocturne Press is distributed under the terms of the GNU GPLv2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Third-Party Resources ==

Nocturne Press bundles no third-party fonts, images, or external JavaScript libraries.
* Screenshot (`screenshot.png`) is an original vector-rendered preview created specifically for Nocturne Press, licensed under GPLv2 or later.
* Build configuration (`tailwind.config.js`, `assets/src/input.css`) uses Tailwind CSS (MIT License, https://tailwindcss.com) during development only; compiled CSS is bundled in `assets/css/theme.css`.
