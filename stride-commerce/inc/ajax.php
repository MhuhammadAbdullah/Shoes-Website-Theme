<?php
/**
 * Ajax endpoints for wishlist, quick view, and newsletter signup. All
 * theme Ajax actions are namespaced `stride_` and protected by a nonce
 * generated in inc/enqueue.php (StrideData.nonce).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Toggle a product in the wishlist.
 */
function stride_ajax_toggle_wishlist() {
	check_ajax_referer( 'stride-wishlist', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid product.', 'stride-commerce' ) ), 400 );
	}

	$in_wishlist = Stride_Wishlist::toggle( $product_id );

	wp_send_json_success(
		array(
			'inWishlist' => $in_wishlist,
			'count'      => Stride_Wishlist::count(),
			'message'    => $in_wishlist
				? __( 'Added to wishlist', 'stride-commerce' )
				: __( 'Removed from wishlist', 'stride-commerce' ),
		)
	);
}
add_action( 'wp_ajax_stride_toggle_wishlist', 'stride_ajax_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_stride_toggle_wishlist', 'stride_ajax_toggle_wishlist' );

/**
 * Quick View: render a compact product summary for the modal.
 */
function stride_ajax_quick_view() {
	check_ajax_referer( 'stride-ajax', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Shop unavailable.', 'stride-commerce' ) ), 400 );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product    = wc_get_product( $product_id );

	if ( ! $product ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'stride-commerce' ) ), 404 );
	}

	ob_start();
	global $post;
	$post = get_post( $product_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	setup_postdata( $post );
	get_template_part( 'template-parts/content/quick-view', null, array( 'product' => $product ) );
	wp_reset_postdata();
	$html = ob_get_clean();

	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_stride_quick_view', 'stride_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_stride_quick_view', 'stride_ajax_quick_view' );

/**
 * Newsletter signup — stores the email as a lead if no ESP plugin is wired
 * up yet (via the `stride_newsletter_signup` action, so a child theme or
 * mu-plugin can hook in Mailchimp/Klaviyo/etc. without touching this file).
 */
function stride_ajax_newsletter_signup() {
	check_ajax_referer( 'stride-ajax', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'stride-commerce' ) ), 400 );
	}

	/**
	 * Fires when a visitor submits the newsletter form, so an ESP
	 * integration (Mailchimp, Klaviyo, ActiveCampaign…) can hook in.
	 *
	 * @param string $email Subscriber email address.
	 */
	do_action( 'stride_newsletter_signup', $email );

	wp_send_json_success( array( 'message' => __( 'Thanks — you are on the list!', 'stride-commerce' ) ) );
}
add_action( 'wp_ajax_stride_newsletter_signup', 'stride_ajax_newsletter_signup' );
add_action( 'wp_ajax_nopriv_stride_newsletter_signup', 'stride_ajax_newsletter_signup' );
