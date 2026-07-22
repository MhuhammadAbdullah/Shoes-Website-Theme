<?php
/**
 * Customer testimonial carousel (Swiper). Content is filterable via
 * `stride_testimonials` so it can later be swapped for a CPT/plugin-driven
 * source without touching this template.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$testimonials = apply_filters(
	'stride_testimonials',
	array(
		array(
			'name'   => __( 'Amara Chen', 'stride-commerce' ),
			'role'   => __( 'Marathon Runner', 'stride-commerce' ),
			'rating' => 5,
			'quote'  => __( 'These are, hands down, the most comfortable running shoes I have owned. The cushioning holds up mile after mile.', 'stride-commerce' ),
		),
		array(
			'name'   => __( 'Diego Ramirez', 'stride-commerce' ),
			'role'   => __( 'Personal Trainer', 'stride-commerce' ),
			'rating' => 5,
			'quote'  => __( 'I recommend this brand to every client. The grip and support are unmatched for training sessions.', 'stride-commerce' ),
		),
		array(
			'name'   => __( 'Priya Nair', 'stride-commerce' ),
			'role'   => __( 'Everyday Wearer', 'stride-commerce' ),
			'rating' => 4.5,
			'quote'  => __( 'Stylish enough for the office, comfortable enough for a full day on my feet. My new go-to pair.', 'stride-commerce' ),
		),
		array(
			'name'   => __( 'Jonas Weber', 'stride-commerce' ),
			'role'   => __( 'Basketball Coach', 'stride-commerce' ),
			'rating' => 5,
			'quote'  => __( 'The traction on these is incredible — my team plays a full game without slipping once.', 'stride-commerce' ),
		),
	)
);

if ( empty( $testimonials ) ) {
	return;
}
?>
<section class="stride-section bg-surface" id="reviews">
	<div class="stride-container">
		<div class="max-w-xl" data-stride-reveal="fade-up">
			<span class="stride-eyebrow"><?php esc_html_e( 'Testimonials', 'stride-commerce' ); ?></span>
			<h2 class="stride-section-heading mt-4"><?php esc_html_e( 'Loved by people who move', 'stride-commerce' ); ?></h2>
		</div>

		<div class="swiper stride-testimonial-swiper mt-10" data-stride-reveal="fade-up" data-stride-reveal-delay="0.1">
			<div class="swiper-wrapper">
				<?php foreach ( $testimonials as $testimonial ) : ?>
					<div class="swiper-slide h-auto">
						<blockquote class="stride-card flex h-full flex-col gap-4 p-7">
							<?php stride_render_stars( (float) $testimonial['rating'] ); ?>
							<p class="flex-1 text-ink-700">&ldquo;<?php echo esc_html( $testimonial['quote'] ); ?>&rdquo;</p>
							<footer class="flex items-center gap-3">
								<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-100 font-heading text-sm font-bold text-primary-800">
									<?php echo esc_html( mb_substr( $testimonial['name'], 0, 1 ) ); ?>
								</span>
								<span>
									<span class="block text-sm font-semibold text-ink-900"><?php echo esc_html( $testimonial['name'] ); ?></span>
									<span class="block text-xs text-ink-500"><?php echo esc_html( $testimonial['role'] ); ?></span>
								</span>
							</footer>
						</blockquote>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="mt-8 flex items-center justify-center gap-2 stride-testimonial-pagination"></div>
		</div>
	</div>
</section>
