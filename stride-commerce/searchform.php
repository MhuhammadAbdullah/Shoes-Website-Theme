<?php
/**
 * Custom search form — searches products when WooCommerce is active and no
 * other post type is specified, otherwise falls back to a standard search.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$unique_id = wp_unique_id( 'stride-search-' );
?>
<form role="search" method="get" class="stride-search-form flex items-center gap-2 p-1.5" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $unique_id ); ?>" class="sr-only"><?php esc_html_e( 'Search products & articles', 'stride-commerce' ); ?></label>
	<svg class="ml-2 h-5 w-5 shrink-0 text-ink-300" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M17 17l-3.5-3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
	<input
		type="search"
		id="<?php echo esc_attr( $unique_id ); ?>"
		class="w-full border-0 bg-transparent px-1 py-2.5 text-base text-ink-900 placeholder:text-ink-300 focus:outline-none focus:ring-0"
		placeholder="<?php echo esc_attr_x( 'Search shoes, brands, articles…', 'placeholder', 'stride-commerce' ); ?>"
		value="<?php echo get_search_query() ? esc_attr( get_search_query() ) : ''; ?>"
		name="s"
	/>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<input type="hidden" name="post_type" value="product" />
	<?php endif; ?>
	<button type="submit" class="btn-primary btn-sm shrink-0">
		<?php esc_html_e( 'Search', 'stride-commerce' ); ?>
	</button>
</form>
