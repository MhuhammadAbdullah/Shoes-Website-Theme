<?php
/**
 * Desktop primary navigation (mega-menu aware — see Stride_Nav_Walker).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'container'      => false,
		'menu_class'     => 'nav-menu flex items-center gap-7',
		'walker'         => new Stride_Nav_Walker(),
		'fallback_cb'    => 'stride_fallback_primary_menu',
	)
);
