<?php
/**
 * Quick View content — rendered server-side and injected into the modal
 * shell (template-parts/content/quick-view-modal.php) via Ajax.
 *
 * @param array $args {
 *     @type WC_Product $product Product being previewed.
 * }
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) || empty( $args['product'] ) || ! ( $args['product'] instanceof WC_Product ) ) {
	return;
}

$product = $args['product'];
global $post;
?>
<div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
	<div class="aspect-square overflow-hidden rounded-md bg-surface">
		<?php echo $product->get_image( 'stride-product-card', array( 'class' => 'h-full w-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<div>
		<?php
		$categories = wc_get_product_category_list( $product->get_id() );
		if ( $categories ) :
			?>
			<p class="text-xs font-medium uppercase tracking-wide text-ink-300"><?php echo wp_kses_post( $categories ); ?></p>
		<?php endif; ?>

		<h2 class="mt-2 font-heading text-2xl font-bold text-ink-900"><?php echo esc_html( $product->get_name() ); ?></h2>

		<?php if ( $product->get_average_rating() ) : ?>
			<div class="mt-2 flex items-center gap-1.5">
				<?php stride_render_stars( (float) $product->get_average_rating() ); ?>
				<span class="text-xs text-ink-300">(<?php echo esc_html( $product->get_review_count() ); ?> <?php esc_html_e( 'reviews', 'stride-commerce' ); ?>)</span>
			</div>
		<?php endif; ?>

		<div class="mt-4 text-2xl font-bold text-ink-900"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

		<div class="mt-4 text-sm text-ink-500"><?php echo wp_kses_post( wc_format_content( $product->get_short_description() ? $product->get_short_description() : wp_trim_words( $product->get_description(), 30 ) ) ); ?></div>

		<form class="mt-6 flex items-center gap-3 cart" action="<?php echo esc_url( $product->get_permalink() ); ?>" method="post" enctype="multipart/form-data">
			<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
				<div class="w-24">
					<?php
					woocommerce_quantity_input(
						array(
							'input_name'  => 'quantity',
							'input_value' => '1',
							'classes'     => array( 'stride-input', 'text-center' ),
						)
					);
					?>
				</div>
				<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="btn-primary flex-1 justify-center">
					<?php echo esc_html( $product->add_to_cart_text() ); ?>
				</button>
			<?php else : ?>
				<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="btn-primary flex-1 justify-center"><?php esc_html_e( 'View Full Details', 'stride-commerce' ); ?></a>
			<?php endif; ?>
		</form>

		<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="mt-4 inline-block text-sm font-semibold text-primary-700 hover:underline"><?php esc_html_e( 'View full details', 'stride-commerce' ); ?> →</a>
	</div>
</div>
