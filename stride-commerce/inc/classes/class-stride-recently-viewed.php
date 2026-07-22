<?php
/**
 * "Recently Viewed" product tracker, backed by a cookie so it works for
 * both guests and logged-in shoppers without a database write on every
 * page view.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Stride_Recently_Viewed {

	const COOKIE_NAME = 'stride_recently_viewed';
	const MAX_ITEMS   = 12;

	/**
	 * Hook into single product view to record the product.
	 */
	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'track' ) );
	}

	/**
	 * Record the currently viewed product in the cookie.
	 */
	public static function track() {
		if ( ! function_exists( 'is_product' ) || ! is_product() || headers_sent() ) {
			return;
		}

		$product_id = get_the_ID();
		$items      = self::get_items();

		$items = array_values( array_diff( $items, array( $product_id ) ) );
		array_unshift( $items, $product_id );
		$items = array_slice( $items, 0, self::MAX_ITEMS );

		setcookie(
			self::COOKIE_NAME,
			implode( ',', $items ),
			array(
				'expires'  => time() + ( DAY_IN_SECONDS * 30 ),
				'path'     => COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => COOKIE_DOMAIN,
				'secure'   => is_ssl(),
				'httponly' => false,
				'samesite' => 'Lax',
			)
		);
	}

	/**
	 * Get recently viewed product IDs, optionally excluding one (e.g. the
	 * product currently being displayed).
	 *
	 * @param int $exclude_id Product ID to exclude.
	 * @return int[]
	 */
	public static function get_items( $exclude_id = 0 ) {
		if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
			return array();
		}

		$raw   = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
		$items = array_filter( array_map( 'absint', explode( ',', $raw ) ) );

		if ( $exclude_id ) {
			$items = array_diff( $items, array( absint( $exclude_id ) ) );
		}

		return array_values( $items );
	}
}
Stride_Recently_Viewed::init();
