<?php
/**
 * Core theme setup: supports, menus, image sizes, sidebars, content width.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 */
function stride_setup() {
	// Translations.
	load_theme_textdomain( 'stride-commerce', STRIDE_DIR . '/languages' );

	// Core markup & feed supports.
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// Images.
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	set_post_thumbnail_size( 800, 800, true );

	add_image_size( 'stride-product-card', 640, 640, true );
	add_image_size( 'stride-category-card', 900, 1100, true );
	add_image_size( 'stride-hero', 1400, 1400, false );
	add_image_size( 'stride-blog-card', 720, 480, true );
	add_image_size( 'stride-thumb-sm', 160, 160, true );

	// Logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Custom background & header disabled — handled via Customizer color system instead.
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'custom-units' );

	// Block editor / full-site-editing friendliness.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );

	// WooCommerce declaration.
	add_theme_support( 'woocommerce' );
	add_theme_support(
		'wc-product-gallery-zoom'
	);
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Elementor container width (declares full support for the container experiment).
	add_theme_support( 'elementor' );

	// Menus.
	register_nav_menus(
		array(
			'primary'    => __( 'Primary Menu', 'stride-commerce' ),
			'mobile'     => __( 'Mobile Menu', 'stride-commerce' ),
			'footer-1'   => __( 'Footer — Shop', 'stride-commerce' ),
			'footer-2'   => __( 'Footer — Customer Care', 'stride-commerce' ),
			'footer-3'   => __( 'Footer — Company', 'stride-commerce' ),
			'account'    => __( 'My Account Menu', 'stride-commerce' ),
		)
	);
}
add_action( 'after_setup_theme', 'stride_setup' );

/**
 * Content width in pixels, for embeds and figures.
 */
function stride_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'stride_content_width', 1280 );
}
add_action( 'after_setup_theme', 'stride_content_width', 0 );

/**
 * Register widget areas.
 */
function stride_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'stride-commerce' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'Shown on single blog posts and blog archives.', 'stride-commerce' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Shop Sidebar', 'stride-commerce' ),
			'id'            => 'sidebar-shop',
			'description'   => __( 'Shown on the shop and product archive pages (filters, etc).', 'stride-commerce' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: %d: footer column number. */
					__( 'Footer Column %d', 'stride-commerce' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'description'   => __( 'Optional widget-driven footer column (falls back to theme defaults if empty).', 'stride-commerce' ),
				'before_widget' => '<div id="%1$s" class="widget footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="footer-widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'stride_widgets_init' );

/**
 * Register default block patterns / pattern categories used by the theme.
 */
function stride_register_pattern_categories() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}
	register_block_pattern_category(
		'stride-commerce',
		array( 'label' => __( 'Stride Commerce', 'stride-commerce' ) )
	);
}
add_action( 'init', 'stride_register_pattern_categories' );

/**
 * Fallback menu renderer when no "primary" menu has been assigned yet,
 * so the header never ships broken out of the box.
 */
function stride_fallback_primary_menu() {
	echo '<ul class="nav-menu nav-menu--primary">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 2,
		)
	);
	echo '</ul>';
}
</content>
