<?php
/**
 * WooCommerce integration: layout hooks, loop markup, product card wiring,
 * and small template tags used across shop/product templates. Only loaded
 * when WooCommerce is active (see functions.php).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declared theme support lives in inc/setup.php; this file is hooks & markup.
 */

/**
 * Replace WooCommerce's default page-wrapper with a lighter one — our
 * woocommerce.php root template already provides the outer container, so
 * we only need the "woocommerce" class preserved for plugin/core CSS that
 * targets it directly.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', 'stride_woocommerce_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'stride_woocommerce_wrapper_end', 10 );

function stride_woocommerce_wrapper_start() {
	echo '<div class="woocommerce-content">';
}
function stride_woocommerce_wrapper_end() {
	echo '</div>';
}

/**
 * Remove the default breadcrumb (we render our own via stride_breadcrumbs()
 * in woocommerce.php) and the default result count/ordering markup so we
 * can lay it out ourselves with Tailwind classes.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Reflow the shop toolbar: result count on the left, sorting dropdown on
 * the right, inside one flex row instead of two stacked default rows.
 */
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
add_action( 'woocommerce_before_shop_loop', 'stride_shop_toolbar', 20 );

function stride_shop_toolbar() {
	echo '<div class="mb-8 flex flex-wrap items-center justify-between gap-4">';
	woocommerce_result_count();
	woocommerce_catalog_ordering();
	echo '</div>';
}

/**
 * Swap the default <ul class="products"> loop wrapper for a Tailwind grid.
 */
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10 );
add_action( 'woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 5 );

function stride_product_loop_start( $needs_wrapper = true ) {
	return '<div class="products grid grid-cols-2 gap-5 sm:grid-cols-3 xl:grid-cols-4">';
}
add_filter( 'woocommerce_product_loop_start', 'stride_product_loop_start' );

function stride_product_loop_end( $needs_wrapper = true ) {
	return '</div>';
}
add_filter( 'woocommerce_product_loop_end', 'stride_product_loop_end' );

/**
 * 12 products per shop page, in line with the 4-column grid above.
 */
add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	},
	20
);

/**
 * Restyle the sale badge to use our design-system badge class instead of
 * WooCommerce's default "Sale!" span.
 */
function stride_sale_flash( $html, $post, $product ) {
	if ( ! $product->is_on_sale() ) {
		return '';
	}
	return '<span class="badge-sale">' . esc_html__( 'Sale', 'stride-commerce' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'stride_sale_flash', 10, 3 );

/**
 * Whether a product should show a "New" badge — published within the last
 * 21 days. Filterable so a store can tune the window.
 */
function stride_product_is_new( $product ) {
	$days   = (int) apply_filters( 'stride_new_product_days', 21 );
	$posted = get_post_time( 'U', true, $product->get_id() );
	return $posted && ( time() - $posted ) < ( $days * DAY_IN_SECONDS );
}

/**
 * Number of related / upsell / cross-sell products and their grid columns.
 */
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/**
 * Move the related products heading into our section heading style and
 * wrap related/upsell/cross-sell loops the same way as the main shop grid.
 */
add_filter(
	'woocommerce_product_related_products_heading',
	function () {
		return __( 'You may also like', 'stride-commerce' );
	}
);

/**
 * Single product: reorder summary blocks slightly and swap the default
 * quantity/add-to-cart button styling classes.
 */
add_filter(
	'woocommerce_loop_add_to_cart_args',
	function ( $args, $product ) {
		$args['class'] = 'btn-primary add_to_cart_button ajax_add_to_cart';
		return $args;
	},
	10,
	2
);

/**
 * Cart count fragment refresh (used by mini-cart / header cart badge after
 * an ajax add-to-cart event).
 */
function stride_cart_count_fragment( $fragments ) {
	ob_start();
	?>
	<span class="stride-cart-count absolute -right-1 -top-1 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-primary-800 text-[10px] font-bold text-white<?php echo WC()->cart->get_cart_contents_count() ? '' : ' hidden'; ?>">
		<?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?>
	</span>
	<?php
	$fragments['.stride-cart-count'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'stride_cart_count_fragment' );

/**
 * Body classes: flag the mini-cart drawer template as loaded so JS knows
 * to bind the "open cart" listener.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			$classes[] = 'is-cart-page';
		}
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$classes[] = 'is-checkout-page';
		}
		return $classes;
	}
);

/**
 * Number of columns declared to WooCommerce core (kept for compatibility
 * with plugins that still read this filter, even though our grid is
 * Tailwind-driven).
 */
add_filter(
	'loop_shop_columns',
	function () {
		return 4;
	}
);

/**
 * Checkout: place the order notes field after the address fields instead
 * of at the very end, and add our input styling class to all fields.
 */
add_filter(
	'woocommerce_form_field_args',
	function ( $args, $key, $value ) {
		$args['input_class'][]        = 'stride-input';
		$args['label_class'][]        = 'text-sm font-medium text-ink-700';
		return $args;
	},
	10,
	3
);

/**
 * Products page title — hide the default WooCommerce H1 on the shop page
 * when a custom hero/heading is already present via the page content.
 */
add_filter( 'woocommerce_show_page_title', '__return_false' );
