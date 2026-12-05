# WebAgency Theme: Progress

- Repo: https://github.com/mosin-shaikh01/Stt
- Local: http://localhost/stt
- Theme path: `C:\xampp\htdocs\stt\wp-content\themes\webagency` (this folder is the git repo)
- Brand assets (outside the repo): `C:\xampp\htdocs\stt\design\` contains `STT-logo.jpg`, `Switch To Techs New logo.jpg` and `fav-logo.jpg`

## Current status
- **Current phase:** 1, Design system. **State:** not started
- **Last session:** 2026-12-06. Phase 0 done: repo initialised and pushed, minimal theme scaffolded.

## Next steps (start here)
- [ ] Phase 1: build an SVG/transparent version of the logo for a black background. The source JPGs have white backgrounds.
- [ ] Phase 1: finalise the palette from the logo gradient and pick the display font.
- [ ] Phase 1: write `assets/css/tokens.css`, `base.css` and `components.css`, plus `page-templates/template-styleguide.php`.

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
- [ ] **Phase 1: Design system**
  - [ ] Logo for a dark background (SVG or transparent PNG) in `assets/img/`, plus a favicon/site icon
  - [ ] `tokens.css`: colours, fluid type scale, spacing, radii, easing, durations
  - [ ] `base.css`: reset, typography, grain overlay, focus styles, skip link
  - [ ] `components.css`: buttons (pill/outline/magnetic), cards, tags, form fields, section heading, glow blobs
  - [ ] Self-hosted fonts in `assets/fonts/`
  - [ ] `template-styleguide.php` preview page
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
- **Brand gradient from the logo** (approximate values, verify in Phase 1): cyan `~#16C1C8` → blue `~#3B82F6` → violet `~#7C3AED`. The globe icon uses violet → blue.
- **Reference:** thewebalchemist.co.uk, used for inspiration only, not copied. Near-black background, glow accents, Lenis smooth scroll, 4-up service cards, a pill CTA in every section, a big closing CTA band.
- **Type:** a distinctive display face (Syne / Space Grotesk / Unbounded; the logo looks like a geometric sans such as Montserrat) with Inter for body text, self-hosted.
- **Motion:** smooth and purposeful. Must respect `prefers-reduced-motion`, and all content must be visible without JS.

## Decisions log
- 2026-12-06: classic theme, slug/text domain `webagency`. The repo is the theme folder only.
- 2026-12-06: ACF **free** (Pro unconfirmed). Use numbered fields instead of repeaters, native galleries, and the Customizer for global settings.
- 2026-12-06: vanilla CSS/JS with no build step. Libraries are vendored locally.
- 2026-12-06: motion stack is GSAP 3 (ScrollTrigger, SplitText, Flip) + Lenis.
- 2026-12-06: the frontend-design and motion skills are not installed, so their principles are applied manually.
- 2026-12-06: brand is **Switch To Techs**. The accent is the logo's cyan→blue→violet gradient.

## Known issues / TODO
- Theme not activated yet. The auto-mode classifier blocked direct database access, so activate it manually in wp-admin.
- XAMPP has no mail server. The contact form (Phase 7) needs WP Mail SMTP or Mailpit for local testing.

## How to resume
1. Open Claude Code in `C:\xampp\htdocs\stt` (the root `CLAUDE.md` points here) or in this theme folder.
2. Read this file, then run `git pull`.
3. Start with the first unchecked item under **Next steps**.
