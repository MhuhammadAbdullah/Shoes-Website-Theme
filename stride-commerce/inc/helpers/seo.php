<?php
/**
 * Lightweight, dependency-free SEO output: meta description, canonical,
 * Open Graph & Twitter Card tags. Automatically steps aside if Yoast SEO,
 * Rank Math, or All in One SEO is active so tags are never duplicated.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect a known SEO plugin so the theme doesn't fight it for control of
 * meta description / OG / Twitter tags.
 */
function stride_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| class_exists( 'RankMath' )
		|| defined( 'AIOSEO_VERSION' )
		|| class_exists( 'All_in_One_SEO_Pack' );
}

/**
 * Build a plain-text description for the current view.
 */
function stride_get_meta_description() {
	if ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	} elseif ( is_singular() ) {
		$description = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ), 30 );
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$description = wp_strip_all_tags( term_description() );
	} elseif ( is_category() || is_tag() ) {
		$description = wp_strip_all_tags( term_description() );
	} else {
		$description = get_bloginfo( 'description' );
	}

	return trim( wp_strip_all_tags( $description ) );
}

/**
 * Output <meta name="description">, canonical, OG and Twitter Card tags.
 */
function stride_output_seo_meta() {
	if ( stride_has_seo_plugin() ) {
		return;
	}

	$description = stride_get_meta_description();
	$title       = wp_get_document_title();
	$url         = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : ( is_home() ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ) );
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	} elseif ( function_exists( 'is_product' ) && is_product() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	} elseif ( get_theme_mod( 'custom_logo' ) ) {
		$image = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'large' );
	}

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";

	// Open Graph.
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}

	// Twitter Card.
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'stride_output_seo_meta', 2 );

/**
 * Ensure noindex on internal search & 404 to avoid thin-content indexing,
 * unless an SEO plugin already governs robots output.
 */
function stride_robots_meta( $robots ) {
	if ( stride_has_seo_plugin() ) {
		return $robots;
	}
	if ( is_search() || is_404() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = false;
	}
	return $robots;
}
add_filter( 'wp_robots', 'stride_robots_meta' );
