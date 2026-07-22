<?php
/**
 * Search bar + quick product-category pills, shown just below the hero.
 * Pulls real product categories when WooCommerce is active; otherwise
 * hides itself gracefully rather than showing placeholder junk.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	return;
}

$categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( get_option( 'default_product_cat' ) ),
		'number'     => 6,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);

if ( is_wp_error( $categories ) || empty( $categories ) ) {
	return;
}
?>
<section class="stride-container -mt-2 mb-8 lg:-mt-6">
	<div class="stride-glass flex flex-col gap-4 p-3 sm:flex-row sm:items-center">
		<?php get_search_form(); ?>
		<div class="scrollbar-none flex items-center gap-2 overflow-x-auto px-2 pb-1 sm:pb-0">
			<?php foreach ( $categories as $category ) : ?>
				<a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="inline-flex items-center gap-2 whitespace-nowrap rounded-pill bg-white px-4 py-2 text-sm font-medium text-ink-700 ring-1 ring-inset ring-ink-900/10 transition-colors hover:bg-primary-800 hover:text-white">
					<?php echo esc_html( $category->name ); ?>
				</a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="inline-flex items-center gap-2 whitespace-nowrap rounded-pill px-4 py-2 text-sm font-semibold text-primary-700 hover:underline">
				<?php esc_html_e( 'All Categories', 'stride-commerce' ); ?>
			</a>
		</div>
	</div>
</section>
