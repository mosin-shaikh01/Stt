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

Templates read fields with `webagency_field()`, `webagency_field_lines()`, `webagency_field_rows()`, `webagency_rich_field()` and `webagency_field_post_ids()` (`inc/acf-helpers.php`), which fall back to post meta when ACF is off.

## Development
The theme is built in phases. **Read [`progress.md`](progress.md) first.** It tracks the current phase, next steps and every decision.
