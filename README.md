# Stt

**WebAgency** is a full-black, motion-rich classic WordPress theme for **Switch To Techs**.

- Classic PHP templates (not FSE). Vanilla CSS/JS with no build step.
- Motion: GSAP + ScrollTrigger + SplitText + Lenis (vendored in `assets/vendor/`).
- Content: Services / Portfolio / Testimonials / Team post types with ACF (free) fields.

## Install
1. Clone into `wp-content/themes/webagency`.
2. Activate it in **Appearance → Themes**.
3. Install and activate **Advanced Custom Fields** (free is enough). The field groups load from `acf-json/` automatically; nothing to import.
4. Set the contact details and CTA in **Appearance → Customize → Theme Options**, and assign the Primary / Footer / Social Links menus.

## Content model
| Type | URL | Fields (ACF) |
|---|---|---|
| `service` | `/services/` | icon, tagline, features (one per line), price, timeline, 4 process steps |
| `portfolio` + `portfolio_category` | `/work/`, `/work-category/<slug>/` | tagline, client, year, URL, services, accent, featured, challenge, approach, 3 results; gallery in the content |
| `testimonial` | none | role, company, rating, related project |
| `team_member` | none | role, LinkedIn, X, website, email |

**Home page:** set a page as the static front page; its edit screen shows the "Home page" fields (one tab per section, each with a Show toggle). Empty fields fall back to the theme's default copy.

**Contact page:** install Contact Form 7, assign the "Contact" page template, and pick the form in Customize → Theme Options → Contact details. The theme styles CF7 itself; build forms with `.field`, `.field__label` and `class:input` / `class:select` / `class:textarea`, and wrap two fields in `<div class="cf7-row">` for a two-column row.

**About page:** assign the "About" page template. The page content is the story text and the featured image its photo; section texts, values and toggles are in the "About page" fields. Team members come from the Team menu (in “Order” order). The Contact template also has a click-to-load map (Customize → Theme Options → Contact details → “Show a map” / “Map location”) and an FAQ (“Contact page” fields).

Templates read fields with `webagency_field()`, `webagency_field_lines()`, `webagency_field_rows()`, `webagency_rich_field()` and `webagency_field_post_ids()` (`inc/acf-helpers.php`), which fall back to post meta when ACF is off.

## Requirements
- WordPress 6.5+ (tested up to 7.1), PHP 8.0+.
- Recommended plugins: **Advanced Custom Fields** (free) for the editing screens and **Contact Form 7** for the contact form. The theme works without both: pages show the default copy and any values already saved, and the contact page shows the email/phone/address only.
- For real email from CF7, an SMTP plugin (e.g. WP Mail SMTP). Remove `demo_mode: on` from the form's Additional Settings once mail works.

## Theme options
**Appearance → Customize → Theme Options**
- *Contact details*: email, phone, address, contact form, “Show a map”, “Map location” (empty means the address).
- *Call to action*: header/footer button label, target page or custom URL, footer CTA band on/off.

Menus: **Primary**, **Footer** and **Social Links** (social icons are picked by the link's domain). Widgets: **Blog Sidebar** (adds a third column on single posts when used) and **Footer 1–3** (themed defaults show while empty).

## Motion
GSAP and Lenis are loaded from `assets/vendor/` (see its README for versions and licences). Templates opt in with data attributes, handled by `assets/js/motion.js`:

| Attribute | Effect |
|---|---|
| `data-reveal` (`="up"`, `"fade"`, …), `data-reveal-delay` | Fade/slide in on scroll |
| `data-split` | Split heading lines/words and reveal them |
| `data-clip` | Image wipe reveal |
| `data-speed` | Parallax |
| `data-count` | Count up to the number in the text |
| `data-magnetic`, `data-cursor` | Magnetic hover and cursor label |
| `data-horizontal` + `data-horizontal-track` | Pinned sideways scroll at ≥ 60em |
| `data-scrub-line` | Line that draws with scroll |
| `data-no-transition` | Link skips the page transition |

All content is visible without JavaScript. With `prefers-reduced-motion: reduce` there is no smooth scroll, cursor, parallax or pinning, and reveals are not used. If motion.js fails or takes more than 4 seconds, everything is shown.

## Accessibility
Skip link, visible focus styles, a keyboard-operable menu (focus trap, Esc, focus returns to the toggle), labelled social/share links, one `h1` per page, `aria-live` count on the work filter, native `<details>` FAQ, and a click-to-load map that does not contact Google until it is asked to.

## Translation
Text domain `webagency`. The template is `languages/webagency.pot`. Regenerate it with:
```
wp i18n make-pot . languages/webagency.pot --slug=webagency --domain=webagency --exclude=node_modules,assets/vendor
```

## Credits and licences
- Theme code: GPL v2 or later.
- Fonts: Syne and Inter (SIL OFL 1.1, `assets/fonts/OFL-*.txt`), self-hosted.
- GSAP 3.15.1: GSAP Standard “no charge” licence (not GPL, fine for this client theme but not for a WordPress.org listing). Lenis 1.3.30: MIT.
- `screenshot.jpg` shows the demo content, including Pexels photo #12899191 (Pexels licence). Demo photos are credited in each attachment's caption and are not shipped with the theme.

## Changelog
- **1.0.0** (2026-12-06): design system, layout shell and motion, Services/Portfolio/Testimonials/Team, home, services and work, blog, About and Contact templates, QA pass; meta description fallback; light theme with a header toggle (dark stays the default; the choice is saved per browser); fix for the invisible footer “Start a project” hover label; author Mosin Shaikh, copyright notice and `readme.txt`; fix for the footer wordmark hidden under the bottom bar on mobile and tablet.

## Development
The theme is built in phases. **Read [`progress.md`](progress.md) first.** It tracks the current phase, next steps and every decision.
