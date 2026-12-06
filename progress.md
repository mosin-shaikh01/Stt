# WebAgency Theme: Progress

- Repo: https://github.com/mosin-shaikh01/Stt
- Local: http://localhost/stt
- Theme path: `C:\xampp\htdocs\stt\wp-content\themes\webagency` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\stt\design\` contains `STT-logo.jpg`, `Switch To Techs New logo.jpg` and `fav-logo.jpg`

## Current status
- **Current phase:** all phases done. **State:** v1.0.0 released (tag `v1.0.0`)
- **Last session:** 2026-12-06. Phase 8 done: QA pass (PHP notices, ACF off, browser sweep, keyboard, reduced motion, JS off, Lighthouse), fixes (contrast token, lazy images, 800w 16:9 size, badge text fit, editor styles, core CSS classes), screenshot, `.pot`, README, version 1.0.0.

## Next steps (start here)
- [ ] **User, content that is still placeholder:** the portfolio case studies (clients, challenge/approach text and results are fictional and identical across projects), the 4 testimonials, the 4 team members and their bios, the home numbers (120+ projects, 98% retention, 15 countries, 7+ years), the Privacy Policy (draft WordPress template), the post author (“Dev-admin”, no bio) and the contact details. Replace them with real ones before launch. Do **not** run `demo-content.php remove` once real content is in: it deletes everything tagged demo, including pages, services and projects.
- [ ] **User:** run the Theme Check plugin once in wp-admin (installing it was blocked for Claude this session; the manual checks below passed).
- [ ] **Staging/live:** replace the demo phone/address in the Customizer (the map uses the address, or “Map location” if set); install an SMTP plugin, test the CF7 form, then remove `demo_mode: on` from its Additional Settings; untick Settings → Reading → “Discourage search engines”; add an SEO plugin for meta descriptions.
- [ ] **Server:** turn on gzip/brotli, long cache headers for `/wp-content/` assets, OPcache and a page cache; these are the remaining Lighthouse performance items.
- [ ] Optional after release: load `archive.css` / `blog.css` / `pages.css` only on the templates that need them (Lighthouse “unused CSS” ~39 KiB), WebP uploads, minified copies of the theme CSS/JS.
- [ ] After 1.0.0, any new work is its own task: bump `Version:` in `style.css`, regenerate the `.pot`, add a README changelog line and tag.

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
  - [x] Demo content locally via `C:\xampp\htdocs\stt\tools\demo-content.php` (outside the repo) and menus assigned to Primary / Footer / Social
- [x] **Phase 4: Home page**: `front-page.php` + `template-parts/home/{hero,marquee,about,services,work,process,stats,testimonials,posts}.php`, `inc/home.php` (defaults/helpers), `acf-json/group_webagency_home.json`, `assets/css/sections.css`, motion.js `data-horizontal` pin + `data-scrub-line`
- [x] **Phase 5: Services and Portfolio**: `archive-service.php`, `single-service.php`, `archive-portfolio.php`, `taxonomy-portfolio_category.php`, `single-portfolio.php`; `inc/portfolio.php` (queries, gallery split, next project, archive intros, menu highlight); `template-parts/page-hero.php`, `template-parts/cards/{work-card,service-card}.php` (home sections now use them); `assets/css/archive.css`; `assets/js/work-filter.js` (Flip); motion.js `data-clip`
- [x] **Phase 6: Blog**: `home.php`, `archive.php`, `search.php` + `searchform.php`, `single.php`, `comments.php`, `sidebar.php`, `404.php`, `page.php`, `index.php` (real fallback); `inc/blog.php` (reading time, pagination, filter bar, related posts, share links, comment callback, themed submit button); `template-parts/blog/loop.php`, `template-parts/cards/post-card.php` (home posts section uses it too); `assets/css/blog.css`; copy-link in main.js
- [x] **Phase 7: About/Team and Contact**: `page-templates/template-about.php` + `template-parts/about/{story,values,team}.php` (stats and testimonials reuse the home parts); `template-parts/contact/{map,faq}.php` added to `template-contact.php`; `inc/pages.php` (defaults, `webagency_page_field()`, `webagency_page_show()`, `webagency_page_title()`, FAQ/map/team helpers); `acf-json/group_webagency_{about,contact}.json`; Customizer map settings; `assets/css/pages.css`; map loader in main.js, `<details>` ScrollTrigger refresh in motion.js
- [x] **Phase 8: QA and release**
  - [x] PHP: `php -l` on every file; 23 URLs rendered through WP-CLI with every PHP error reported (scratch script, wp-config untouched): 0 notices, with ACF on and with ACF skipped (`--skip-plugins=advanced-custom-fields`; output byte-identical, so the raw-meta fallback works)
  - [~] Theme Check plugin: not run (plugin install was blocked). Checked by hand instead: required template tags/supports, `.sticky` / `.bypostauthor` / `.gallery-caption` / `.wp-caption-text` CSS (added), `add_editor_style()` (added `assets/css/editor-style.css`), single text domain (414 strings), no banned functions or hardcoded URLs
  - [x] Browser sweep (headless Edge) over 15 URLs at 1440, 390 (touch), 1440 reduced motion and 390 JS off: no console errors, no overflow, nothing left hidden, one `h1` per page, no broken images
  - [x] Keyboard: skip link is the first stop, focus visible and on screen for every stop on home/work/post/contact; menu opens with Enter, traps Tab/Shift+Tab, Esc closes and returns focus
  - [x] Lighthouse: accessibility 100 and best practices 100 on home/about/work/post/contact
  - [x] `screenshot.jpg` (1200×900), `languages/webagency.pot`, README (requirements, options, motion attributes, accessibility, translation, credits, changelog), version 1.0.0, tag `v1.0.0`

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

- 2026-12-06 (Phase 4): home section toggles and texts are an ACF field group on the front page (`group_webagency_home`, location page type == front page, one tab per section, hides the content editor). Every field has a default in `webagency_home_defaults()` (`inc/home.php`), so the page is complete with empty fields, with ACF off, or with no static front page. A section is hidden only by a saved “off” (`webagency_home_show()` checks the meta exists, since ACF returns false for never-saved toggles). Section order: `webagency_home_sections()` (filterable).
- 2026-12-06 (Phase 4): no separate home CTA section: the footer CTA band closes every page. The “Why us” section has its own CTA button.
- 2026-12-06 (Phase 4): the work row is a native scroll-snap swipe row by default (mobile, reduced motion, no JS); at >= 60em motion.js pins it and scrolls it sideways (`gsap.matchMedia`, adds `.is-pinned`), and focus moving into an off-screen card scrolls the page to it. Pins are created before reveals so later triggers include the pin spacing.
- 2026-12-06 (user request): forms use **Contact Form 7** instead of the planned custom AJAX form (`inc/contact-form.php` is dropped). `inc/contact-form-7.php`: CF7 CSS off (theme styles in sections.css), no autop, JS only on pages with a form, submit rendered as the theme button. The contact page form is picked in Customizer → Theme Options → Contact details (`webagency_contact_form`, default the first form). `page-templates/template-contact.php` hides the footer CTA band.
- 2026-12-06 (user request): demo photos come from the **Pexels API**. The key is stored only in `C:\xampp\htdocs\stt\tools\.pexels-key` (outside the repo, never commit it). Credits are each attachment’s caption (“Photo by X on Pexels”) and `_pexels_photographer` meta.
- 2026-12-06 (Phase 5): /work/ and /work-category/<slug>/ load every project (`webagency_portfolio_limit()`, default 100, no pagination). Category pages render all projects too, with the ones outside the category `hidden`, so the filter links are real links (work without JS) and `work-filter.js` filters in place with GSAP Flip, `pushState`s the term URL, updates the title and an aria-live count, and restores on Back. Reduced motion or no Flip: instant switch.
- 2026-12-06 (Phase 5): the case-study gallery is the first `[gallery]` shortcode in the project content (`webagency_project_gallery()`), pulled out and rendered as a 1 wide + 2 half grid with `data-clip` wipes; the rest of the content is the Overview. Block galleries are left in the content.
- 2026-12-06 (Phase 5): related projects on a service come from a LIKE query on `project_services` (`"<id>"`); the case-study testimonial is the first testimonial whose `testimonial_project` is the project; next project = next older, wrapping to the newest.
- 2026-12-06 (Phase 5): result values feed `data-count` with non-digits stripped (`+65%` counts 0→65 keeping prefix/suffix). Project accent colour (`project_accent`) tints the case-study hero glow via `--case-accent`.
- 2026-12-06 (Phase 5): WordPress marks Blog as `current_page_parent` on CPT views; `webagency_cpt_menu_highlight()` removes that and marks the Services/Work item instead.
- 2026-12-06 (user request, after Phase 5): both loaders show a percentage counter under the logo mark. Page transitions count 0→60 while the panel covers the page, store it (`wa-count` in sessionStorage), and the next page counts on to 100 once it has loaded (max 1.6s wait) before the panel opens. The preloader counter moved from the bottom-right corner to under the icon.
- 2026-12-06 (user request): home hero and “Who we are” images now use the uncropped `large` size (srcset serves bigger ones); `webagency-wide` / `webagency-card` are hard 16:9 / 4:3 crops that mangled the portrait frames. New hand-picked Pexels photos: hero #12899191, about #7793096 and #34212988, pinned by ID in `tools/demo-images-home.php`.
- 2026-12-06 (Phase 6): blog listings share `template-parts/blog/loop.php` (main query, optional featured first card on page 1, pagination via `webagency_pagination()`). The posts page hero text is the posts page excerpt when set (filter `webagency_blog_intro`). Category pills are plain links (no Flip). Archive titles drop the “Category:” prefix; the eyebrow says the type.
- 2026-12-06 (Phase 6): single posts: reading progress bar is pure CSS (`animation-timeline: scroll()`, hidden where unsupported or with reduced motion); share links are plain intent URLs (no third-party scripts) plus a copy-link button; the Blog Sidebar shows as a third column only when it has widgets; author box only when the user has a bio; related = same category, topped up with latest.
- 2026-12-06 (Phase 6): search covers every public type; cards label non-posts with the type name (Service, Page, Project). Menu: Blog is no longer highlighted on search results and 404s.

- 2026-12-06 (Phase 7): About and Contact texts are ACF fields on the page itself (location: page template), with defaults in `webagency_page_defaults()` (`inc/pages.php`) and placeholders showing them in the editor, the same pattern as the home page. Section toggles (`about_show_*`, `contact_show_*`) hide a section only once saved “off”. About section order: `webagency_about_sections()` (filterable). The About hero lede is the page excerpt when set.
- 2026-12-06 (Phase 7): the About page reuses `template-parts/home/stats.php` and `testimonials.php`, so the numbers and the testimonials heading are edited once, on the home page.
- 2026-12-06 (Phase 7): team cards: name and role always visible; on hover-capable devices the bio and links slide up over a grayscale portrait (colour + brand wash on hover/focus-within); on touch screens (`hover: none` / `pointer: coarse`) they sit under the name. Bio is always in the DOM. Links: LinkedIn, X, website, email (labelled “<name> on LinkedIn” etc.).
- 2026-12-06 (Phase 7): the contact map is a click-to-load facade (no request to Google until “Show map”; privacy and Lighthouse friendly), darkened with a CSS invert filter. Settings: Customizer `webagency_map` (on by default) and `webagency_map_query` (empty = the address). Without JS only “Open in Google Maps” shows. No API key needed (`maps.google.com/maps?q=…&output=embed`).
- 2026-12-06 (Phase 7): the FAQ is native `<details name="contact-faq">` (exclusive where supported), first item open, height transition via `::details-content` + `interpolate-size` where supported (instant elsewhere, and under reduced motion). Up to 6 items; a question of “-” removes a default one. motion.js refreshes ScrollTrigger after a `<details>` toggles.

- 2026-12-06 (Phase 8): `--c-text-subtle` is now `#7c7c7c` (5.0:1 on black). The old `#737373` was 4.43:1, not the 4.6:1 its comment claimed, and failed AA on the footer headings and copyright line.
- 2026-12-06 (Phase 8): WordPress never lazy-loads images in templates that skip the main loop (the front page sections), so the theme passes `loading` itself: below-the-fold images are `lazy`; cards take a `loading` arg (work card default lazy, the first two on /work/ eager; post card eager only when featured). New size `webagency-wide-sm` (800×450) gives the 16:9 crops a phone-sized srcset entry; existing uploads were regenerated with `wp media regenerate --image_size=webagency-wide-sm --only-missing`. Home weight went from 1,340 to 661 KiB.
- 2026-12-06 (Phase 8): the theme screenshot is `screenshot.jpg` (157 KB) rather than a 900 KB PNG. WordPress accepts either.
- 2026-12-06 (Phase 8): the home “Scroll to explore” ring uses `textLength` on its `textPath`, so the text fills the circle exactly in any language (it used to overrun and collide at the seam).
- 2026-12-06 (Phase 8): no meta description or SEO output in the theme (plugin territory); the README recommends an SEO plugin. (Superseded after release, below.)
- 2026-12-06 (after 1.0.0, user request: SEO-friendly content): `inc/seo.php` prints a `<meta name="description">` fallback only when no SEO plugin is active (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework, Slim SEO; filter `webagency_seo_plugin_active`). Source: the excerpt (pages now have an Excerpt box), the front page excerpt or hero text, the posts page excerpt, term descriptions, the services/work archive intros. Skipped on search, 404 and paged views. Filter `webagency_meta_description`.
- 2026-12-06 (content, local DB only): `C:\xampp\htdocs\stt\tools\content-2026-12.php` (with `tools\content\posts.php` and `services.php`) added 4 AI posts (category “AI & Automation”), rewrote the 3 placeholder posts and the 4 service pages (each service has its own process steps), and set excerpts/meta descriptions, the About story, the home hero text, the tagline (“Web design, development and SEO studio”) and category descriptions. It also made the Sample Page (styleguide) private. Re-runnable, posts keep fixed dates, and nothing is tagged `_webagency_demo`. A backup was taken first: `tools\backup-before-content-2026-12-06.sql`.

