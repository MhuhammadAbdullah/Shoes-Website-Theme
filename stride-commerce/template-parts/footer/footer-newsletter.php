<?php
/**
 * Premium newsletter subscription band, shown above the footer columns.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="relative overflow-hidden border-b border-white/10 bg-gradient-to-br from-primary-900 to-primary-700">
	<svg class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 text-white/5" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true"><circle cx="100" cy="100" r="100" /></svg>

	<div class="stride-container relative flex flex-col items-center gap-6 py-14 text-center md:py-16">
		<h2 class="stride-section-heading text-3xl text-white md:text-4xl"><?php esc_html_e( 'Stay in stride', 'stride-commerce' ); ?></h2>
		<p class="max-w-lg text-primary-100"><?php esc_html_e( 'New arrivals, restocks, and member-only pricing — straight to your inbox. No spam, unsubscribe anytime.', 'stride-commerce' ); ?></p>

		<form class="stride-newsletter-form flex w-full max-w-md flex-col gap-3 sm:flex-row" novalidate>
			<label for="stride-newsletter-email" class="sr-only"><?php esc_html_e( 'Email address', 'stride-commerce' ); ?></label>
			<input type="email" id="stride-newsletter-email" name="email" required
				placeholder="<?php esc_attr_e( 'you@example.com', 'stride-commerce' ); ?>"
				class="stride-input flex-1 bg-white/95">
			<button type="submit" class="btn-accent whitespace-nowrap">
				<?php esc_html_e( 'Subscribe', 'stride-commerce' ); ?>
			</button>
		</form>
		<p class="stride-newsletter-message text-sm text-primary-100" role="status" aria-live="polite"></p>
	</div>
</div>
