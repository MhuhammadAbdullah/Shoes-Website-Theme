<?php
/**
 * Asset registration & enqueueing.
 *
 * Ships a single compiled, minified, autoprefixed production stylesheet
 * (assets/css/app.css) built from the Tailwind source. GSAP and Swiper are
 * loaded from the theme's own /assets/vendor copies (no CDN dependency, no
 * jQuery) and only enqueued on templates that actually use them.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end styles & scripts.
 */
function stride_enqueue_assets() {
	$css_path = STRIDE_DIR . '/assets/css/app.css';
	$css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : STRIDE_VERSION;

	wp_enqueue_style( 'stride-fonts', stride_fonts_url(), array(), null );
	wp_enqueue_style( 'stride-app', STRIDE_URI . '/assets/css/app.css', array(), $css_ver );

	// Parent stylesheet header (kept minimal, but still enqueued for child-theme compatibility).
	wp_enqueue_style( 'stride-style', get_stylesheet_uri(), array( 'stride-app' ), STRIDE_VERSION );

	// Vendor: Swiper (homepage best-sellers rail & testimonial carousel).
	wp_register_style( 'swiper', STRIDE_URI . '/assets/vendor/swiper/swiper-bundle.min.css', array(), '14.0.6' );
	wp_register_script( 'swiper', STRIDE_URI . '/assets/vendor/swiper/swiper-bundle.min.js', array(), '14.0.6', true );

	// Vendor: GSAP + ScrollTrigger (scroll reveals, parallax, hero entrance).
	wp_register_script( 'gsap', STRIDE_URI . '/assets/vendor/gsap/gsap.min.js', array(), '3.15.0', true );
	wp_register_script( 'gsap-scrolltrigger', STRIDE_URI . '/assets/vendor/gsap/ScrollTrigger.min.js', array( 'gsap' ), '3.15.0', true );

	// Swiper only backs the homepage's product rail and testimonial carousel —
	// loading it elsewhere would ship an unused ~170KB library.
	$main_deps    = array( 'gsap', 'gsap-scrolltrigger' );
	$needs_swiper = is_front_page();
	if ( $needs_swiper ) {
		wp_enqueue_style( 'swiper' );
		wp_enqueue_script( 'swiper' );
		$main_deps[] = 'swiper';
	}

	wp_enqueue_script( 'gsap' );
	wp_enqueue_script( 'gsap-scrolltrigger' );

	// Theme's own JS, as an ES module so we can keep it dependency-free of jQuery.
	wp_enqueue_script(
		'stride-main',
		STRIDE_URI . '/assets/js/main.js',
		$main_deps,
		STRIDE_VERSION,
		true
	);
	wp_script_add_data( 'stride-main', 'type', 'module' );

	wp_localize_script(
		'stride-main',
		'StrideData',
		array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'stride-ajax' ),
			'isRtl'          => is_rtl(),
			'wishlistNonce'  => wp_create_nonce( 'stride-wishlist' ),
			'strings'        => array(
				'addedToWishlist'   => __( 'Added to wishlist', 'stride-commerce' ),
				'removedFromWishlist' => __( 'Removed from wishlist', 'stride-commerce' ),
				'quickViewError'    => __( 'Unable to load product preview.', 'stride-commerce' ),
			),
		)
	);

	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'stride_enqueue_assets' );

/**
 * Editor styles for Gutenberg, matching the front-end type scale.
 */
function stride_block_editor_assets() {
	wp_enqueue_style( 'stride-editor-fonts', stride_fonts_url(), array(), null );
}
add_action( 'enqueue_block_editor_assets', 'stride_block_editor_assets' );

/**
 * Google Fonts URL builder (kept filterable so a child theme or Customizer
 * setting can swap the family without touching enqueue logic). Loaded from
 * fonts.googleapis.com with preconnect hints — see stride_resource_hints().
 */
function stride_fonts_url() {
	$fonts = array(
		'Manrope:wght@400;500;600;700;800',
		'Sora:wght@500;600;700;800',
	);

	$query_args = array(
		'family'  => implode( '&family=', $fonts ),
		'display' => 'swap',
	);

	return apply_filters( 'stride_fonts_url', add_query_arg( $query_args, 'https://fonts.googleapis.com/css2' ) );
}

/**
 * Preload critical assets & preconnect to the font host for faster FCP/LCP.
 */
function stride_resource_hints() {
	?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php
}
add_action( 'wp_head', 'stride_resource_hints', 1 );

/**
 * Add type="module" to the main script tag (wp_script_add_data alone isn't
 * enough on older core versions that don't recognise the "type" data key).
 */
function stride_script_module_attribute( $tag, $handle ) {
	if ( 'stride-main' === $handle && false === strpos( $tag, 'type=' ) ) {
		$tag = str_replace( ' src=', ' type="module" src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'stride_script_module_attribute', 10, 2 );
