<?php
/**
 * Logo / site title, with a Customizer custom-logo fallback to a styled
 * text wordmark so a fresh install never ships with a broken header.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="site-branding shrink-0">
	<?php if ( has_custom_logo() ) : ?>
		<div class="site-logo [&_img]:max-h-12 [&_img]:w-auto">
			<?php the_custom_logo(); ?>
		</div>
	<?php else : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 font-heading text-xl font-bold text-ink-900" rel="home">
			<span class="flex h-9 w-9 items-center justify-center rounded-md bg-primary-800 text-white">
				<svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true"><path d="M4 16c3-6 7-9 12-9 2 0 4 1 4 3s-2 4-6 4H8l-2 4H4z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
			</span>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>
	<?php endif; ?>
</div>
