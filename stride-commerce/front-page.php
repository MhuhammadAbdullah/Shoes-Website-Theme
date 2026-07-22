<?php
/**
 * The front page template.
 *
 * If the assigned static front page was built with Elementor, we defer
 * entirely to its content (the_content() is filtered by Elementor to output
 * the builder's markup). Otherwise the theme renders its own premium,
 * conversion-focused homepage from the template-parts/front-page/ modules
 * below — each section is intentionally its own get_template_part() call so
 * a client can reorder, remove, or override single sections via a child
 * theme without touching the rest.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$built_with_elementor = false;
if ( is_page() && did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
	$document = \Elementor\Plugin::$instance->documents->get( get_the_ID() );
	$built_with_elementor = $document && $document->is_built_with_elementor();
}
?>

<main id="primary" class="site-main">

	<?php if ( $built_with_elementor ) : ?>

		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>

	<?php else : ?>

		<?php
		get_template_part( 'template-parts/front-page/hero' );
		get_template_part( 'template-parts/front-page/category-nav' );
		get_template_part( 'template-parts/front-page/featured-products' );
		get_template_part( 'template-parts/front-page/categories' );
		get_template_part( 'template-parts/front-page/features' );
		get_template_part( 'template-parts/front-page/technology' );
		get_template_part( 'template-parts/front-page/membership-cta' );
		get_template_part( 'template-parts/front-page/testimonials' );
		get_template_part( 'template-parts/front-page/blog' );
		?>

	<?php endif; ?>

</main>

<?php
get_footer();
