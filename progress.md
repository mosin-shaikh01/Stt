# WebAgency Theme: Progress

- Repo: https://github.com/mosin-shaikh01/Stt
- Local: http://localhost/stt
- Theme path: `C:\xampp\htdocs\stt\wp-content\themes\webagency` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\stt\design\` contains `STT-logo.jpg`, `Switch To Techs New logo.jpg` and `fav-logo.jpg`

## Current status
- **Current phase:** 4, Home page. **State:** not started
- **Last session:** 2026-12-06. Phase 3 done: CPTs + taxonomy, ACF Local JSON field groups, field helpers with ACF-off fallback, Customizer (contact + CTA), ACF-missing notice, demo content and menus.

## Next steps (start here)
- [ ] Phase 4: `front-page.php` (the demo "Home" page is already the static front page; "Blog" is the posts page) assembling `template-parts/home/{hero,marquee,services,work,process,stats,testimonials,cta,latest-posts}.php`, plus `assets/css/sections.css`.
- [ ] Phase 4: services section = `service` posts by `menu_order` with `service_icon` + excerpt; work section = `portfolio` with `project_featured` (3 demo projects are featured), pinned horizontal scroll; testimonials = `testimonial` posts by `menu_order`; process can reuse the four `service_step_*` labels or its own copy.
- [ ] Phase 4: per-section on/off toggles. ACF free has no options page, so use a field group on the front page (location: page type == front page) or Customizer checkboxes; decide and log it.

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
  - [x] Activate the theme in wp-admin (done by the user, 2026-12-06)
- [x] **Phase 1: Design system**
  - [x] Logo: `assets/img/logo-dark.svg` (for black), `logo.svg` (original colours), `mark.svg` (knob + globe); `favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site-icon-512.png`
  - [x] `tokens.css`: colours, fluid type scale, spacing, radii, shadows/glows, easing, durations, z-index
  - [x] `base.css`: @font-face, reset, typography, prose, text-gradient/outline, grain (`.has-grain`), focus, skip link, layout primitives, WP core classes
  - [x] `components.css`: buttons (primary/gradient/outline/ghost/circle, sizes, rolling label, `.btn-orb`), eyebrow, tags, section heading (default/center/split), cards (service/glow/media/flat), stat, quote card, form fields, checks, notices, glows, bg-grid, divider, logo, marquee
  - [x] Self-hosted fonts in `assets/fonts/` (Syne + Inter variable woff2, latin subset, OFL licences included)
  - [x] `page-templates/template-styleguide.php` preview page
  - [x] `inc/template-tags.php`: `webagency_icon()`, `webagency_button()`, `webagency_site_logo()`, `webagency_logo_url()`
  - [x] `inc/enqueue.php`: font preload, plus a fallback favicon when no Site Icon is set
- [x] **Phase 2: Layout shell and motion engine**
  - [x] `header.php` (logo, pill primary nav with dropdowns, magnetic CTA, full-screen menu with numbered links, contact, socials), `footer.php` (CTA band with magnetic orb, brand + 3 widget columns with defaults, fitted wordmark, bottom bar, back-to-top, page-transition overlay)
  - [x] `inc/widgets.php` (`sidebar-1`, `footer-1..3`), `inc/walker-nav.php` (`WebAgency_Walker_Nav`, `webagency_nav_menu()`, page-list fallback, social icons by domain)
  - [x] `assets/vendor/`: GSAP 3.15.1 (gsap, ScrollTrigger, SplitText, Flip) and Lenis 1.3.30, versions/licences in `assets/vendor/README.md`
  - [x] `assets/js/motion.js`: Lenis↔ScrollTrigger sync, preloader, page transitions, cursor, magnetic, card spotlight, `data-reveal` / `data-split` / `data-speed` / `data-count`, marquee speeds up with scroll, reduced motion
  - [x] `assets/js/main.js`: menu toggle (focus trap, Esc, focus return), dropdowns, header hide/show, `[data-fit-text]`
  - [x] `layout.css` (header, menus, footer) and `motion.css` (reveal start states, preloader, transition, cursor)
  - [x] `index.php` and the styleguide now use `get_header()` / `get_footer()`
- [x] **Phase 3: Content model**
  - [x] `inc/post-types.php`: `service` (/services/), `portfolio` (/work/) + `portfolio_category` (/work-category/<slug>/), `testimonial` and `team_member` (admin-only, no URLs); rewrite flush on theme switch and on `WEBAGENCY_REWRITE_VERSION` change; services archive ordered by `menu_order`
  - [x] ACF Local JSON in `acf-json/` (`group_webagency_{service,portfolio,testimonial,team}`), `inc/acf.php` (load/save paths), `inc/acf-helpers.php` (`webagency_field()`, `_lines()`, `_rows()`, `webagency_rich_field()`, `webagency_field_post_ids()`)
  - [x] `inc/customizer.php` (Theme Options → Contact details / Call to action, footer CTA toggle), `inc/admin-notices.php` (ACF missing, install/activate link, per-user dismiss)
  - [x] Demo content locally via `C:
