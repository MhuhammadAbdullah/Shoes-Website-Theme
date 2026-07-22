# QA Checklist — Post-Installation Testing

Run through this after installing Stride Commerce on a real WordPress + WooCommerce site (see `INSTALLATION.md`). Items marked **(Elementor Pro)** only apply if you've licensed and configured Elementor Pro's Theme Builder.

## 1. Activation & environment

- [ ] Theme activates with no PHP warnings/notices/deprecations (check with `WP_DEBUG` + `WP_DEBUG_LOG` enabled, then review `wp-content/debug.log`)
- [ ] No admin notice errors on the Themes screen or Site Health screen
- [ ] Theme Check plugin (or equivalent) passes without critical errors
- [ ] Site loads over HTTPS with no mixed-content warnings

## 2. Homepage

- [ ] Static homepage assigned under Settings → Reading renders the full theme homepage (hero → category nav → featured products → categories → features → technology → membership CTA → testimonials → blog)
- [ ] Hero content reflects Customizer → Homepage Hero settings
- [ ] Hero image displays when set; graceful fallback pattern shows when not set
- [ ] "Best Sellers" product rail shows featured products (or falls back to latest products if none are marked featured) and the Swiper carousel drags/swipes and next/prev buttons work
- [ ] Category cards link to the correct product category archives
- [ ] Testimonial carousel autoplays, pagination dots are clickable, and it pauses/stops appropriately when `prefers-reduced-motion` is enabled
- [ ] Scroll-reveal animations (GSAP) fire once per element, don't re-trigger oddly on scroll-up, and are skipped entirely with `prefers-reduced-motion: reduce`
- [ ] Newsletter form at the bottom submits via AJAX and shows a success/error message without a page reload
- [ ] If the homepage is built with Elementor instead, it renders the Elementor content with no leftover theme markup

## 3. Header & navigation

- [ ] Logo displays (uploaded logo or text wordmark fallback)
- [ ] Primary menu displays with working links; a menu item with children + the `mega-menu` CSS class opens a full dropdown panel on hover
- [ ] Header becomes solid/opaque on scroll (front page transparent-over-hero behavior); solid immediately on all other pages
- [ ] Search icon opens the overlay, typing + submitting returns results, Escape and the close button both dismiss it
- [ ] Wishlist icon shows the current count and updates live when items are added/removed
- [ ] Cart icon shows the current item count and links to the cart page
- [ ] Mobile menu (hamburger) opens as an off-canvas panel, traps focus reasonably, and closes via the X button, backdrop click, and Escape
- [ ] Announcement bar shows/hides correctly based on Customizer → Announcement Bar toggle, and its link (if set) works

## 4. Shop / product archive

- [ ] Shop page has a visible `<h1>` page title
- [ ] Product grid displays real products with correct images, prices, ratings, and Sale/New/Sold Out badges
- [ ] Sort dropdown (price, popularity, latest) changes the product order
- [ ] Result count text is accurate
- [ ] Pagination works past the first page
- [ ] Shop Sidebar widgets (price filter, category filter, attribute filter) filter the grid correctly if configured
- [ ] Wishlist heart icon on each card toggles and persists (reload the page — item stays wishlisted)
- [ ] Quick View icon opens a modal with correct product summary, price, and an add-to-cart control
- [ ] Add-to-cart button on a card adds the item via AJAX and the header cart count updates without a full reload

## 5. Product category archive

- [ ] Category archive shows only products in that category
- [ ] Category `<h1>` shows the correct category name
- [ ] Breadcrumbs show Home → Shop → Category

## 6. Single product page

- [ ] Product gallery displays with zoom/lightbox/slider behavior (WooCommerce core gallery features, declared via `add_theme_support`)
- [ ] Price, sale price (with strikethrough original), and stock status display correctly
- [ ] Variable products show attribute/variation selectors and update price on selection
- [ ] Add to cart (with quantity selector) works and shows a success message or updates the cart count
- [ ] Product tabs (description, additional information, reviews) work and the review form submits
- [ ] Related products section shows real related products in the theme's card style
- [ ] Upsell products (if configured on the product) display above the summary
- [ ] Breadcrumbs show Home → Shop → Category → Product Name

## 7. Cart

- [ ] Cart page lists all added items with correct thumbnail, name, price, and quantity
- [ ] Changing quantity updates line and cart totals
- [ ] Removing an item updates the cart immediately
- [ ] Cross-sell products display below the cart table
- [ ] "Proceed to Checkout" navigates to the checkout page
- [ ] Empty-cart state displays a clear message and a link back to the shop

## 8. Checkout

- [ ] Billing/shipping fields render with the theme's input styling and validate required fields
- [ ] Order summary reflects the actual cart contents and totals, including shipping and any taxes
- [ ] Available payment methods (as configured in WooCommerce → Settings → Payments) display and can be selected
- [ ] Coupon field (if enabled in WooCommerce settings) works
- [ ] Placing a test order (use a sandbox/test payment gateway) completes successfully and redirects to the order-received page

## 9. My Account

- [ ] Login and registration forms work (registration must be enabled in WooCommerce → Settings → Accounts & Privacy)
- [ ] Dashboard shows a welcome message and recent orders
- [ ] Orders tab lists past orders with correct statuses and links to order detail
- [ ] Addresses tab allows editing billing/shipping addresses
- [ ] Account Details tab allows changing name, email, and password
- [ ] Logout works and returns to the login form

