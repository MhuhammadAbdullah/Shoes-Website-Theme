<?php
/**
 * Template Name: Wishlist
 * Template Post Type: page
 *
 * Assign this template to a page (e.g. slug "wishlist") from the WordPress
 * editor's Page Attributes panel to enable the wishlist page linked from
 * the header. Renders every product currently saved via Stride_Wishlist.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$product_ids = class_exists( 'Stride_Wishlist' ) ? Stride_Wishlist::get_items() : array();
?>

<main id="primary" class="site-main stride-section">
	<div class="stride-container">
		<?php stride_breadcrumbs(); ?>

		<header class="mt-4 max-w-2xl">
			<span class="stride-eyebrow"><?php esc_html_e( 'Saved Items', 'stride-commerce' ); ?></span>
			<h1 class="stride-section-heading mt-4"><?php the_title(); ?></h1>
		</header>

		<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>

			<p class="mt-8 text-ink-500"><?php esc_html_e( 'The shop is currently unavailable.', 'stride-commerce' ); ?></p>

		<?php elseif ( empty( $product_ids ) ) : ?>

			<div class="stride-card mt-10 flex flex-col items-center gap-4 p-12 text-center">
				<svg class="h-12 w-12 text-ink-300" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 17s-6.5-4-6.5-8.6C3.5 5.4 5.6 3.5 8 3.5c1 0 2 .4 2.7 1.2C11.4 3.9 12.4 3.5 13.4 3.5c2.4 0 4.5 1.9 4.5 4.9 0 4.6-6.5 8.6-6.5 8.6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
				<h2 class="font-heading text-xl font-bold text-ink-900"><?php esc_html_e( 'Your wishlist is empty', 'stride-commerce' ); ?></h2>
				<p class="max-w-sm text-ink-500"><?php esc_html_e( 'Tap the heart icon on any product to save it here for later.', 'stride-commerce' ); ?></p>
				<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary"><?php esc_html_e( 'Continue Shopping', 'stride-commerce' ); ?></a>
			</div>

		<?php else : ?>

			<div class="mt-10 grid grid-cols-2 gap-5 sm:grid-cols-3 xl:grid-cols-4">
				<?php
				foreach ( $product_ids as $product_id ) {
					global $product;
					$product = wc_get_product( $product_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					if ( $product ) {
						get_template_part( 'template-parts/content/product-card' );
					}
				}
				?>
			</div>

		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
