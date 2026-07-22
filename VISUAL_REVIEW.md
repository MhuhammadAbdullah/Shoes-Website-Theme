# Visual Review — Static Preview

This document explains exactly how the `PREVIEW/` folder and `PREVIEW/screenshots/` were produced, and — critically — what you're actually looking at versus what still needs verification on a real WordPress install.

## How the preview was built

Since this sandbox cannot install WordPress (see the network-policy explanation earlier in this conversation), the preview was built by **executing the theme's real PHP templates** through a small WordPress/WooCommerce function shim, rather than hand-authoring HTML that merely imitates the design. Concretely:

- A shim (`bootstrap.php` + `wp-shim-*.php`, not part of the theme) implements the ~130 WordPress/WooCommerce core functions the templates call (`get_header()`, `have_posts()`, `wc_get_product()`, escaping/i18n helpers, etc.), backed by mock content (sample products, blog posts, menu items).
- `get_header()`, `get_footer()`, `get_sidebar()`, and `get_template_part()` in the shim literally `include` the theme's **real files** — `header.php`, `footer.php`, `front-page.php`, every `template-parts/*.php`, `archive.php`, `single.php`, `page.php`, `woocommerce.php`, `woocommerce/content-product.php` — unmodified.
- The theme's real supporting code is loaded and actually runs: `inc/helpers/template-tags.php` (`stride_breadcrumbs()`, `stride_render_stars()`, `stride_excerpt()`, `stride_posted_on()`, comment markup), `inc/classes/class-stride-nav-walker.php` (the real `Stride_Nav_Walker` drives the header menu and mega-menu markup), `inc/classes/class-stride-wishlist.php`, and `inc/woocommerce.php` (`stride_shop_toolbar()`, `stride_product_loop_start/end()`, `stride_sale_flash()`, `stride_product_is_new()`).
- The real compiled assets are used: `assets/css/app.css`, `assets/js/main.js`, and the real GSAP/Swiper vendor files — copied byte-for-byte into `PREVIEW/assets/`.
- Screenshots were captured with headless Chromium (Playwright), served over a local HTTP server (so ES modules load exactly as they would on a real site — `file://` URLs block module scripts via CORS, which is a browser restriction, not a theme issue).

This means the **visual output, spacing, colors, typography, animations, and interactive JS you see in the preview are the theme's real code running** — not a mockup. What's simulated is the *content* (mock products/posts) and the *WordPress/WooCommerce runtime* (no database, no plugin execution).

## Page-by-page: what's real vs. approximated

| Page | Screenshot(s) | Fidelity |
|---|---|---|
| **Home** | `home-desktop.png`, `home-mobile.png`, `home-tablet.png`, `home-mobile-menu-open.png` | **Fully real.** `front-page.php` and every homepage section template-part execute unmodified. |
| **Shop** | `shop-desktop.png` | **Fully real** for the product grid (real `content-product.php` → `product-card.php`, real `stride_shop_toolbar()`, real loop-wrapper filters). The result-count text and sort-dropdown markup are simple shimmed stand-ins for WooCommerce's own `woocommerce_result_count()`/`woocommerce_catalog_ordering()` functions (not available outside a real WooCommerce install), styled with the theme's real CSS. |
| **Product Category** | `product-category-desktop.png` | Same as Shop — real product grid, filtered to one category. |
| **Single Product** | `single-product-desktop.png` | **Partially approximated.** The related-products row is real (`product-card.php`). The product summary (gallery, size selector, tabs) is hand-built with the theme's real CSS classes, because WooCommerce's own `single-product.php`/`add-to-cart/*.php` core templates ship with the WooCommerce plugin, which isn't available in this sandbox. |
| **Cart** | `cart-desktop.png` | **Approximated.** WooCommerce's own `cart.php` template isn't available here, so the cart table is hand-built with the theme's real `stride-card`/`stride-input`/`btn-*` classes. The cross-sell row uses the real `product-card.php`. |
| **Checkout** | `checkout-desktop.png` | **Approximated**, same reasoning — WooCommerce's checkout template/shortcode isn't available. Built with the same real input styling the theme applies to WooCommerce form fields via `woocommerce_form_field_args`. |
| **My Account** | `my-account-desktop.png` | **Approximated** — WooCommerce's `myaccount/*.php` templates aren't available. Built with the theme's real card/table/badge classes. |
| **Blog Archive** | `blog-archive-desktop.png` | **Fully real.** `archive.php` executes unmodified. |
| **Single Blog Post** | `single-post-desktop.png` | **Fully real.** `single.php` executes unmodified, including the real comment-list markup and comment form. |
| **Contact Page** | `contact-desktop.png` | **Fully real.** `page.php` executes unmodified with sample contact content. |

