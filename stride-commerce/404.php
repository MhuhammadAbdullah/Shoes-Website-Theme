<?php
/**
 * The template for displaying 404 (not found) pages.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$shop_url = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
?>

<main id="primary" class="site-main stride-section">
	<div class="stride-container flex flex-col items-center gap-6 py-10 text-center">
		<span class="font-heading text-7xl font-bold text-primary-100 sm:text-8xl">404</span>
		<h1 class="stride-section-heading text-2xl sm:text-3xl"><?php esc_html_e( 'This page took a wrong turn', 'stride-commerce' ); ?></h1>
		<p class="max-w-md text-ink-500"><?php esc_html_e( 'The page you’re looking for doesn’t exist or may have moved. Let’s get you back on track.', 'stride-commerce' ); ?></p>

		<div class="mx-auto mt-2 w-full max-w-md">
			<?php get_search_form(); ?>
		</div>

		<div class="mt-4 flex flex-wrap items-center justify-center gap-4">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary"><?php esc_html_e( 'Back to Home', 'stride-commerce' ); ?></a>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-secondary"><?php esc_html_e( 'Continue Shopping', 'stride-commerce' ); ?></a>
		</div>
	</div>
</main>

<?php
get_footer();
