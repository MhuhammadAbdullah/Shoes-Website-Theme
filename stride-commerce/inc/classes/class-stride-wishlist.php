<?php
/**
 * Lightweight wishlist controller — no plugin dependency.
 *
 * Storage: logged-in users get a user-meta array; guests get a signed
 * cookie (`stride_wishlist`) so the list survives across sessions without
 * needing an account. Ajax add/remove is handled in inc/ajax.php, which
 * calls into this class; front-end wiring lives in assets/js/main.js.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Stride_Wishlist {

	const COOKIE_NAME = 'stride_wishlist';
	const META_KEY    = '_stride_wishlist';

	/**
	 * Get the current visitor's wishlist product IDs.
	 *
	 * @return int[]
	 */
	public static function get_items() {
		if ( is_user_logged_in() ) {
			$items = get_user_meta( get_current_user_id(), self::META_KEY, true );
			return is_array( $items ) ? array_map( 'absint', $items ) : array();
		}

		if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
			return array();
		}

		$raw = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
		$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
		return array_values( array_unique( $ids ) );
	}

	/**
	 * Toggle a product in/out of the wishlist. Returns the new state.
	 *
	 * @param int $product_id Product/post ID.
	 * @return bool True if now in wishlist, false if removed.
	 */
	public static function toggle( $product_id ) {
		$product_id = absint( $product_id );
		$items      = self::get_items();
		$in_list    = in_array( $product_id, $items, true );

		if ( $in_list ) {
			$items = array_values( array_diff( $items, array( $product_id ) ) );
		} else {
			$items[] = $product_id;
		}

		self::save( $items );

		return ! $in_list;
	}

	/**
	 * Persist the wishlist for the current visitor.
	 *
	 * @param int[] $items Product IDs.
	 */
	protected static function save( $items ) {
		$items = array_values( array_unique( array_map( 'absint', $items ) ) );

		if ( is_user_logged_in() ) {
			update_user_meta( get_current_user_id(), self::META_KEY, $items );
			return;
		}

		if ( headers_sent() ) {
			return;
		}

		setcookie(
			self::COOKIE_NAME,
			implode( ',', $items ),
			array(
				'expires'  => time() + ( DAY_IN_SECONDS * 90 ),
				'path'     => COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => COOKIE_DOMAIN,
				'secure'   => is_ssl(),
				'httponly' => false,
				'samesite' => 'Lax',
			)
		);
	}

	/**
	 * Count of items in the wishlist — used for the header badge.
	 */
	public static function count() {
		return count( self::get_items() );
	}

	/**
	 * On login, merge the guest cookie wishlist into the user's saved list
	 * so items added pre-login aren't lost.
	 */
	public static function merge_on_login( $user_login, $user ) {
		if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
			return;
		}

		$raw        = sanitize_text_field( wp_unslash( $_COOKIE[ self::COOKIE_NAME ] ) );
		$guest_ids  = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
		$saved_ids  = get_user_meta( $user->ID, self::META_KEY, true );
		$saved_ids  = is_array( $saved_ids ) ? $saved_ids : array();
		$merged_ids = array_values( array_unique( array_merge( $saved_ids, $guest_ids ) ) );

		update_user_meta( $user->ID, self::META_KEY, $merged_ids );
	}
}
add_action( 'wp_login', array( 'Stride_Wishlist', 'merge_on_login' ), 10, 2 );
