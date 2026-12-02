# Nocturne Press

A dark-first Full Site Editing (FSE) WordPress magazine and portfolio block theme evolved from the DubstrapX7 lineage. Crafted for design journals, photography magazines, and creative studios with high-contrast editorial typography, three style variations, a Tailwind token bridge, and zero external dependencies.

## Features

- **Full Site Editing (`theme.json` v3):** 9 templates (`front-page`, `home`, `index`, `single`, `page`, `page-portfolio`, `archive`, `search`, `404`) and 2 reusable template parts (`header`, `footer`).
- **3 Built-in Style Variations:**
  - **Nocturne Obsidian** (default dark editorial)
  - **Alabaster Edition** (warm light magazine)
  - **Monochrome Studio** (high-contrast B&W photography)
- **7 Translatable Block Patterns:** Magazine Lead Story Hero, Editorial 3-Column Grid, Visual Portfolio Showcase, Editorial Pull-Quote Manifesto Banner, Studio Colophon CTA, plus hidden 404 and empty-state patterns.
- **Zero External Dependencies:** Curated system editorial serif/sans/mono stacks, local compiled CSS (`assets/css/theme.css`), and deferred Vanilla ES6+ JS (`assets/js/theme.js` — reading progress bar & accessible back-to-top).
- **WordPress.org Ready:** 100% GPLv2+, zero plugin territory, full escaping & i18n (`nocturne-press`), WCAG 2.1 AA+ contrast, and Theme Unit Test resilience.

## Development

```bash
npm install
npm run dev   # watch Tailwind utilities bridged to theme.json tokens
npm run build # compile minified assets/css/theme.css
```

## License

GNU General Public License v2 or later — see `readme.txt` for full license and third-party declarations.
