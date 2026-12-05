# WebAgency Theme: Progress

- Repo: https://github.com/mosin-shaikh01/Stt
- Local: http://localhost/stt
- Theme path: `C:\xampp\htdocs\stt\wp-content\themes\webagency` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\stt\design\` contains `STT-logo.jpg`, `Switch To Techs New logo.jpg` and `fav-logo.jpg`

## Current status
- **Current phase:** 2, Layout shell and motion engine. **State:** not started
- **Last session:** 2026-12-06. Phase 1 done: vector logo, favicon, tokens/base/components CSS, self-hosted fonts, styleguide template.

## Next steps (start here)
- [ ] Phase 2: `header.php` + `footer.php`. Use `webagency_site_logo()` and `webagency_button()` from `inc/template-tags.php`, and add `has-grain` to `body_class`. Then switch `index.php` and the styleguide template to `get_header()` / `get_footer()`.
- [ ] Phase 2: create `layout.css` (header, menu, footer). The container, section, stack, cluster and grid primitives already live in `base.css`.
- [ ] Phase 2: vendor GSAP/Lenis and write `motion.js`. Hooks already styled: `[data-magnetic]`, `.card` spotlight via `--mx`/`--my`, `.marquee--animate`, `.glow--float`, `data-count` on `.stat__value`.
- [ ] To preview Phase 1: activate the theme, create a draft page with the **Styleguide** template, then view it.

## Session rules (every phase)
1. Read this file first, then run `git pull`.
2. Do **only** the current phase.
3. At the end: run `php -l` on changed PHP files, check the site loads, update this file (status, checkboxes, decisions, next steps), commit and `git push`.
4. Run PHP with `C:\xampp\php\php.exe`.

## Phases
- [x] **Phase 0: Repo and scaffolding**
  - [x] git init, first commit, remote `origin` → main, push
  - [x] `.gitignore`, `.gitattributes` (LF), README, progress.md
  - [x] `style.css` header, `functions.php` (loads `/inc`), `inc/setup.php`, `inc/enqueue.php`, placeholder `index.php`
  - [x] `C:\xampp\htdocs\stt\CLAUDE.md` points new sessions to this file
  - [ ] Activate the theme in wp-admin (the user does this in Appearance → Themes)
- [x] **Phase 1: Design system**
  - [x] Logo: `assets/img/logo-dark.svg` (for black), `logo.svg` (original colours), `mark.svg` (knob + globe); `favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site-icon-512.png`
  - [x] `tokens.css`: colours, fluid type scale, spacing, radii, shadows/glows, easing, durations, z-index
  - [x] `base.css`: @font-face, reset, typography, prose, text-gradient/outline, grain (`.has-grain`), focus, skip link, layout primitives, WP core classes
  - [x] `components.css`: buttons (primary/gradient/outline/ghost/circle, sizes, rolling label, `.btn-orb`), eyebrow, tags, section heading (default/center/split), cards (service/glow/media/flat), stat, quote card, form fields, checks, notices, glows, bg-grid, divider, logo, marquee
  - [x] Self-hosted fonts in `assets/fonts/` (Syne + Inter variable woff2, latin subset, OFL licences included)
  - [x] `page-templates/template-styleguide.php` preview page
  - [x] `inc/template-tags.php`: `webagency_icon()`, `webagency_button()`, `webagency_site_logo()`, `webagency_logo_url()`
  - [x] `inc/enqueue.php`: font preload, plus a fallback favicon when no Site Icon is set
- [ ] **Phase 2: Layout shell and motion engine**
  - [ ] `header.php` (logo, primary menu, CTA, full-screen mobile menu), `footer.php` (big CTA, widgets, socials, back-to-top)
  - [ ] `inc/widgets.php`, `inc/walker-nav.php`
  - [ ] Vendor GSAP, ScrollTrigger, SplitText, Flip and Lenis into `assets/vendor/`
  - [ ] `assets/js/motion.js`: Lenis↔ScrollTrigger sync, preloader, page transitions, cursor, magnetic buttons, `data-reveal` / `data-split` / `data-speed` / `data-count`, reduced motion
  - [ ] `assets/js/main.js`: nav toggle, header hide/show
- [ ] **Phase 3: Content model**
  - [ ] `inc/post-types.php`: `service` (/services/), `portfolio` (/work/) + `portfolio_category`, `testimonial`, `team_member`
  - [ ] ACF field groups in `acf-json/`, plus `inc/acf.php` and `inc/acf-helpers.php` (`webagency_field()` fallback)
  - [ ] `inc/customizer.php` (contact, social, CTA), `inc/admin-notices.php` (ACF missing)
  - [ ] Demo content locally
- [ ] **Phase 4: Home page**: hero, marquee, services, work (pinned horizontal), process, stats, testimonials, CTA, latest posts
- [ ] **Phase 5: Services and Portfolio**: archives, singles, Flip filter, case-study layout
- [ ] **Phase 6: Blog**: index/archive/search/single, comments, sidebar, pagination, 404
- [ ] **Phase 7: About/Team and Contact**: templates plus AJAX contact form (`inc/contact-form.php`)
- [ ] **Phase 8: QA and release**: debug log, Theme Check, Lighthouse, accessibility/keyboard, reduced motion, ACF-off test, screenshot, `.pot`, tag v1.0.0

## Design direction
- **Theme:** full black. Background `#000`, surfaces `#0a0a0a` / `#111` / `#1a1a1a`, borders `rgba(255,255,255,.08)`, text `#fff` / `#a1a1a1`.
- **Brand gradient from the logo** (sampled in Phase 1): text runs `#10B8CC` → `#3D7FDC` → `#7038E5`; the globe runs `#A394F2` → `#3E7FC6`; the toggle is `#213443`. Tokens: `--c-cyan #14C2CF`, `--c-blue #3B82F6`, `--c-violet #7C3AED`, with brighter `-400` variants for text on black.
- **Reference:** thewebalchemist.co.uk, used for inspiration only, not copied. Near-black background, glow accents, Lenis smooth scroll, 4-up service cards, a pill CTA in every section, a big closing CTA band.
- **Type:** **Syne** (700/800) for display and headings, **Inter** for body text. Both are self-hosted variable fonts. The logo itself is set in Montserrat ~650 with a custom three-bar E.
- **Motion:** smooth and purposeful. Must respect `prefers-reduced-motion`, and all content must be visible without JS.

