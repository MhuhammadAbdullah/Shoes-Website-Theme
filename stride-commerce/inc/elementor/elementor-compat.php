<?php
/**
 * Elementor & Elementor Pro compatibility layer.
 *
 * Registers Theme Builder locations (header, footer, single, archive, 404)
 * so the entire site — Home, About, Services, Shop, Contact, FAQ, Landing
 * Pages — can be designed in Elementor without any further theme changes.
 * Only loaded when Elementor is active (see functions.php).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Elementor Pro Theme Builder locations. Elementor Pro's Theme
 * Builder module reads this list to know which parts of the theme it's
 * allowed to take over; free Elementor ignores it harmlessly.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager Locations manager.
 */
function stride_elementor_register_locations( $elementor_theme_manager ) {
	// Registers header, footer, single, archive and 404 in one call — the
	// documented Elementor Pro Theme Builder entry point for themes. Guarded
	// with method_exists() so a future Elementor Pro API change degrades
	// gracefully instead of fataling on theme activation.
	if ( method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'stride_elementor_register_locations' );

/**
 * Tell Elementor's editor which content width to use so widgets preview at
 * the same width they'll render on the front end.
 */
function stride_elementor_content_width() {
	global $content_width;
	if ( isset( $content_width ) ) {
		return $content_width;
	}
	return 1280;
}
add_filter( 'elementor/frontend/content_width', 'stride_elementor_content_width' );

/**
 * Ensure WooCommerce product/shop pages built with Elementor still receive
 * WooCommerce's wrapper hooks (Elementor Pro's WooCommerce Builder module
 * handles this itself when active; this is a light safety net for setups
 * running free Elementor + WooCommerce together).
 */
function stride_elementor_woocommerce_content_width( $width ) {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		return 1320;
	}
	return $width;
}
add_filter( 'elementor/frontend/content_width', 'stride_elementor_woocommerce_content_width' );
