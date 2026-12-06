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

## Development
The theme is built in phases. **Read [`progress.md`](progress.md) first.** It tracks the current phase, next steps and every decision.