## Decisions log
- 2026-12-06: classic theme, slug/text domain `webagency`. The repo is the theme folder only.
- 2026-12-06: ACF **free** (Pro unconfirmed). Use numbered fields instead of repeaters, native galleries, and the Customizer for global settings.
- 2026-12-06: vanilla CSS/JS with no build step. Libraries are vendored locally.
- 2026-12-06: motion stack is GSAP 3 (ScrollTrigger, SplitText, Flip) + Lenis.
- 2026-12-06: the frontend-design and motion skills are not installed, so their principles are applied manually.
- 2026-12-06: brand is **Switch To Techs**. The accent is the logo's cyan→blue→violet gradient.
- 2026-12-06: logo rebuilt as true vector SVG (Montserrat 650 outlines fitted to the JPG's letter boxes, custom E, globe redrawn as strokes) instead of a traced PNG. It stays crisp at any size. The dark variant has a lighter pill stroke and brighter gradient so it reads on black.
- 2026-12-06: display font is **Syne**. It's distinctive and wide-set, which echoes the logo's geometric caps, and it reads better in long headlines than Unbounded.
- 2026-12-06: buttons go through `webagency_button()` so the rolling-label markup (`.btn__label > .btn__text[data-text]`) stays consistent.
- 2026-12-06: the styleguide template is standalone (own `<head>`) until Phase 2 adds header/footer.

## Known issues / TODO
- Phase 1 visuals were checked by rendering the styleguide through a read-only WP bootstrap (theme switched via filters only, no DB writes) at 1440px and 390px. Re-check in a real browser once the theme is active.
- Theme not activated yet. The auto-mode classifier blocked direct database access, so activate it manually in wp-admin.
- XAMPP has no mail server. The contact form (Phase 7) needs WP Mail SMTP or Mailpit for local testing.

## How to resume
1. Open Claude Code in `C:\xampp\htdocs\stt` (the root `CLAUDE.md` points here) or in this theme folder.
2. Read this file, then run `git pull`.
3. Start with the first unchecked item under **Next steps**.
