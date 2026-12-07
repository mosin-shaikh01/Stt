=== WebAgency ===
Contributors: Mosin Shaikh
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A full-black, motion-rich classic WordPress theme for the Switch To Techs website, with a light theme toggle.

== Description ==

WebAgency is a classic (PHP template) WordPress theme built for the Switch To Techs web agency website. It is a private, personal-use theme and is not intended for the WordPress.org theme directory.

* Dark design by default, with a header toggle for a light theme (the choice is saved in the visitor's browser).
* Smooth scrolling and scroll animations (GSAP, ScrollTrigger, SplitText, Flip and Lenis, bundled locally). All content stays visible without JavaScript and with reduced motion.
* Services, Portfolio (with work categories), Testimonials and Team content types, edited with Advanced Custom Fields (free).
* Home, About and Contact page templates, a blog, and Contact Form 7 styling.
* Plain CSS and JavaScript with no build step.

Developer notes, the content model, motion attributes and every design decision are in README.md and progress.md.

== Installation ==

1. Copy the theme folder to `wp-content/themes/webagency`.
2. Activate it in Appearance > Themes.
3. Install and activate Advanced Custom Fields (free is enough). The field groups load from `acf-json/` automatically.
4. Install Contact Form 7 for the contact form, assign the "Contact" page template, and pick the form in Appearance > Customize > Theme Options > Contact details.
5. Set the contact details and call to action in Appearance > Customize > Theme Options, and assign the Primary, Footer and Social Links menus.

For real email from the contact form, add an SMTP plugin (for example WP Mail SMTP).

== Frequently Asked Questions ==

= Does the theme work without Advanced Custom Fields? =

Yes. Pages show the theme's default copy and any values already saved. ACF is needed only for the editing screens.

= Can the visitor choose the light theme? =

Yes. The sun/moon button in the header switches between the dark (default) and light themes, and the choice is remembered in that browser.

= Why is this theme not on WordPress.org? =

It was made for personal use on one website. It registers its own post types and bundles GSAP, whose licence is not GPL, so it does not follow the directory rules and is not meant to.

== Changelog ==

= 1.0.0 - 2026-12-06 =
* Design system, layout shell and motion, Services/Portfolio/Testimonials/Team, home, services and work, blog, About and Contact templates, QA pass.
* Meta description fallback when no SEO plugin is active.
* Light theme with a header toggle; dark stays the default.
* Fix: the footer "Start a project" button label was invisible on hover.
* Author Mosin Shaikh, copyright notice and readme.txt.
* Fix: the footer wordmark was hidden under the bottom bar on mobile and tablet.

== Copyright ==

WebAgency WordPress Theme, Copyright (C) 2026 Mosin Shaikh.
WebAgency is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

* Syne, Copyright 2017 The Syne Project Authors. License: SIL Open Font License 1.1 (assets/fonts/OFL-Syne.txt).
* Inter, Copyright 2020 The Inter Project Authors. License: SIL Open Font License 1.1 (assets/fonts/OFL-Inter.txt).
* GSAP 3.15.1 (gsap, ScrollTrigger, SplitText, Flip), GreenSock. License: GSAP Standard "no charge" licence, https://gsap.com/standard-license
* Lenis 1.3.30, darkroom.engineering. License: MIT (assets/vendor/lenis/LICENSE.txt).
* Logo and icons: made for this theme, GPL v2 or later.
* screenshot.jpg shows demo content, including Pexels photo #12899191 (Pexels licence, https://www.pexels.com/license/).
