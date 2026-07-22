<?php
/**
 * Header action cluster: search, wishlist, account, cart, CTA, mobile toggle.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wishlist_count = class_exists( 'Stride_Wishlist' ) ? Stride_Wishlist::count() : 0;
$account_url    = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'myaccount' ) : admin_url( 'profile.php' );
$shop_url       = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
?>
<div class="header-actions flex items-center gap-2 sm:gap-3">

	<button type="button" class="btn-icon" data-stride-search-toggle aria-haspopup="dialog" aria-expanded="false" aria-controls="stride-search-overlay">
		<span class="sr-only"><?php esc_html_e( 'Search', 'stride-commerce' ); ?></span>
		<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M17 17l-3.5-3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
	</button>

	<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="btn-icon relative hidden sm:inline-flex" data-stride-wishlist-link>
		<span class="sr-only"><?php esc_html_e( 'Wishlist', 'stride-commerce' ); ?></span>
		<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 17s-6.5-4-6.5-8.6C3.5 5.4 5.6 3.5 8 3.5c1 0 2 .4 2.7 1.2C11.4 3.9 12.4 3.5 13.4 3.5c2.4 0 4.5 1.9 4.5 4.9 0 4.6-6.5 8.6-6.5 8.6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
		<span class="stride-wishlist-count absolute -right-1 -top-1 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-accent text-[10px] font-bold text-white<?php echo $wishlist_count ? '' : ' hidden'; ?>"><?php echo esc_html( $wishlist_count ); ?></span>
	</a>

	<a href="<?php echo esc_url( $account_url ); ?>" class="btn-icon hidden sm:inline-flex">
		<span class="sr-only"><?php esc_html_e( 'My Account', 'stride-commerce' ); ?></span>
		<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="6.5" r="3" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 17c1-3.5 4-5 6.5-5s5.5 1.5 6.5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
	</a>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn-icon relative">
			<span class="sr-only"><?php esc_html_e( 'Cart', 'stride-commerce' ); ?></span>
			<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 6h13l-1.3 7.8a1.5 1.5 0 01-1.5 1.2H6.8a1.5 1.5 0 01-1.5-1.2L4 6zM4 6l-.6-2.5H2" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/><circle cx="8" cy="18" r="1"/><circle cx="14.5" cy="18" r="1"/></svg>
			<span class="stride-cart-count absolute -right-1 -top-1 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-primary-800 text-[10px] font-bold text-white<?php echo WC()->cart && WC()->cart->get_cart_contents_count() ? '' : ' hidden'; ?>"><?php echo WC()->cart ? esc_html( WC()->cart->get_cart_contents_count() ) : 0; ?></span>
		</a>
	<?php endif; ?>

	<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-primary hidden lg:inline-flex">
		<?php esc_html_e( 'Shop Now', 'stride-commerce' ); ?>
	</a>

	<button type="button" class="btn-icon lg:hidden" data-stride-mobile-toggle aria-haspopup="dialog" aria-expanded="false" aria-controls="stride-mobile-menu">
		<span class="sr-only"><?php esc_html_e( 'Menu', 'stride-commerce' ); ?></span>
		<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
	</button>
</div>

<div id="stride-search-overlay" class="stride-search-overlay fixed inset-0 z-50 hidden bg-primary-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site search', 'stride-commerce' ); ?>">
	<div class="stride-container pt-24 sm:pt-32">
		<div class="mx-auto max-w-2xl rounded-lg bg-white p-2 shadow-lg">
			<?php get_search_form(); ?>
		</div>
		<button type="button" class="btn-ghost mx-auto mt-6 flex" data-stride-search-close><?php esc_html_e( 'Close', 'stride-commerce' ); ?></button>
	</div>
</div>
