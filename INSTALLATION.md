# Installing Stride Commerce

This guide walks through installing the theme on a real WordPress site, from a clean install through a fully configured storefront.

## Requirements

| Requirement | Version |
|---|---|
| WordPress | 6.4 or later |
| PHP | 8.0 or later |
| MySQL / MariaDB | Whatever your WordPress version requires |
| [WooCommerce](https://wordpress.org/plugins/woocommerce/) | Required — powers the shop, cart, checkout, and product data |
| [Elementor](https://wordpress.org/plugins/elementor/) | Optional — needed only if you want to visually edit pages |
| [Elementor Pro](https://elementor.com/pro/) | Optional — needed only for the Theme Builder (visual header/footer/single/archive editing) |

The theme works standalone without Elementor or Elementor Pro — every page, the shop, and the blog render from the theme's own templates out of the box.

## 1. Install the theme

**Option A — Upload as a zip**
1. Zip the `stride-commerce/` folder (the zip's root must contain `style.css`, not a nested folder).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the zip, click **Install Now**, then **Activate**.

**Option B — Upload via FTP/SFTP/hosting file manager**
1. Copy the entire `stride-commerce/` folder into `wp-content/themes/`.
2. In WordPress: **Appearance → Themes**, find **Stride Commerce**, click **Activate**.

## 2. Install and configure WooCommerce

1. **Plugins → Add New**, search "WooCommerce", install and activate.
2. Run through the WooCommerce setup wizard — it will automatically create the **Shop**, **Cart**, **Checkout**, and **My Account** pages and assign them under **WooCommerce → Settings → Advanced → Page setup**.
3. Add at least one product category and a handful of products so the shop grid, homepage product rail, and category pages have content (Products → Add New; set a **Featured Image**, assign a **Product Category**, and optionally mark it **Featured** under the Publish box — featured products populate the homepage "Best Sellers" rail).
4. To use the badge system: products created within the last 21 days automatically show a "New" badge; any product with a sale price automatically shows a "Sale" badge (both filterable — see `inc/woocommerce.php`).

## 3. Set up the homepage

1. **Settings → Reading**, set "Your homepage displays" to **A static page**.
2. Create a new Page (any title, content can stay empty) and set it as the **Homepage**.
3. That's it — `front-page.php` renders the full premium homepage (hero, categories, featured products, features, technology, membership CTA, testimonials, blog) automatically for any page assigned as the homepage, as long as that page hasn't been built with Elementor.
4. To customize the hero: **Appearance → Customize → Stride Theme Options → Homepage Hero** (headline, subheading, CTA buttons, hero image, stat line).

## 4. Configure the Customizer

Go to **Appearance → Customize → Stride Theme Options** and set:

- **Brand Colors** — primary, secondary, accent, success, warning, surface. These drive both the theme's CSS and are exposed as CSS custom properties for Elementor/child-theme use.
- **Typography** — body and heading font (Manrope/Sora/Inter/Poppins/Space Grotesk).
- **Announcement Bar** — enable/disable, text, optional link.
- **Contact Information** — phone, email, address (shown in the footer and mobile menu).
- **Social Links** — Instagram, Facebook, X, YouTube, TikTok (shown in the footer, hidden automatically when empty).
- **Footer** — brand statement and copyright line.
- **Homepage Hero** — see step 3.

Set your **Site Identity → Logo** here too (Appearance → Customize → Site Identity); if no logo is uploaded, the theme falls back to a styled text wordmark.

## 5. Set up menus

**Appearance → Menus**, create and assign menus to:

| Location | Purpose |
|---|---|
| Primary Menu | Desktop header navigation (supports a mega-menu — add the CSS class `mega-menu` to a top-level item with children, via Screen Options → CSS Classes) |
| Mobile Menu | Off-canvas mobile nav (falls back to Primary Menu if not set) |
| Footer — Shop | First footer column |
| Footer — Customer Care | Second footer column |
| Footer — Company | Third footer column |

## 6. Optional: enable the Wishlist page

1. Create a new Page (e.g. titled "Wishlist").
2. In the editor's **Page Attributes** panel, set **Template** to **Wishlist**.
3. Publish it. The header's wishlist icon already links to `/wishlist/` — set the page's permalink slug to `wishlist` to match, or update the link via a child theme if you use a different slug.

## 7. Optional: Elementor / Elementor Pro

- **Free Elementor**: install and activate it, then edit any page with Elementor as normal — `page.php` and `front-page.php` both detect Elementor-built content and hand off rendering to it automatically.
- **Elementor Pro**: install, activate, and license it, then go to **Templates → Theme Builder** to build a Header, Footer, Single Post, Archive, or 404 template and assign display conditions. The theme registers all of these locations automatically (see `inc/elementor/elementor-compat.php`) — no further theme configuration needed.
- **WooCommerce Builder** (Elementor Pro): if you have the WooCommerce Builder module, it manages Single Product/Shop Archive templates itself; the theme's `woocommerce.php` wrapper and hooks stay compatible either way.

## 8. Widget areas

**Appearance → Widgets** exposes:

- **Blog Sidebar** — shown on single posts and blog archives.
- **Shop Sidebar** — shown on the shop and product category pages (add WooCommerce's built-in "Filter Products by Price", "Product Categories", or "Filter by Attribute" widgets here).
- **Footer Column 1 / 2 / 3** — optional; if left empty, each column falls back to its matching nav menu (Footer — Shop / Customer Care / Company) automatically.

## 9. Performance & production checklist

- A CDN/caching plugin (e.g. WP Rocket, W3 Total Cache) is recommended for production, as with any WordPress theme.
- The compiled stylesheet (`assets/css/app.css`) is already minified and committed — no build step is required to run the theme.
- If you customize the design system (colors, spacing, new component classes) in `assets/css/tailwind-src.css` or `tailwind.config.js`, rebuild with:
  ```bash
  cd stride-commerce
  npm install
  npm run build:css
  ```
- Enable an image optimization plugin or your host's WebP conversion — the theme already declares WebP/AVIF upload support and uses responsive image sizes throughout.

## Troubleshooting

- **Shop page looks unstyled / WooCommerce notices about templates**: make sure WooCommerce is active and you ran its setup wizard so the Shop/Cart/Checkout/My Account pages exist.
- **Header/footer look default instead of custom Elementor design**: confirm the Elementor Pro Theme Builder template's display conditions actually match the page you're viewing (Theme Builder → your template → Edit → Conditions).
- **Mega-menu not showing as a full panel**: confirm the top-level menu item has the `mega-menu` CSS class (Appearance → Menus → Screen Options → enable "CSS Classes") and has child items.
- **Colors not updating**: hard-refresh (colors are injected as CSS custom properties in `<head>`; some caching plugins cache this fragment — exclude the front page from full-page cache while testing, or purge cache after a Customizer save).
</content>