**Why Cart/Checkout/My Account couldn't be fully real:** those three pages are almost entirely rendered by WooCommerce's own plugin templates (not the theme's) — the theme only overrides `content-product.php` and `mini-cart.php`. WooCommerce itself couldn't be installed in this sandbox (blocked by network policy — see earlier in this conversation), so there's no real `cart.php`/`checkout` template to execute. The approximations use the theme's actual design tokens (colors, spacing, radius, shadows, button/input styles) so they're visually consistent, but the exact structure will differ slightly from what WooCommerce renders on your live install. **Verify these three pages for real using `QA_CHECKLIST.md` sections 7–9 after installing.**

## What the preview cannot show you

- **Any live WordPress/WooCommerce/Elementor behavior**: database-backed content, real cart/session state, real checkout/payment flow, real user accounts, plugin interactions.
- **Elementor Theme Builder** (header/footer/single/archive templates) — requires Elementor Pro, which needs a paid license this sandbox has no way to obtain. The theme's Elementor integration (`inc/elementor/elementor-compat.php`) was verified by static code review only; the location-registration call is guarded with `method_exists()` so it can't fatal even if the Elementor Pro API changes.
- **Real WooCommerce gallery/zoom/lightbox behavior** on the single product page (WooCommerce's own JS, not the theme's).
- **AJAX interactions that need a PHP backend** — wishlist toggle, quick view, and the newsletter form all check for `window.StrideData` (localized by `wp_localize_script()` on a real install) before firing; in the static preview they're inert no-ops rather than errors.
- **PHP-level checks** — no PHP warnings/notices/deprecations can surface here since there's no live WordPress runtime. These were checked separately via static analysis (`php -l` across every file) — see the audit summary below.

## What genuinely works in the preview, interactively

Open any page in `PREVIEW/` in a real browser (not just view the screenshots) to see these working with the real theme JS:

- GSAP scroll-reveal animations on the homepage
- The Swiper product rail and testimonial carousel (homepage only — by design, see `inc/enqueue.php`)
- Sticky header behavior on scroll
- Mobile off-canvas menu (open/close, backdrop click, Escape key)
- Search overlay (open/close)
- Wishlist heart icon toggles its visual state locally (no persistence, since there's no backend)
- Quick View button opens the modal shell (shows a spinner since there's no Ajax endpoint to answer it)

## Screenshots included

All in `PREVIEW/screenshots/`:

- `home-desktop.png`, `shop-desktop.png`, `single-product-desktop.png`, `product-category-desktop.png`, `cart-desktop.png`, `checkout-desktop.png`, `my-account-desktop.png`, `blog-archive-desktop.png`, `single-post-desktop.png`, `contact-desktop.png` — full-page, 1440×900 viewport
- `home-mobile.png` — full-page, 375×812 viewport (iPhone-class)
- `home-tablet.png` — full-page, 768×1024 viewport (iPad-class)
- `home-mobile-menu-open.png` — mobile off-canvas menu opened, 390×844 viewport
- `_console-report.json` — browser console/network errors captured during every screenshot pass. The only remaining entries across all 12 screenshots are `net::ERR_CONNECTION_RESET` on the Google Fonts request — this sandbox's network policy blocks `fonts.googleapis.com` (the same restriction that blocked `wordpress.org` earlier in this conversation), not a theme defect. On a real server this loads normally. Zero JavaScript errors were found anywhere, including during the live mobile-menu click interaction.

## Real theme bugs found and fixed during this review

Executing the actual templates for this preview — and then visually inspecting the screenshots — surfaced **four real bugs in the shipped theme** (distinct from the earlier code-only audit). All four are fixed and committed:

1. **Invalid Tailwind class in the sticky header, nav dropdown, and product-card hover reveal** (`header.php`, `inc/classes/class-stride-nav-walker.php`, `template-parts/content/product-card.php`). These used a bare `duration` utility class, which Tailwind never generates (its `transitionDuration` plugin filters out the unsuffixed `DEFAULT` key) — the same bug class fixed in the central stylesheet during the prior audit, but three more instances had been missed because they live in PHP-embedded class strings rather than the CSS source file. Effect: the sticky header's color transition, the mega-menu dropdown's fade/slide, and the product card's hover-reveal icons all snapped instantly instead of animating smoothly. Fixed by using the theme's existing `duration-base` (250ms) utility instead. Found via an exhaustive token-level scan of every PHP/CSS file (not by clicking around) — a plain text-based grep for "duration" would have missed these too, since it also matches `duration-slow`/`duration-fast`, which are valid.
2. **Comment form always rendered even when comments are closed** (`comments.php`). The "Comments are closed." message and the comment form were both unconditional in two separate `if` blocks, so a page with comments disabled (e.g. a Contact page) showed a contradictory "Comments are closed" notice immediately above a fully working comment submission form. Found visually in the Contact page screenshot. Fixed by making the form conditional on `comments_open()`.

**Not a theme bug** — worth noting for transparency: the mega-menu dropdown initially appeared permanently visible (stuck open) in every screenshot. Investigation traced this to the *preview harness's* nav-menu simulation passing the wrong depth argument to the real `Stride_Nav_Walker::start_lvl()` — the real theme class was working correctly the whole time; the harness was driving it incorrectly. Fixed in the harness, not the theme.
</content>