## Known issues / TODO
- Phase 8 Lighthouse (local XAMPP, after fixes): home mobile 51 / desktop 72 performance, /work/ mobile 61; accessibility 100, best practices 100. SEO 54–58 only because the local site has “Discourage search engines” on and there is no meta description. The remaining performance items are environment (TTFB ~2s, no gzip, no cache headers) plus the motion JS: Total Blocking Time is mostly GSAP setup and style/layout under Lighthouse's 4× CPU throttle. Mobile LCP also includes the first-visit preloader (by design; repeat views skip it).
- Phase 1 visuals were checked by rendering the styleguide through a read-only WP bootstrap (theme switched via filters only, no DB writes) at 1440px and 390px. The user has since checked the styleguide in a real browser with the theme active: approved.
- Phase 2 was verified in headless Edge (puppeteer-core, scratchpad only) at 1440px and 390px: no console errors, no horizontal overflow, preloader, entry/leave transition, menu open/Esc/focus return, reduced motion (no Lenis/cursor, nothing hidden) and JS off (nothing hidden). The Chrome extension was not connected, so please check by hand in a real browser, especially the cursor, magnetic buttons and smooth scroll.
- Gotcha: `components.css` loads after `layout.css`, so layout rules that override `.btn` need extra specificity (see `.site-header .site-header__cta`).
- 2026-12-06 (Phase 4): the footer CTA title now scales with `clamp(2rem, 0.9rem + 6.2vw, 6.75rem)`; at 390px “remarkable.” overflowed the viewport.
- Gotcha: `background-clip: text` doesn't paint into SplitText's inline-block pieces. `motion.css` re-applies the gradient on `.split-word` / `.split-char` inside `.text-gradient`.
- Demo content: 4 pages (Home = front page, About, Contact, Blog = posts page), 4 services, 6 projects in 4 categories (3 featured), 4 testimonials, 4 team members, 3 posts, GD placeholder images, menus "Demo Primary/Footer/Social", and a demo phone/address in the Customizer (replace them). Every item is tagged `_webagency_demo`; remove it all with `php C:/tools/wp-cli/wp-cli.phar eval-file tools/demo-content.php remove` from `C:\xampp\htdocs\stt`. Creating it takes ~6 minutes (image sizes).
- WP-CLI is at `C:\tools\wp-cli\wp-cli.phar`; run it as `C:\xampp\php\php.exe C:/tools/wp-cli/wp-cli.phar …` from `C:\xampp\htdocs\stt`.
- Demo About page (ID 9) now uses the About template, with Pexels photo #18999479 (attachment 141) as its featured image (set by WP-CLI, not by the demo scripts).
- Phase 7 was verified in headless Edge at 1440px and 390px (touch emulated too) on About and Contact: no console errors, no overflow, nothing left hidden; team hover and keyboard focus reveal, FAQ one-open-at-a-time, map click loads the iframe and focuses it; reduced motion and JS off (map load button hidden, link stays, FAQ first item open). PHP rendered with full error reporting: no theme notices. Please check the team hover and the FAQ height animation by hand in a real browser.
- Phase 6 was verified in headless Edge at 1440px and 390px (blog, single with comments, category, search with/without results, 404, About): no console errors, no overflow, nothing left hidden. PHP rendered with WP_DEBUG on: no notices. Demo data added for testing: 2 comments on “Why your website feels slow” (one threaded reply by the admin) and tags Performance/Strategy, all with `_webagency_demo` meta.
- Local performance: every request takes ~6–8s even before Phase 6 (a bare `wp eval` load is ~6s) and OPcache is off in XAMPP. Enable `opcache` in `C:\xampp\php\php.ini` and check for a plugin making slow remote calls; this is environment, not theme.
- Phase 5 was verified in headless Edge (puppeteer-core) at 1440px and 390px on /services/, a service, /work/, a category and a case study: no console errors, no horizontal overflow, nothing left hidden after scrolling; filter click → URL/title/count update, Back restores. PHP rendered with WP_DEBUG on (scratch script, wp-config untouched): no notices. The Chrome extension was not connected, so please check the Flip animation and clip reveals by hand.
- Full-page screenshots show a lighter band about two viewports tall at the top: that is the fixed grain overlay (`inset: -50%`) in the capture, not a layout bug.
- Second demo step: `tools/demo-images-home.php` (Pexels photos, home fields, CF7 “Project enquiry” form, Contact page template). The form has `demo_mode: on` in its Additional Settings, so it reports success without sending mail; remove that line once SMTP works. The user will test the form on staging after development is complete, so leave it as is until then. The default “Hello world!” post was moved to the trash.
- XAMPP has no mail server. Real CF7 sending needs WP Mail SMTP (or Mailpit locally).

## How to resume
1. Open Claude Code in `C:\xampp\htdocs\stt` (the root `CLAUDE.md` points here) or in this theme folder.
2. Read this file, then run `git pull`.
3. Start with the first unchecked item under **Next steps**.
