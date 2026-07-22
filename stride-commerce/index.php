<?php
/**
 * The main template file — fallback for any query WordPress can't match to
 * a more specific template (also used for the blog when "Your latest
 * posts" is the front-page display setting).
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

		<?php if ( ! is_front_page() && ! is_home() ) : ?>
			<?php stride_breadcrumbs(); ?>
		<?php endif; ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<h1 class="stride-section-heading mb-10"><?php single_post_title(); ?></h1>
		<?php endif; ?>

		<div class="grid grid-cols-1 gap-10 lg:grid-cols-[2fr,1fr]">
			<div>
				<?php if ( have_posts() ) : ?>
					<div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content/content', get_post_type() );
						endwhile;
						?>
					</div>
					<div class="mt-12">
						<?php stride_pagination(); ?>
					</div>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
				<?php endif; ?>
			</div>

			<aside class="widget-area">
				<?php get_sidebar( 'blog' ); ?>
			</aside>
		</div>

	</div>
</main>

<?php
get_footer();
