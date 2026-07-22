<?php
/**
 * The template for displaying all WooCommerce pages (shop archive, product
 * category/tag archives, and single products). This is the wrapper
 * WooCommerce looks for at the theme root; woocommerce_content() renders
 * the correct inner template (archive-product.php, single-product.php,
 * etc.) from WooCommerce core or from /woocommerce/ overrides in this
 * theme, in between our own header/footer/container markup.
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

		<?php if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) : ?>
			<h1 class="stride-section-heading mt-4 text-3xl sm:text-4xl"><?php woocommerce_page_title(); ?></h1>
			<div class="mt-6 grid grid-cols-1 gap-10 lg:grid-cols-[1fr,3fr]">
				<aside class="widget-area">
					<?php get_sidebar( 'shop' ); ?>
				</aside>
				<div>
					<?php woocommerce_content(); ?>
				</div>
			</div>
		<?php else : ?>
			<div class="mt-6">
				<?php woocommerce_content(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
