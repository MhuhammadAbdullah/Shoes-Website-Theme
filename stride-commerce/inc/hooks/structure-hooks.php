<?php
/**
 * Structural hooks: body classes, excerpt tuning, menu fallbacks, comment
 * form styling, and head cleanup. Kept separate from setup.php so each file
 * stays focused on one concern.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add useful, styleable body classes (page slug, WooCommerce context, header
 * transparency flag for the hero).
 */
function stride_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'is-archive';
	}
	if ( is_front_page() ) {
		$classes[] = 'has-transparent-header';
	}
	if ( function_exists( 'is_shop' ) && stride_is_shop_context() ) {
		$classes[] = 'is-shop';
	}
	if ( ! has_nav_menu( 'primary' ) ) {
		$classes[] = 'no-primary-menu';
	}
	return $classes;
}
add_filter( 'body_class', 'stride_body_classes' );

/**
 * Trim the default excerpt length site-wide; template parts that need a
 * different length call stride_excerpt( $n ) directly instead.
 */
function stride_excerpt_length( $length ) {
	return is_front_page() ? 18 : 32;
}
add_filter( 'excerpt_length', 'stride_excerpt_length' );

function stride_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'stride_excerpt_more' );

/**
 * Primary nav menu args — falls back to a page list so a fresh install
 * never ships a broken header before the client has created a menu.
 */
function stride_nav_menu_args( $args ) {
	if ( 'primary' === $args['theme_location'] && ! has_nav_menu( 'primary' ) ) {
		$args['items_wrap'] = '<ul id="%1$s" class="%2$s">' . stride_fallback_menu_items() . '</ul>';
	}
	return $args;
}
add_filter( 'wp_nav_menu_args', 'stride_nav_menu_args' );

/**
 * Plain <li> markup used by the primary-menu fallback above.
 */
function stride_fallback_menu_items() {
	$pages = get_pages( array( 'sort_column' => 'menu_order', 'number' => 6 ) );
	$html  = '';
	foreach ( $pages as $page ) {
		$html .= sprintf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( $page->post_title ) );
	}
	return $html;
}

/**
 * Comment form field styling (keeps markup Tailwind-friendly without a
 * plugin dependency).
 */
function stride_comment_form_defaults( $defaults ) {
	$defaults['class_submit']     = 'btn-primary';
	$defaults['comment_field']    = '<p class="comment-form-comment"><label for="comment" class="sr-only">' . esc_html__( 'Comment', 'stride-commerce' ) . '</label><textarea class="stride-input" id="comment" name="comment" rows="6" placeholder="' . esc_attr__( 'Write your comment…', 'stride-commerce' ) . '" required></textarea></p>';
	$defaults['fields']['author'] = '<p class="comment-form-author"><label for="author" class="sr-only">' . esc_html__( 'Name', 'stride-commerce' ) . '</label><input class="stride-input" id="author" name="author" type="text" placeholder="' . esc_attr__( 'Name *', 'stride-commerce' ) . '" required></p>';
	$defaults['fields']['email']  = '<p class="comment-form-email"><label for="email" class="sr-only">' . esc_html__( 'Email', 'stride-commerce' ) . '</label><input class="stride-input" id="email" name="email" type="email" placeholder="' . esc_attr__( 'Email *', 'stride-commerce' ) . '" required></p>';
	return $defaults;
}
add_filter( 'comment_form_defaults', 'stride_comment_form_defaults' );

/**
 * Head cleanup: strip emoji script/styles and the WP version generator tag
 * (minor performance + security-through-obscurity win, zero UX cost).
 */
function stride_head_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
}
add_action( 'init', 'stride_head_cleanup' );
