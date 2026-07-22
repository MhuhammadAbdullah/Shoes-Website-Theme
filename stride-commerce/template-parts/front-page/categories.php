<?php
/**
 * Premium category grid — large imagery, hover zoom, overlay CTA. Pulls the
 * top-level WooCommerce product categories that have a thumbnail set.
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
		'parent'     => 0,
		'exclude'    => array( get_option( 'default_product_cat' ) ),
		'number'     => 4,
	)
);

if ( is_wp_error( $categories ) || empty( $categories ) ) {
	return;
}
?>
<section class="stride-section bg-surface">
	<div class="stride-container">
		<div class="max-w-xl" data-stride-reveal="fade-up">
			<span class="stride-eyebrow"><?php esc_html_e( 'Shop by Activity', 'stride-commerce' ); ?></span>
			<h2 class="stride-section-heading mt-4"><?php esc_html_e( 'Built for how you move', 'stride-commerce' ); ?></h2>
		</div>

		<div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $categories as $i => $category ) :
				$thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
				$image_url    = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'stride-category-card' ) : '';
				?>
				<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"
					class="group relative flex aspect-[3/4] flex-col justify-end overflow-hidden rounded-lg bg-primary-800"
					data-stride-reveal="fade-up" data-stride-reveal-delay="<?php echo esc_attr( $i * 0.08 ); ?>">
					<?php if ( $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-slow ease-emphasized group-hover:scale-110">
					<?php endif; ?>
					<div class="absolute inset-0 bg-gradient-to-t from-primary-900/90 via-primary-900/10 to-transparent"></div>

					<div class="relative flex flex-col gap-2 p-5">
						<h3 class="font-heading text-xl font-bold text-white"><?php echo esc_html( $category->name ); ?></h3>
						<span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90">
							<?php esc_html_e( 'Shop now', 'stride-commerce' ); ?>
							<svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
