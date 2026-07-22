<?php
/**
 * The template for displaying blog archives: category, tag, date, author.
 * (Product archives are handled by WooCommerce via woocommerce.php.)
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main stride-section">
<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) : ?>
	<?php // Elementor Pro "Archive" Theme Builder template took over above. ?>
<?php else : ?>
	<div class="stride-container">
		<?php stride_breadcrumbs(); ?>

		<header class="mt-4 max-w-2xl">
			<span class="stride-eyebrow"><?php esc_html_e( 'Journal', 'stride-commerce' ); ?></span>
			<h1 class="stride-section-heading mt-4"><?php the_archive_title(); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<div class="mt-3 text-ink-500"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</header>

		<div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-[2fr,1fr]">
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
<?php endif; ?>
</main>

<?php
get_footer();
