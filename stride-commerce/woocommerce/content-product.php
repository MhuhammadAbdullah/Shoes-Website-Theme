<?php
/**
 * Product loop item override — delegates to our shared product card so the
 * shop archive, homepage rails, related/upsell/cross-sell loops, and search
 * results all render identical markup.
 *
 * Overrides: woocommerce/templates/content-product.php
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product || ! $product->is_visible() ) {
	return;
}

get_template_part( 'template-parts/content/product-card' );
