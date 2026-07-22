<?php
/**
 * Proprietary technology grid — explains the materials/engineering behind
 * the product line. Filterable so this can be swapped per brand without
 * touching markup.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$technologies = apply_filters(
	'stride_technologies',
	array(
		array(
			'title'       => __( 'StrideFoam Cushioning', 'stride-commerce' ),
			'description' => __( 'Ultra-light responsive foam that absorbs impact with every step.', 'stride-commerce' ),
			'icon'        => '<path d="M4 15c2-6 6-9 12-9M4 15h14M4 15c0 2 1.5 3 4 3s4-1 4-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title'       => __( 'FlexGlide Sole', 'stride-commerce' ),
			'description' => __( 'A segmented outsole that bends naturally with your gait.', 'stride-commerce' ),
			'icon'        => '<path d="M3 12c3-4 6 4 9 0s6-4 9 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title'       => __( 'GripLock Traction', 'stride-commerce' ),
			'description' => __( 'Multi-directional lugs for reliable grip on any surface.', 'stride-commerce' ),
			'icon'        => '<circle cx="11" cy="11" r="7.5" stroke="currentColor" stroke-width="1.5"/><path d="M11 6v10M6 11h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>',
		),
		array(
			'title'       => __( 'AirWeave Mesh', 'stride-commerce' ),
			'description' => __( 'Breathable knit upper that keeps feet cool, mile after mile.', 'stride-commerce' ),
			'icon'        => '<path d="M4 4h14v14H4z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M4 9h14M4 14h14M9 4v14M14 4v14" stroke="currentColor" stroke-width="1" opacity=".6"/>',
		),
		array(
			'title'       => __( 'HeelCradle Support', 'stride-commerce' ),
			'description' => __( 'Structured heel counter that locks the foot in place securely.', 'stride-commerce' ),
			'icon'        => '<path d="M6 17c-1-4 0-9 5-11 3.5-1.5 8 0 8 4 0 3-3 3-3 6v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title'       => __( 'EcoLoop Materials', 'stride-commerce' ),
			'description' => __( 'Recycled and bio-based inputs, without compromising durability.', 'stride-commerce' ),
			'icon'        => '<path d="M11 3a8 8 0 1 0 8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M11 3l2.5 2.5M19 11l-2.5 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
	)
);
?>
<section class="stride-section" id="technology">
	<div class="stride-container">
		<div class="max-w-xl" data-stride-reveal="fade-up">
			<span class="stride-eyebrow"><?php esc_html_e( 'Innovation', 'stride-commerce' ); ?></span>
			<h2 class="stride-section-heading mt-4"><?php esc_html_e( 'Technology built for motion', 'stride-commerce' ); ?></h2>
			<p class="mt-4 text-ink-500"><?php esc_html_e( 'Every pair is engineered from the ground up with materials and structures designed around how people actually move.', 'stride-commerce' ); ?></p>
		</div>

		<div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $technologies as $i => $tech ) : ?>
				<div class="stride-card p-6" data-stride-reveal="fade-up" data-stride-reveal-delay="<?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>">
					<span class="flex h-12 w-12 items-center justify-center rounded-md bg-primary-800 text-white">
						<svg class="h-6 w-6" viewBox="0 0 22 22" fill="none" aria-hidden="true"><?php echo $tech['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
					</span>
					<h3 class="mt-4 font-heading text-base font-bold text-ink-900"><?php echo esc_html( $tech['title'] ); ?></h3>
					<p class="mt-2 text-sm text-ink-500"><?php echo esc_html( $tech['description'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
