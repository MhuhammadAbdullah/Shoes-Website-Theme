<?php
/**
 * Membership / loyalty club CTA banner.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$benefits = apply_filters(
	'stride_membership_benefits',
	array(
		__( '5% back in rewards on every purchase', 'stride-commerce' ),
		__( 'Early access to new drops', 'stride-commerce' ),
		__( 'Exclusive member-only pricing', 'stride-commerce' ),
		__( 'Free birthday gift, every year', 'stride-commerce' ),
	)
);

$join_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'myaccount' ) : wp_registration_url();
?>
<section class="stride-section">
	<div class="stride-container">
		<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-800 via-primary-700 to-accent-600 px-6 py-14 sm:px-12 lg:px-16" data-stride-reveal="fade-up">
			<svg class="pointer-events-none absolute -bottom-16 -left-16 h-72 w-72 text-white/10" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true"><circle cx="100" cy="100" r="100"/></svg>

			<div class="relative grid gap-10 lg:grid-cols-2 lg:items-center">
				<div>
					<span class="stride-eyebrow bg-white/15 text-white"><?php esc_html_e( 'Stride Club', 'stride-commerce' ); ?></span>
					<h2 class="mt-5 font-heading text-3xl font-bold text-white sm:text-4xl"><?php esc_html_e( 'Join Stride Club, free forever', 'stride-commerce' ); ?></h2>
					<p class="mt-4 max-w-md text-primary-100"><?php esc_html_e( 'Sign up in seconds and start earning rewards, early access, and member pricing on your next pair.', 'stride-commerce' ); ?></p>
					<a href="<?php echo esc_url( $join_url ); ?>" class="btn-accent mt-8">
						<?php esc_html_e( 'Become a Member', 'stride-commerce' ); ?>
					</a>
				</div>

				<ul class="grid grid-cols-1 gap-4 sm:grid-cols-2">
					<?php foreach ( $benefits as $benefit ) : ?>
						<li class="flex items-start gap-3 rounded-md bg-white/10 p-4 text-sm text-white backdrop-blur-xs">
							<svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10l4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							<?php echo esc_html( $benefit ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
