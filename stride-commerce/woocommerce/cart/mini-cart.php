<?php
/**
 * Mini-cart override — styled to match the design system. Used by the
 * WooCommerce "Cart" widget and Elementor Pro's Menu Cart widget.
 *
 * Overrides: woocommerce/templates/cart/mini-cart.php
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_mini_cart' );

if ( ! WC()->cart->is_empty() ) :
	?>
	<ul class="stride-mini-cart-items divide-y divide-ink-100">
		<?php
		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				continue;
			}

			$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			?>
			<li class="flex items-center gap-3 py-3 <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini-cart-item', $cart_item, $cart_item_key ) ); ?>">
				<div class="h-16 w-16 shrink-0 overflow-hidden rounded-md bg-surface">
					<?php
					$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'stride-thumb-sm' ), $cart_item, $cart_item_key );
					if ( $product_permalink ) {
						printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), wp_kses_post( $thumbnail ) );
					} else {
						echo wp_kses_post( $thumbnail );
					}
					?>
				</div>
				<div class="min-w-0 flex-1">
					<a href="<?php echo esc_url( $product_permalink ); ?>" class="block truncate text-sm font-semibold text-ink-900 hover:text-primary-700">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ); ?>
					</a>
					<div class="mt-1 flex items-center justify-between text-xs text-ink-500">
						<span><?php echo apply_filters( 'woocommerce_cart_item_quantity', ' x ' . $cart_item['quantity'], $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="font-semibold text-ink-900"><?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</div>
				</div>
				<?php
				$remove_link_url = apply_filters( 'woocommerce_cart_item_remove_link', sprintf( '<a href="%s" class="remove text-ink-300 hover:text-warning" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s">&times;</a>', esc_url( wc_get_cart_remove_url( $cart_item_key ) ), esc_attr__( 'Remove this item', 'stride-commerce' ), esc_attr( $product_id ), esc_attr( $cart_item_key ), esc_attr( $_product->get_sku() ) ), $cart_item_key );
				echo wp_kses_post( $remove_link_url );
				?>
			</li>
			<?php
		}
		?>
	</ul>

	<div class="mini-cart-footer mt-4 border-t border-ink-100 pt-4">
		<div class="flex items-center justify-between text-sm font-semibold text-ink-900">
			<span><?php esc_html_e( 'Subtotal', 'stride-commerce' ); ?></span>
			<span><?php wc_cart_totals_subtotal_html(); ?></span>
		</div>
		<div class="mt-4 flex flex-col gap-2">
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn-secondary justify-center"><?php esc_html_e( 'View Cart', 'stride-commerce' ); ?></a>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn-primary justify-center"><?php esc_html_e( 'Checkout', 'stride-commerce' ); ?></a>
		</div>
	</div>

	<?php do_action( 'woocommerce_mini_cart_contents' ); ?>

<?php else : ?>

	<p class="woocommerce-mini-cart__empty-message py-6 text-center text-sm text-ink-500">
		<?php esc_html_e( 'Your cart is empty.', 'stride-commerce' ); ?>
	</p>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
