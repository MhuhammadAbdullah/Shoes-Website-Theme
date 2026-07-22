<?php
/**
 * Main footer column grid: brand statement, three nav-menu columns
 * (Shop / Customer Care / Company) and a contact card.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$socials = array(
	'social_instagram' => __( 'Instagram', 'stride-commerce' ),
	'social_facebook'  => __( 'Facebook', 'stride-commerce' ),
	'social_twitter'   => __( 'X (Twitter)', 'stride-commerce' ),
	'social_youtube'   => __( 'YouTube', 'stride-commerce' ),
	'social_tiktok'    => __( 'TikTok', 'stride-commerce' ),
);
?>
<div class="stride-container py-16">
	<div class="grid grid-cols-2 gap-10 md:grid-cols-6">

		<div class="col-span-2 md:col-span-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-2 font-heading text-lg font-bold text-white">
				<?php bloginfo( 'name' ); ?>
			</a>
			<p class="mt-4 max-w-xs text-sm leading-relaxed text-primary-100">
				<?php echo esc_html( stride_get_option( 'footer_text' ) ); ?>
			</p>
			<div class="mt-6 flex gap-3">
				<?php foreach ( $socials as $key => $label ) :
					$url = stride_get_option( $key );
					if ( ! $url ) {
						continue;
					}
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20" target="_blank" rel="noopener noreferrer">
						<span class="sr-only"><?php echo esc_html( $label ); ?></span>
						<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><circle cx="10" cy="10" r="8" /></svg>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div>
			<h3 class="footer-widget-title mb-4 text-sm font-semibold uppercase tracking-wide text-white"><?php esc_html_e( 'Shop', 'stride-commerce' ); ?></h3>
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php else : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-1',
						'container'      => false,
						'menu_class'     => 'space-y-2.5 text-sm text-primary-100 [&_a:hover]:text-white',
						'fallback_cb'    => false,
					)
				);
				?>
			<?php endif; ?>
		</div>

		<div>
			<h3 class="footer-widget-title mb-4 text-sm font-semibold uppercase tracking-wide text-white"><?php esc_html_e( 'Customer Care', 'stride-commerce' ); ?></h3>
			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
				<?php dynamic_sidebar( 'footer-2' ); ?>
			<?php else : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-2',
						'container'      => false,
						'menu_class'     => 'space-y-2.5 text-sm text-primary-100 [&_a:hover]:text-white',
						'fallback_cb'    => false,
					)
				);
				?>
			<?php endif; ?>
		</div>

		<div>
			<h3 class="footer-widget-title mb-4 text-sm font-semibold uppercase tracking-wide text-white"><?php esc_html_e( 'Company', 'stride-commerce' ); ?></h3>
			<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
				<?php dynamic_sidebar( 'footer-3' ); ?>
			<?php else : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-3',
						'container'      => false,
						'menu_class'     => 'space-y-2.5 text-sm text-primary-100 [&_a:hover]:text-white',
						'fallback_cb'    => false,
					)
				);
				?>
			<?php endif; ?>
		</div>

		<div>
			<h3 class="footer-widget-title mb-4 text-sm font-semibold uppercase tracking-wide text-white"><?php esc_html_e( 'Contact', 'stride-commerce' ); ?></h3>
			<ul class="space-y-2.5 text-sm text-primary-100">
				<?php if ( stride_get_option( 'contact_phone' ) ) : ?>
					<li><a class="hover:text-white" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', stride_get_option( 'contact_phone' ) ) ); ?>"><?php echo esc_html( stride_get_option( 'contact_phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( stride_get_option( 'contact_email' ) ) : ?>
					<li><a class="hover:text-white" href="mailto:<?php echo esc_attr( stride_get_option( 'contact_email' ) ); ?>"><?php echo esc_html( stride_get_option( 'contact_email' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( stride_get_option( 'contact_address' ) ) : ?>
					<li><?php echo nl2br( esc_html( stride_get_option( 'contact_address' ) ) ); ?></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</div>
