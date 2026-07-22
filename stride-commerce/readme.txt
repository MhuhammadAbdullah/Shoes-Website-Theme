=== Stride Commerce ===
Contributors: stridecommerce
Requires at least: 6.4
Tested up to: 6.6
Requires PHP: 8.0
Version: 1.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: e-commerce, custom-menu, custom-logo, featured-images, threaded-comments, translation-ready, wide-blocks, footer-widgets

A premium, performance-first WordPress theme for footwear & lifestyle ecommerce brands. Built for WooCommerce and fully editable with Elementor Pro.

== Description ==

Stride Commerce is a from-scratch custom WordPress theme designed for modern ecommerce brands. It pairs a hand-built Tailwind CSS design system with WooCommerce storefront templates, GSAP scroll animations, Swiper carousels, and complete Elementor Pro Theme Builder support — so both developers and non-technical store owners can run the full site.

**Highlights**

* Fully responsive, accessible (WCAG-conscious) markup with semantic HTML5.
* Elementor Pro Theme Builder locations registered for Header, Footer, Single, Archive and 404 — plus every page (Home, About, Shop, Contact, FAQ, Landing Pages) can be edited directly with Elementor.
* Complete WooCommerce integration: custom shop grid, product cards with quick view & wishlist, mini-cart, related/upsell/cross-sell styling, and a wishlist page template.
* WordPress Customizer controls for brand colors, typography, the homepage hero, the announcement bar, social links, footer content and contact info — no code required.
* GSAP + ScrollTrigger scroll reveals and Swiper.js carousels, loaded only on the templates that use them.
* Google Fonts loaded with `preconnect` resource hints, WebP/AVIF upload support, native lazy-loading, deferred vendor scripts, and a minified/autoprefixed production stylesheet.
* No jQuery in the front end (WordPress core jQuery is only loaded where WordPress/WooCommerce/Elementor themselves require it), no Bootstrap, no unnecessary libraries.

== Requirements ==

* WordPress 6.4+
* PHP 8.0+
* [WooCommerce](https://wordpress.org/plugins/woocommerce/) — required for the shop, cart, checkout, wishlist page and product-related sections.
* [Elementor](https://wordpress.org/plugins/elementor/) and [Elementor Pro](https://elementor.com/pro/) — optional, but required to use the visual Theme Builder (header/footer/single/archive templates) and to build pages visually.

== Installation ==

1. Upload the `stride-commerce` folder to `/wp-content/themes/`, or upload the theme as a `.zip` from Appearance → Themes → Add New → Upload Theme.
2. Activate **Stride Commerce** from Appearance → Themes.
3. Install and activate **WooCommerce**, then run its setup wizard to create the Shop, Cart, Checkout and My Account pages.
4. Go to Appearance → Customize → **Stride Theme Options** to set your logo, brand colors, fonts, homepage hero content, announcement bar, social links, and footer/contact details.
5. Go to Appearance → Menus and assign menus to the **Primary**, **Mobile**, **Footer — Shop**, **Footer — Customer Care**, and **Footer — Company** locations.
6. (Optional, for a wishlist page) Create a new Page, set its **Page Attributes → Template** to **Wishlist**, publish it, and it will match the “Wishlist” link already in the header.
7. (Optional, for full visual editing) Install **Elementor Pro** and build Header/Footer/Single/Archive templates from Templates → Theme Builder, and design any page — including the homepage — directly with Elementor.

== Developer Notes: building the CSS ==

The compiled stylesheet at `assets/css/app.css` is committed and ready to use out of the box — you do not need Node.js to run the theme. If you want to customize the design system (colors, spacing, components) edit `assets/css/tailwind-src.css` and `tailwind.config.js`, then rebuild:

    npm install
    npm run build:css

`npm run watch:css` rebuilds on save while you work.

== Frequently Asked Questions ==

= Does this theme require Elementor Pro? =

No. The theme ships complete, production-ready templates (header, footer, homepage, blog, shop, single product, etc.) that work with zero page builder installed. Elementor Pro is only needed if you want to visually redesign the header/footer/templates or build custom landing pages.

= Does this theme work without WooCommerce? =

Yes — all non-shop templates (blog, pages, search, 404) work standalone. Shop-related sections and templates simply hide themselves when WooCommerce isn't active.

= How do I change the brand colors? =

Appearance → Customize → Stride Theme Options → Brand Colors. Every color is exposed as a CSS custom property (`--stride-color-primary`, etc.) so Elementor and the theme's own stylesheet always stay in sync.

== Changelog ==

= 1.0.0 =
* Initial release.

== Credits ==

* Tailwind CSS (MIT) — https://tailwindcss.com
* GSAP (Standard "No Charge" license, bundled per gsap.com licensing terms) — https://gsap.com
* Swiper (MIT) — https://swiperjs.com
* Manrope & Sora fonts (SIL Open Font License) — https://fonts.google.com
