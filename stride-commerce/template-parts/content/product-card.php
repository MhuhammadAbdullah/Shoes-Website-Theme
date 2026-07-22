<?php
/**
 * Product card — used on the homepage, shop archive, related/upsell/
 * cross-sell loops, and search results. Expects the WooCommerce global
 * $product to be set (standard inside a WC_Query loop).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}

$hover_image_id = $product->get_gallery_image_ids() ? $product->get_gallery_image_ids()[0] : 0;
$in_wishlist    = class_exists( 'Stride_Wishlist' ) && in_array( $product->get_id(), Stride_Wishlist::get_items(), true );
?>
<div <?php wc_product_class( 'product-card group', $product ); ?> data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">

	<div class="product-card__media">
		<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php echo $product->get_image( 'stride-product-card', array( 'class' => 'is-primary' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $hover_image_id ) : ?>
				<?php echo wp_get_attachment_image( $hover_image_id, 'stride-product-card', false, array( 'class' => 'is-hover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</a>

		<div class="absolute left-3 top-3 flex flex-col gap-1.5">
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="badge-sale"><?php esc_html_e( 'Sale', 'stride-commerce' ); ?></span>
			<?php endif; ?>
			<?php if ( stride_product_is_new( $product ) ) : ?>
				<span class="badge-new"><?php esc_html_e( 'New', 'stride-commerce' ); ?></span>
			<?php endif; ?>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="badge-soldout"><?php esc_html_e( 'Sold Out', 'stride-commerce' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="absolute right-3 top-3 flex flex-col gap-2 opacity-0 transition-opacity duration-base group-hover:opacity-100">
			<button type="button" class="btn-icon h-9 w-9 bg-white/95 stride-wishlist-toggle<?php echo $in_wishlist ? ' is-active text-accent' : ''; ?>" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-pressed="<?php echo $in_wishlist ? 'true' : 'false'; ?>">
				<span class="sr-only"><?php esc_html_e( 'Add to wishlist', 'stride-commerce' ); ?></span>
				<svg class="h-4 w-4" viewBox="0 0 20 20" fill="<?php echo $in_wishlist ? 'currentColor' : 'none'; ?>" aria-hidden="true"><path d="M10 17s-6.5-4-6.5-8.6C3.5 5.4 5.6 3.5 8 3.5c1 0 2 .4 2.7 1.2C11.4 3.9 12.4 3.5 13.4 3.5c2.4 0 4.5 1.9 4.5 4.9 0 4.6-6.5 8.6-6.5 8.6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
			</button>
			<button type="button" class="btn-icon h-9 w-9 bg-white/95 stride-quick-view-trigger" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
				<span class="sr-only"><?php esc_html_e( 'Quick view', 'stride-commerce' ); ?></span>
				<svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M1.5 10S4.5 4 10 4s8.5 6 8.5 6-3 6-8.5 6-8.5-6-8.5-6z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><circle cx="10" cy="10" r="2.3" stroke="currentColor" stroke-width="1.4"/></svg>
			</button>
		</div>
	</div>

	<div class="flex flex-1 flex-col gap-1.5 p-4">
		<?php
		$categories = wc_get_product_category_list( $product->get_id() );
		if ( $categories ) :
			?>
			<p class="text-xs font-medium uppercase tracking-wide text-ink-300"><?php echo wp_kses_post( $categories ); ?></p>
		<?php endif; ?>

		<h3 class="text-sm font-semibold text-ink-900">
			<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="hover:text-primary-700">
				<?php echo esc_html( $product->get_name() ); ?>
			</a>
		</h3>

		<?php if ( $product->get_average_rating() ) : ?>
			<div class="flex items-center gap-1.5">
				<?php stride_render_stars( (float) $product->get_average_rating() ); ?>
				<span class="text-xs text-ink-300">(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</div>
		<?php endif; ?>

		<div class="mt-auto flex items-center justify-between pt-2">
			<span class="text-base font-bold text-ink-900"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
				<?php
				echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'woocommerce_loop_add_to_cart_link',
					sprintf(
						'<a href="%s" data-quantity="1" class="btn-icon h-9 w-9 !bg-primary-800 !text-white hover:!bg-primary-700 %s" %s aria-label="%s">%s</a>',
						esc_url( $product->add_to_cart_url() ),
						esc_attr( 'add_to_cart_button ajax_add_to_cart' ),
						'data-product_id="' . esc_attr( $product->get_id() ) . '" data-product_sku="' . esc_attr( $product->get_sku() ) . '"',
						esc_attr( $product->add_to_cart_text() ),
						'<svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 6h13l-1.3 7.8a1.5 1.5 0 01-1.5 1.2H6.8a1.5 1.5 0 01-1.5-1.2L4 6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M8 9v0M12 9v0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
					),
					$product,
					array()
				);
				?>
			<?php endif; ?>
		</div>
	</div>
</div>
