<?php
/**
 * The template for displaying all static pages.
 *
 * Defers to Elementor when the page was built with it (same pattern as
 * front-page.php), so the entire site — About, Services, Contact, FAQ,
 * Landing Pages — is editable in Elementor Theme Builder without any
 * template overrides needed per page.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$built_with_elementor = false;
if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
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

		<div class="stride-section">
			<div class="stride-container max-w-3xl">
				<?php stride_breadcrumbs(); ?>

				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<header class="mb-8">
						<h1 class="stride-section-heading"><?php the_title(); ?></h1>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="mb-8 overflow-hidden rounded-lg">
							<?php the_post_thumbnail( 'large', array( 'class' => 'w-full object-cover' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="prose max-w-none prose-headings:font-heading prose-a:text-primary-700">
						<?php the_content(); ?>
					</div>

					<?php
					wp_link_pages(
						array(
							'before' => '<nav class="page-links mt-8 text-sm text-ink-500">' . esc_html__( 'Pages:', 'stride-commerce' ),
							'after'  => '</nav>',
						)
					);
					?>

					<?php if ( comments_open() || get_comments_number() ) : ?>
						<div class="mt-12">
							<?php comments_template(); ?>
						</div>
					<?php endif; ?>

				<?php endwhile; ?>
			</div>
		</div>

	<?php endif; ?>

</main>

<?php
get_footer();
