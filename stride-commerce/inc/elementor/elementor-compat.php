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
	// Registers header, footer, single, archive and 404 in one call —
	// the documented Elementor Pro Theme Builder entry point for themes.
	$elementor_theme_manager->register_all_core_location();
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
 * Register the theme's design-system colors as Elementor Global Colors on
 * activation, so editors picking colors inside Elementor stay on-brand.
 * Runs once — safe to call repeatedly, it just updates the same kit ids.
 */
function stride_sync_elementor_global_colors() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$kit_id = get_option( 'elementor_active_kit' );
	if ( ! $kit_id ) {
		return;
	}

	$kit = \Elementor\Plugin::$instance->documents->get( $kit_id );
	if ( ! $kit ) {
		return;
	}

	$system_colors = $kit->get_settings( 'system_colors' );
	if ( empty( $system_colors ) || ! is_array( $system_colors ) ) {
		return;
	}

	$brand_map = array(
		'primary'   => stride_get_option( 'color_primary' ),
		'secondary' => stride_get_option( 'color_secondary' ),
		'accent'    => stride_get_option( 'color_accent' ),
	);

	$changed = false;
	foreach ( $system_colors as &$color ) {
		if ( isset( $brand_map[ $color['_id'] ] ) && $color['color'] !== $brand_map[ $color['_id'] ] ) {
			$color['color'] = $brand_map[ $color['_id'] ];
			$changed         = true;
		}
	}
	unset( $color );

	if ( $changed ) {
		$kit->update_settings( array( 'system_colors' => $system_colors ) );
	}
}
add_action( 'customize_save_after', 'stride_sync_elementor_global_colors' );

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
