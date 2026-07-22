<?php
/**
 * Shop sidebar — product filters. Populate via Appearance → Widgets →
 * "Shop Sidebar" with WooCommerce's built-in Filter by Price, Product
 * Categories, and Attribute Filter widgets.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="space-y-6">
	<?php if ( is_active_sidebar( 'sidebar-shop' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-shop' ); ?>
	<?php else : ?>
		<div class="stride-card p-5">
			<h3 class="font-heading text-sm font-bold text-ink-900"><?php esc_html_e( 'Categories', 'stride-commerce' ); ?></h3>
			<?php
			wp_list_categories(
				array(
					'taxonomy'   => 'product_cat',
					'title_li'   => '',
					'hide_empty' => true,
					'exclude'    => array( get_option( 'default_product_cat' ) ),
				)
			);
			?>
		</div>
	<?php endif; ?>
</div>
