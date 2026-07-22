<?php
/**
 * "Best Sellers" homepage product rail — a Swiper carousel of featured
 * WooCommerce products (falls back to latest products if none are marked
 * featured, so the section is never empty on a fresh store).
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	return;
}

$featured_ids = wc_get_featured_product_ids();

$args = array(
	'status'   => 'publish',
	'limit'    => 10,
	'orderby'  => 'date',
	'order'    => 'DESC',
);

if ( ! empty( $featured_ids ) ) {
	$args['include'] = $featured_ids;
}

$products = wc_get_products( $args );

if ( empty( $products ) ) {
	return;
}
?>
<section class="stride-section" id="best-sellers">
	<div class="stride-container">
		<div class="flex flex-wrap items-end justify-between gap-4" data-stride-reveal="fade-up">
			<div>
				<span class="stride-eyebrow"><?php esc_html_e( 'Best Sellers', 'stride-commerce' ); ?></span>
				<h2 class="stride-section-heading mt-4"><?php esc_html_e( 'Shopper favorites', 'stride-commerce' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-secondary btn-sm">
				<?php esc_html_e( 'View all', 'stride-commerce' ); ?>
			</a>
		</div>

		<div class="swiper stride-product-swiper mt-10" data-stride-reveal="fade-up" data-stride-reveal-delay="0.1">
			<div class="swiper-wrapper">
				<?php foreach ( $products as $product_obj ) : ?>
					<div class="swiper-slide h-auto">
						<?php
						global $product;
						$product = $product_obj; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						get_template_part( 'template-parts/content/product-card' );
						?>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="mt-6 flex items-center justify-center gap-3">
				<button type="button" class="btn-icon stride-swiper-prev" aria-label="<?php esc_attr_e( 'Previous', 'stride-commerce' ); ?>">
					<svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3L5 8l5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<button type="button" class="btn-icon stride-swiper-next" aria-label="<?php esc_attr_e( 'Next', 'stride-commerce' ); ?>">
					<svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>
		</div>
	</div>
</section>
