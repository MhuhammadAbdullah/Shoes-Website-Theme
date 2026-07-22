<?php
/**
 * Off-canvas mobile menu panel.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$account_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'myaccount' ) : admin_url( 'profile.php' );
?>
<div id="stride-mobile-menu" class="stride-mobile-menu fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile menu', 'stride-commerce' ); ?>">
	<div class="absolute inset-0 bg-primary-900/60" data-stride-mobile-close></div>

	<div class="relative ml-auto flex h-full w-full max-w-sm flex-col overflow-y-auto bg-white p-6 shadow-lg">
		<div class="flex items-center justify-between">
			<?php get_template_part( 'template-parts/header/site-branding' ); ?>
			<button type="button" class="btn-icon" data-stride-mobile-close>
				<span class="sr-only"><?php esc_html_e( 'Close menu', 'stride-commerce' ); ?></span>
				<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
			</button>
		</div>

		<nav class="mt-8" aria-label="<?php esc_attr_e( 'Mobile', 'stride-commerce' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'mobile' ) ? 'mobile' : 'primary',
					'container'      => false,
					'menu_class'     => 'flex flex-col divide-y divide-ink-100 [&_a]:block [&_a]:py-3.5 [&_a]:text-base [&_a]:font-semibold [&_a]:text-ink-900 [&_ul]:pl-3',
					'fallback_cb'    => 'stride_fallback_primary_menu',
				)
			);
			?>
		</nav>

		<div class="mt-8 grid grid-cols-2 gap-3">
			<a href="<?php echo esc_url( $account_url ); ?>" class="btn-secondary btn-sm justify-center"><?php esc_html_e( 'My Account', 'stride-commerce' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="btn-secondary btn-sm justify-center"><?php esc_html_e( 'Wishlist', 'stride-commerce' ); ?></a>
		</div>

		<div class="mt-auto pt-8 text-sm text-ink-500">
			<?php if ( stride_get_option( 'contact_phone' ) ) : ?>
				<p><?php echo esc_html( stride_get_option( 'contact_phone' ) ); ?></p>
			<?php endif; ?>
			<?php if ( stride_get_option( 'contact_email' ) ) : ?>
				<p><?php echo esc_html( stride_get_option( 'contact_email' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
