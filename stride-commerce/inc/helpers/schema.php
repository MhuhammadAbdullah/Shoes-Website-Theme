<?php
/**
 * Structured data (schema.org JSON-LD) — Organization, WebSite/SearchAction,
 * BreadcrumbList (via helpers/template-tags), and Product/Article are handled
 * inline in their respective templates. This file covers the site-wide graph.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output the Organization + WebSite JSON-LD graph in <head> on every page.
 */
function stride_output_site_schema() {
	$logo = get_theme_mod( 'custom_logo' ) ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : '';

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type' => 'Organization',
				'@id'   => home_url( '/#organization' ),
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
				'logo'  => $logo ? $logo : '',
				'sameAs' => array_values(
					array_filter(
						array(
							stride_get_option( 'social_instagram' ),
							stride_get_option( 'social_facebook' ),
							stride_get_option( 'social_twitter' ),
							stride_get_option( 'social_youtube' ),
							stride_get_option( 'social_tiktok' ),
						)
					)
				),
			),
			array(
				'@type'           => 'WebSite',
				'@id'             => home_url( '/#website' ),
				'url'             => home_url( '/' ),
				'name'            => get_bloginfo( 'name' ),
				'publisher'       => array( '@id' => home_url( '/#organization' ) ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => array(
						'@type'       => 'EntryPoint',
						'urlTemplate' => home_url( '/?s={search_term_string}' ),
					),
					'query-input' => 'required name=search_term_string',
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $graph ) . '</script>' . "\n";
}
add_action( 'wp_head', 'stride_output_site_schema' );

/**
 * BreadcrumbList JSON-LD, mirroring the visual breadcrumbs in stride_breadcrumbs().
 */
function stride_output_breadcrumb_schema() {
	if ( is_front_page() ) {
		return;
	}

	$items    = array();
	$position = 1;

	$items[] = array(
		'@type'    => 'ListItem',
		'position' => $position++,
		'name'     => __( 'Home', 'stride-commerce' ),
		'item'     => home_url( '/' ),
	);

	if ( is_singular() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position++,
			'name'     => get_the_title(),
			'item'     => get_permalink(),
		);
	} elseif ( is_category() || is_tag() || is_product_category() ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $position++,
			'name'     => single_term_title( '', false ),
			'item'     => get_term_link( get_queried_object() ),
		);
	}

	if ( count( $items ) < 2 ) {
		return;
	}

	$schema = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'stride_output_breadcrumb_schema' );
