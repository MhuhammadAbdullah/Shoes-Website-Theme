<?php
/**
 * Stride Commerce theme bootstrap.
 *
 * Loads every module under inc/. Each module is self-contained and hooked
 * independently, so this file only ever grows by one require line per module.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Theme version — bump on every release, used to bust cache-busted asset URLs. */
define( 'STRIDE_VERSION', '1.0.0' );
define( 'STRIDE_DIR', get_template_directory() );
define( 'STRIDE_URI', get_template_directory_uri() );

/**
 * Core setup: theme supports, menus, image sizes, sidebars.
 */
require STRIDE_DIR . '/inc/setup.php';

/**
 * Asset enqueueing (styles, scripts, GSAP, Swiper, localized data).
 */
require STRIDE_DIR . '/inc/enqueue.php';

/**
 * Customizer: colors, typography, logo, social, footer, announcement bar.
 */
require STRIDE_DIR . '/inc/customizer.php';

/**
 * Template tags & general helpers (breadcrumbs, excerpts, reading time…).
 */
require STRIDE_DIR . '/inc/helpers/template-tags.php';
require STRIDE_DIR . '/inc/helpers/schema.php';
require STRIDE_DIR . '/inc/helpers/seo.php';

/**
 * Structural hooks that build out header/footer/body regions so Elementor
 * Theme Builder (and classic child themes) can hook or replace them cleanly.
 */
require STRIDE_DIR . '/inc/hooks/structure-hooks.php';

/**
 * Custom classes (nav walker, wishlist controller, recently viewed…).
 */
require STRIDE_DIR . '/inc/classes/class-stride-nav-walker.php';
require STRIDE_DIR . '/inc/classes/class-stride-wishlist.php';
require STRIDE_DIR . '/inc/classes/class-stride-recently-viewed.php';

/**
 * WooCommerce integration — only loaded when WooCommerce is active.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require STRIDE_DIR . '/inc/woocommerce.php';
}

/**
 * Elementor & Elementor Pro compatibility layer — only loaded when present.
 */
if ( did_action( 'elementor/loaded' ) || class_exists( 'Elementor\Plugin' ) ) {
	require STRIDE_DIR . '/inc/elementor/elementor-compat.php';
}
add_action(
	'plugins_loaded',
	function () {
		if ( ( did_action( 'elementor/loaded' ) || class_exists( 'Elementor\Plugin' ) ) && ! function_exists( 'stride_elementor_register_locations' ) ) {
			require STRIDE_DIR . '/inc/elementor/elementor-compat.php';
		}
	},
	1
);

/**
 * Performance: lazy loading tweaks, WebP support, script/style optimization.
 */
require STRIDE_DIR . '/inc/performance.php';

/**
 * Ajax endpoints (wishlist, quick view, mini cart, newsletter).
 */
require STRIDE_DIR . '/inc/ajax.php';
</content>
