<?php
/**
 * Homepage hero: headline, supporting copy, CTAs, stat proof, and a
 * feature-image with floating glassmorphism cards. Content is sourced from
 * Customizer → Homepage Hero so non-technical editors can update it.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_image_id = get_theme_mod( 'stride_hero_image' );
$primary_url   = stride_get_option( 'hero_cta_primary_url' ) ? stride_get_option( 'hero_cta_primary_url' ) : ( class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' ) );
$secondary_url = stride_get_option( 'hero_cta_secondary_url' ) ? stride_get_option( 'hero_cta_secondary_url' ) : '#technology';
?>
<section class="stride-hero relative overflow-hidden bg-gradient-to-b from-surface to-white">
	<div class="stride-container relative grid gap-12 py-14 lg:grid-cols-2 lg:items-center lg:py-24">

		<div data-stride-reveal="fade-up">
			<span class="stride-eyebrow"><?php echo esc_html( stride_get_option( 'hero_eyebrow' ) ); ?></span>

			<h1 class="stride-section-heading text-balance mt-5 text-4xl sm:text-5xl lg:text-6xl">
				<?php echo esc_html( stride_get_option( 'hero_heading' ) ); ?>
			</h1>

			<p class="mt-6 max-w-xl text-lg text-ink-500">
				<?php echo esc_html( stride_get_option( 'hero_subheading' ) ); ?>
			</p>

			<div class="mt-8 flex flex-wrap items-center gap-4">
				<a href="<?php echo esc_url( $primary_url ); ?>" class="btn-primary">
					<?php echo esc_html( stride_get_option( 'hero_cta_primary_text' ) ); ?>
					<svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
				<a href="<?php echo esc_url( $secondary_url ); ?>" class="btn-secondary">
					<?php echo esc_html( stride_get_option( 'hero_cta_secondary_text' ) ); ?>
				</a>
			</div>

			<?php if ( stride_get_option( 'hero_stat_customers' ) ) : ?>
				<div class="mt-10 flex items-center gap-3">
					<span class="stride-rating text-accent">
						<?php stride_render_stars( (float) stride_get_option( 'hero_stat_rating' ) ); ?>
					</span>
					<span class="text-sm font-semibold text-ink-900"><?php echo esc_html( stride_get_option( 'hero_stat_rating' ) ); ?></span>
					<span class="text-sm text-ink-500"><?php echo esc_html( stride_get_option( 'hero_stat_customers' ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>

		<div class="relative" data-stride-reveal="fade-up" data-stride-reveal-delay="0.15">
			<div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-primary-100 shadow-lg sm:aspect-square lg:aspect-[4/5]">
				<?php if ( $hero_image_id ) : ?>
					<?php echo wp_get_attachment_image( $hero_image_id, 'stride-hero', false, array( 'class' => 'h-full w-full object-cover', 'fetchpriority' => 'high' ) ); ?>
				<?php else : ?>
					<div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary-200 to-primary-500 text-primary-800">
						<svg viewBox="0 0 120 120" class="h-1/2 w-1/2 opacity-40" fill="none" aria-hidden="true"><path d="M20 80c15-30 35-45 60-45 10 0 20 5 20 15s-10 20-30 20H45l-10 20H20z" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>
					</div>
				<?php endif; ?>
			</div>

			<div class="stride-glass absolute -left-4 bottom-8 hidden max-w-[220px] p-4 sm:block lg:-left-10">
				<div class="flex items-center gap-3">
					<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-800 text-white">
						<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10l4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
					<div>
						<p class="text-sm font-semibold text-ink-900"><?php esc_html_e( 'Free Shipping', 'stride-commerce' ); ?></p>
						<p class="text-xs text-ink-500"><?php esc_html_e( 'On orders over $75', 'stride-commerce' ); ?></p>
					</div>
				</div>
			</div>

			<div class="stride-glass absolute -right-4 top-8 hidden max-w-[200px] p-4 md:block lg:-right-10">
				<div class="flex items-center gap-3">
					<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent text-white">
						<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2l2.5 6H18l-5 4 2 6.5L10 15l-5 3.5 2-6.5-5-4h5.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
					</span>
					<div>
						<p class="text-sm font-semibold text-ink-900"><?php esc_html_e( 'Authentic Products', 'stride-commerce' ); ?></p>
						<p class="text-xs text-ink-500"><?php esc_html_e( 'Guaranteed quality', 'stride-commerce' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
