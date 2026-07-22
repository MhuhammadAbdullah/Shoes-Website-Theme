# Shoes-Website-Theme

**Stride Commerce** — a production-ready, custom WordPress theme for premium footwear/ecommerce brands. Fully compatible with WooCommerce and Elementor Pro.

The theme lives in [`stride-commerce/`](./stride-commerce). See [`stride-commerce/readme.txt`](./stride-commerce/readme.txt) for installation, requirements, and build instructions.

## Quick start

1. Copy or symlink `stride-commerce/` into a WordPress install's `wp-content/themes/` directory (or zip the folder and upload it via Appearance → Themes → Add New → Upload Theme).
2. Activate the theme, install WooCommerce, and run its setup wizard.
3. Configure branding, the homepage hero, announcement bar, social links and contact info from Appearance → Customize → **Stride Theme Options**.
4. Optionally install Elementor Pro to visually edit the header, footer, and any page/archive/single template via Theme Builder.

## Tech stack

WordPress · PHP 8+ · Tailwind CSS · vanilla JavaScript (ES modules) · GSAP · Swiper.js · WooCommerce · Elementor Pro compatible.

## Rebuilding the CSS

The compiled stylesheet is committed at `stride-commerce/assets/css/app.css`, so no build step is required to run the theme. To customize the design system:

```bash
cd stride-commerce
npm install
npm run build:css   # one-off build
npm run watch:css   # rebuild on save
```