## 10. Wishlist page

- [ ] Page with the "Wishlist" template assigned shows all wishlisted products
- [ ] Empty state shows when nothing is wishlisted, with a link to the shop
- [ ] Items persist across a logged-out session (cookie-based) and merge into the account on login

## 11. Blog

- [ ] Blog archive lists posts with featured image, category, excerpt, and reading time
- [ ] Pagination works past the first page
- [ ] Single post shows full content, author box, tags, and previous/next post links
- [ ] Comment form submits and (after moderation, if enabled) the comment appears threaded correctly
- [ ] Blog Sidebar widgets display correctly

## 12. Search & 404

- [ ] Site search returns a mix of matching posts/products (or products-only, depending on where search was triggered from)
- [ ] Empty search results show a clear "nothing found" message with a working search box
- [ ] Visiting a non-existent URL shows the custom 404 page with working "Back to Home" / "Continue Shopping" buttons and a search box

## 13. Pages / Contact / generic content

- [ ] A plain WordPress Page (not built with Elementor) renders with the theme's page template — title, featured image (if set), and content styled consistently
- [ ] The same page built with Elementor instead renders the Elementor content with no double-title or leftover theme chrome

## 14. Elementor **(Elementor Pro required for Theme Builder items)**

- [ ] Free Elementor: editing any page loads the editor without errors and saves/publishes correctly
- [ ] **(Pro)** Theme Builder → Header template can be created, assigned, and correctly replaces the theme's default header site-wide
- [ ] **(Pro)** Theme Builder → Footer template works the same way
- [ ] **(Pro)** Theme Builder → Single Post template applies to blog posts and can use dynamic tags (title, featured image, content, author, date)
- [ ] **(Pro)** Theme Builder → Archive template applies to blog/category archives
- [ ] **(Pro)** Theme Builder → 404 template applies to not-found pages
- [ ] Elementor widgets preview at the correct content width (theme declares content width for the editor)
- [ ] **(Pro + WooCommerce Builder)** Single Product / Shop Archive templates, if used, render correctly alongside the theme's WooCommerce hooks

## 15. Responsive layout

- [ ] Test at common breakpoints: 375px (mobile), 768px (tablet), 1024px (small desktop), 1440px+ (desktop)
- [ ] No horizontal scroll/overflow at any breakpoint
- [ ] Mobile menu replaces desktop nav below the `lg` breakpoint
- [ ] Product grids reflow correctly (2 → 3 → 4 columns) across breakpoints
- [ ] Tap targets (buttons, wishlist/quick-view icons) are large enough on touch devices

## 16. Accessibility

- [ ] Keyboard-only navigation can reach and operate the header, mega-menu, mobile menu, search overlay, and quick-view modal
- [ ] Visible focus states appear on all interactive elements
- [ ] Skip-to-content link appears on Tab from a fresh page load and jumps to `#primary`
- [ ] Images have meaningful alt text (product images pull from Media Library alt text — fill these in when uploading)
- [ ] Heading hierarchy is logical per page (one `<h1>`, no skipped levels) — verify with a browser extension (e.g. HeadingsMap) on each page type
- [ ] Color contrast passes WCAG AA for body text and buttons (spot-check with a contrast checker if you change the default brand colors)
- [ ] Run an automated pass (axe DevTools, Lighthouse Accessibility) on Home, Shop, Single Product, and Blog

## 17. SEO

- [ ] View source: `<title>`, meta description, canonical, Open Graph, and Twitter Card tags are present on Home, Shop, a Product, and a Blog post (skipped automatically if Yoast/Rank Math/AIOSEO is active — verify that plugin's output instead)
- [ ] JSON-LD (Organization, WebSite, BreadcrumbList) validates in [Google's Rich Results Test](https://search.google.com/test/rich-results) or Schema.org validator
- [ ] Breadcrumbs are present and correct on every non-homepage template
- [ ] `robots` meta correctly noindexes internal search results and 404 pages (unless an SEO plugin overrides it)
- [ ] XML sitemap (from WooCommerce, Yoast, or WordPress core) includes products, posts, and pages

## 18. Performance

- [ ] Run Lighthouse (or PageSpeed Insights) on Home and a Product page — check Performance, Accessibility, Best Practices, SEO scores
- [ ] Confirm Swiper only loads on the homepage (Network tab — should NOT load on single product/blog post pages)
- [ ] Confirm images use `loading="lazy"` below the fold and the first few above-the-fold images don't lazy-load
- [ ] GTmetrix/WebPageTest: check for render-blocking resources and total page weight
- [ ] A caching plugin is installed and configured for production

## 19. Cross-browser

- [ ] Chrome, Firefox, Safari (desktop) — layout, animations, and interactions match
- [ ] Mobile Safari (iOS) and Chrome (Android) — touch interactions, mobile menu, and modals work correctly

## 20. Security basics

- [ ] `WP_DEBUG_DISPLAY` is set to `false` in production (`wp-config.php`)
- [ ] All plugins and WordPress core are kept up to date
- [ ] Ajax endpoints (wishlist toggle, quick view, newsletter) reject requests with an invalid/missing nonce (try replaying a request with an old nonce)
</content>
