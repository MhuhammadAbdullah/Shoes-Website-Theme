<?php
/**
 * Custom nav walker: adds Tailwind-friendly classes, dropdown/mega-menu
 * markup, and ARIA attributes for keyboard & screen-reader accessibility.
 *
 * Mega menu: add the CSS class "mega-menu" to a top-level menu item (via
 * Appearance → Menus → screen options → CSS classes) to render its children
 * in a full-width grid panel instead of a simple dropdown.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Stride_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );
		$is_top = 0 === $depth;
		$classes = $is_top
			? 'sub-menu absolute left-0 top-full z-30 mt-3 min-w-[240px] rounded-md bg-white p-2 shadow-lg ring-1 ring-inset ring-ink-900/5 opacity-0 invisible translate-y-1 transition-all duration-base ease-emphasized group-hover:opacity-100 group-hover:visible group-hover:translate-y-0'
			: 'sub-menu pl-4';
		$output .= "\n$indent<ul class=\"$classes\">\n";
	}

	/**
	 * Ends the list of after the elements are added.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "$indent</ul>\n";
	}

	/**
	 * Starts the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_mega   = in_array( 'mega-menu', $classes, true );

		$li_classes = array( 'menu-item', 'relative' );
		if ( $has_children ) {
			$li_classes[] = 'group';
		}
		if ( 0 === $depth ) {
			$li_classes[] = 'nav-menu-item';
		}

		$class_names = implode( ' ', array_filter( $li_classes ) );

		$output .= $indent . '<li class="' . esc_attr( $class_names ) . ( $is_mega ? ' is-mega-menu' : '' ) . '">';

		$atts = array();
		$atts['href']  = ! empty( $item->url ) ? $item->url : '';
		$atts['class'] = 0 === $depth
			? 'nav-link inline-flex items-center gap-1 py-2 text-sm font-semibold text-ink-900 hover:text-primary-700 transition-colors'
			: 'block rounded-sm px-3 py-2 text-sm text-ink-700 hover:bg-primary-50 hover:text-primary-700 transition-colors';

		if ( $has_children && 0 === $depth ) {
			$atts['aria-haspopup'] = 'true';
			$atts['aria-expanded'] = 'false';
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' !== $value ) {
				$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$item_output  = isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . esc_html( $title ) . ( isset( $args->link_after ) ? $args->link_after : '' );
		if ( $has_children && 0 === $depth ) {
			$item_output .= '<svg class="h-3 w-3 mt-0.5 transition-transform group-hover:rotate-180" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		}
		$item_output .= '</a>';
		$item_output .= isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}
