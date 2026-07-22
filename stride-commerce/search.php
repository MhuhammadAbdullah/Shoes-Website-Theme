<?php
/**
 * The template for displaying search results.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main stride-section">
	<div class="stride-container">
		<?php stride_breadcrumbs(); ?>

		<header class="mt-4 max-w-2xl">
			<span class="stride-eyebrow"><?php esc_html_e( 'Search Results', 'stride-commerce' ); ?></span>
			<h1 class="stride-section-heading mt-4">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Results for "%s"', 'stride-commerce' ),
					'<span class="text-primary-700">' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) {
						global $product;
						$product = wc_get_product( get_the_ID() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						get_template_part( 'template-parts/content/product-card' );
					} else {
						get_template_part( 'template-parts/content/content', get_post_type() );
					}
				endwhile;
				?>
			</div>
			<div class="mt-12">
				<?php stride_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="mt-10">
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