mpp\htdocs\stt	ools\demo-content.php` (outside the repo) and menus assigned to Primary / Footer / Social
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
- 2026-12-06: the styleguide template is standalone (own `<head>`) until Phase 2 adds header/footer. (Superseded in Phase 2: it now uses the theme header/footer and doubles as the motion test page.)
- 2026-12-06 (Phase 2): GSAP **3.15.1** from npm. Every plugin, SplitText included, has been free since 3.13 under the GSAP Standard "no charge" licence, which is not GPL. That is fine for this client theme but would block a WordPress.org listing.
- 2026-12-06 (Phase 2): an inline boot script (`webagency_boot_script()` in `inc/enqueue.php`) swaps `no-js` → `has-js` and adds `motion-ok` (when motion is allowed), `show-preloader` (first view of the session) and `is-entering` (arrived via a page transition) before first paint. CSS hides `[data-reveal]` / `[data-split]` only under `.motion-ok`. If motion.js hasn't added `motion-ready` within 4s, the classes are removed. Every motion.js feature runs inside `safe()`, which un-hides everything on error.
- 2026-12-06 (Phase 2): page transitions are a plain overlay plus a normal page load (no PJAX), so WordPress plugins and admin-bar behaviour are unaffected. They're skipped for other origins, hash/same-page links, `target`, `download`, `wp-admin`/`wp-login`, files, `#wpadminbar`, `[data-no-transition]` and inside iframes (Customizer).
- 2026-12-06 (Phase 2): `main.js` has no dependencies, so navigation still works if the GSAP/Lenis bundle fails. The two scripts talk through `webagency:menu` / `webagency:ready` events and `window.webagency` (`.lenis`, `.ready`, `.closeMenu`).
- 2026-12-06 (Phase 2): templates own `<main id="main" class="site-main">`. `.site-main` clears the fixed header; add `.site-main--flush` for heroes that sit under it.
- 2026-12-06 (Phase 2): contact details and the CTA come from `webagency_contact_info()` / `webagency_cta()` (filterable placeholders: `hello@<host>`, CTA → `/contact/`) until the Customizer arrives in Phase 3. Hide the footer CTA band with the `webagency_show_footer_cta` filter. (Superseded in Phase 3: values now come from the Customizer; the filters still apply.)

- 2026-12-06 (Phase 3): field names are prefixed by type (`service_`, `project_`, `testimonial_`, `team_`) and stored under the same meta key, so `webagency_field()` reads raw post meta when ACF is off. Without ACF, values come back unformatted (true/false is `'1'`, numbers and IDs are strings, WYSIWYG gets `wpautop()` in `webagency_rich_field()`), so templates should cast.
- 2026-12-06 (Phase 3): repeating data without a repeater: lists are one-per-line textareas (`service_features`, read with `webagency_field_lines()`); grouped items are numbered fields (`service_step_{1-4}_{title,text}`, `project_result_{1-3}_{value,label}`, read with `webagency_field_rows()`). The project gallery is a native `[gallery]` in the content.
- 2026-12-06 (Phase 3): portfolio taxonomy slug is `work-category` (not `work/category`) to avoid clashing with project slugs under `/work/`.
- 2026-12-06 (Phase 3): `testimonial` and `team_member` are `public => false` (no single pages or archives); they are pulled into sections. Title = name, content = quote/bio, featured image = photo.
- 2026-12-06 (Phase 3): ACF field groups are edited in wp-admin and saved back to `acf-json/` (only keys starting `group_webagency_`). Commit the JSON after editing. The JSON was first generated by a script (kept in the session scratchpad only), so `modified` is a fixed timestamp.
- 2026-12-06 (Phase 3): Customizer settings are theme mods: `webagency_email` (default `hello@<host>`), `webagency_phone`, `webagency_address`, `webagency_cta_label`, `webagency_cta_page`, `webagency_cta_url` (overrides the page), `webagency_footer_cta`. Read them with `webagency_option()`. Socials stay in the Social Links menu.

## Known issues / TODO
- Phase 1 visuals were checked by rendering the styleguide through a read-only WP bootstrap (theme switched via filters only, no DB writes) at 1440px and 390px. The user has since checked the styleguide in a real browser with the theme active: approved.
- Phase 2 was verified in headless Edge (puppeteer-core, scratchpad only) at 1440px and 390px: no console errors, no horizontal overflow, preloader, entry/leave transition, menu open/Esc/focus return, reduced motion (no Lenis/cursor, nothing hidden) and JS off (nothing hidden). The Chrome extension was not connected, so please check by hand in a real browser, especially the cursor, magnetic buttons and smooth scroll.
- Gotcha: `components.css` loads after `layout.css`, so layout rules that override `.btn` need extra specificity (see `.site-header .site-header__cta`).
- Gotcha: `background-clip: text` doesn't paint into SplitText's inline-block pieces. `motion.css` re-applies the gradient on `.split-word` / `.split-char` inside `.text-gradient`.
- Demo content: 4 pages (Home = front page, About, Contact, Blog = posts page), 4 services, 6 projects in 4 categories (3 featured), 4 testimonials, 4 team members, 3 posts, GD placeholder images, menus "Demo Primary/Footer/Social", and a demo phone/address in the Customizer (replace them). Every item is tagged `_webagency_demo`; remove it all with `php C:/tools/wp-cli/wp-cli.phar eval-file tools/demo-content.php remove` from `C:
mpp\htdocs\stt`. Creating it takes ~6 minutes (image sizes).
- WP-CLI is at `C:	ools\wp-cli\wp-cli.phar`; run it as `C:
mpp\php\php.exe C:/tools/wp-cli/wp-cli.phar …` from `C:
mpp\htdocs\stt`.
- Until Phase 4–7 add templates, every new URL (/services/, /work/, pages) renders through the placeholder `index.php`.
- XAMPP has no mail server. The contact form (Phase 7) needs WP Mail SMTP or Mailpit for local testing.

## How to resume
1. Open Claude Code in `C:\xampp\htdocs\stt` (the root `CLAUDE.md` points here) or in this theme folder.
2. Read this file, then run `git pull`.
3. Start with the first unchecked item under **Next steps**.
