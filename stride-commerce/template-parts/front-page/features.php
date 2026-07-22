<?php
/**
 * Trust / service feature strip — shipping, returns, checkout, support.
 * Static by design (these are store policies, not catalog data) but every
 * label is filterable so a child theme can localize or reorder them.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$features = apply_filters(
	'stride_trust_features',
	array(
		array(
			'title'       => __( 'Free Shipping', 'stride-commerce' ),
			'description' => __( 'On every order over $75, no code needed.', 'stride-commerce' ),
			'icon'        => '<path d="M3 7h11v8H3zM14 10h4l3 3v2h-7v-5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="7" cy="17.5" r="1.6" stroke="currentColor" stroke-width="1.4"/><circle cx="17.5" cy="17.5" r="1.6" stroke="currentColor" stroke-width="1.4"/>',
		),
		array(
			'title'       => __( '30-Day Returns', 'stride-commerce' ),
			'description' => __( 'Try it on, walk around — easy returns if it’s not right.', 'stride-commerce' ),
			'icon'        => '<path d="M4 11a8 8 0 1 1 2.6 5.9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 5v6h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
		),
		array(
			'title'       => __( 'Secure Checkout', 'stride-commerce' ),
			'description' => __( 'Encrypted payments with all major cards & wallets.', 'stride-commerce' ),
			'icon'        => '<rect x="4" y="9" width="14" height="10" rx="1.5" stroke="currentColor" stroke-width="1.5"/><path d="M7 9V6a3.5 3.5 0 0 1 7 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>',
		),
		array(
			'title'       => __( '24/7 Support', 'stride-commerce' ),
			'description' => __( 'Real humans, ready to help with sizing & orders.', 'stride-commerce' ),
			'icon'        => '<path d="M4 11a7 7 0 1 1 14 0v4.5a2 2 0 0 1-2 2h-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><rect x="2.5" y="10" width="3.5" height="5" rx="1" stroke="currentColor" stroke-width="1.4"/><rect x="16" y="10" width="3.5" height="5" rx="1" stroke="currentColor" stroke-width="1.4"/>',
		),
	)
);
?>
<section class="stride-section pt-0 lg:pt-0">
	<div class="stride-container">
		<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $features as $i => $feature ) : ?>
				<div class="stride-glass flex items-start gap-4 p-6" data-stride-reveal="fade-up" data-stride-reveal-delay="<?php echo esc_attr( $i * 0.08 ); ?>">
					<span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-primary-50 text-primary-700">
						<svg class="h-6 w-6" viewBox="0 0 22 22" fill="none" aria-hidden="true"><?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
					</span>
					<div>
						<h3 class="font-heading text-base font-bold text-ink-900"><?php echo esc_html( $feature['title'] ); ?></h3>
						<p class="mt-1 text-sm text-ink-500"><?php echo esc_html( $feature['description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
