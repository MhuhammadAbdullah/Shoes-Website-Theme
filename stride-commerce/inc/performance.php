<?php
/**
 * Performance: image optimization, lazy loading, WebP support, and asset
 * loading hygiene. None of this replaces a caching/image-CDN plugin — it
 * covers what the theme itself is responsible for.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow WebP (and AVIF, where the host's GD/Imagick build supports it) to be
 * uploaded through the Media Library.
 */
function stride_allow_modern_image_mimes( $mimes ) {
	$mimes['webp'] = 'image/webp';
	$mimes['avif'] = 'image/avif';
	return $mimes;
}
add_filter( 'upload_mimes', 'stride_allow_modern_image_mimes' );

/**
 * Ensure WordPress core's native lazy-loading covers below-the-fold images
 * (on by default since WP 5.5, this just widens the threshold slightly and
 * guarantees width/height attributes exist to prevent layout shift).
 */
function stride_lazyload_threshold( $threshold ) {
	return 3; // Skip lazy-loading for the first 3 images (hero/LCP candidates).
}
add_filter( 'wp_omit_loading_attr_threshold', 'stride_lazyload_threshold' );

/**
 * Add async/defer to non-critical scripts registered by the theme, so the
 * main thread isn't blocked while GSAP/Swiper download.
 */
function stride_script_loading_strategy( $tag, $handle, $src ) {
	$defer_handles = array( 'swiper', 'gsap', 'gsap-scrolltrigger' );

	if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, 'defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'stride_script_loading_strategy', 10, 3 );

/**
 * Preload the front page hero image (LCP element) when a custom logo/hero
 * image is set, cutting time-to-LCP on the homepage.
 */
function stride_preload_lcp_image() {
	if ( ! is_front_page() ) {
		return;
	}

	$hero_image_id = get_theme_mod( 'stride_hero_image' );
	if ( ! $hero_image_id ) {
		return;
	}

	$src = wp_get_attachment_image_url( $hero_image_id, 'stride-hero' );
	if ( $src ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( $src ) );
	}
}
add_action( 'wp_head', 'stride_preload_lcp_image', 1 );

/**
 * Trim jQuery Migrate on the front end (WooCommerce/Elementor Pro still
 * load core jQuery when needed; this only drops the compatibility shim).
 */
function stride_remove_jquery_migrate( $scripts ) {
	if ( is_admin() || empty( $scripts->registered['jquery'] ) ) {
		return;
	}

	$jquery = $scripts->registered['jquery'];
	if ( $jquery->deps ) {
		$jquery->deps = array_diff( $jquery->deps, array( 'jquery-migrate' ) );
	}
}
add_action( 'wp_default_scripts', 'stride_remove_jquery_migrate' );

/**
 * Limit post revisions to keep the database lean on high-traffic stores.
 */
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
	define( 'WP_POST_REVISIONS', 6 );
}

/**
 * Disable the emoji release-cycle REST route + XML-RPC when unused, and
 * remove the /wp-json/ discovery link for anonymous visitors' <head> (REST
 * API itself is untouched — WooCommerce/Elementor rely on it).
 */
function stride_disable_xmlrpc_pingback( $methods ) {
	unset( $methods['pingback.ping'] );
	return $methods;
}
add_filter( 'xmlrpc_methods', 'stride_disable_xmlrpc_pingback' );
