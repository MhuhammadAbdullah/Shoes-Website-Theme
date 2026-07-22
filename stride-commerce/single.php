<?php
/**
 * The template for displaying single blog posts.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main stride-section">
<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) : ?>
	<?php // Elementor Pro "Single" Theme Builder template took over above. ?>
<?php else : ?>
	<div class="stride-container">
		<?php stride_breadcrumbs(); ?>

		<div class="mt-6 grid grid-cols-1 gap-10 lg:grid-cols-[2fr,1fr]">

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php while ( have_posts() ) : the_post(); ?>

					<header class="max-w-3xl">
						<?php
						$cats = get_the_category();
						if ( ! empty( $cats ) ) :
							?>
							<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="stride-eyebrow"><?php echo esc_html( $cats[0]->name ); ?></a>
						<?php endif; ?>
						<h1 class="stride-section-heading mt-4 text-3xl sm:text-4xl"><?php the_title(); ?></h1>
						<div class="mt-4 flex items-center gap-3 text-sm text-ink-500">
							<?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'rounded-full' ) ); ?>
							<?php stride_posted_on(); ?>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="mt-8 overflow-hidden rounded-lg">
							<?php the_post_thumbnail( 'large', array( 'class' => 'w-full object-cover' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="prose mt-8 max-w-none prose-headings:font-heading prose-a:text-primary-700">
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

					<?php
					$tags = get_the_tags();
					if ( $tags ) :
						?>
						<div class="mt-8 flex flex-wrap gap-2">
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="rounded-pill bg-surface px-3 py-1.5 text-xs font-medium text-ink-700 hover:bg-primary-50">#<?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="mt-10 flex items-start gap-4 rounded-lg bg-surface p-6">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 56, '', '', array( 'class' => 'rounded-full' ) ); ?>
						<div>
							<p class="text-xs font-semibold uppercase tracking-wide text-ink-300"><?php esc_html_e( 'Written by', 'stride-commerce' ); ?></p>
							<p class="mt-1 font-heading text-base font-bold text-ink-900"><?php the_author(); ?></p>
							<?php if ( get_the_author_meta( 'description' ) ) : ?>
								<p class="mt-1 text-sm text-ink-500"><?php the_author_meta( 'description' ); ?></p>
							<?php endif; ?>
						</div>
					</div>

					<nav class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="<?php esc_attr_e( 'Post navigation', 'stride-commerce' ); ?>">
						<?php
						$prev_post = get_previous_post();
						$next_post = get_next_post();
						?>
						<?php if ( $prev_post ) : ?>
							<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="stride-card p-4">
								<span class="text-xs font-semibold uppercase text-ink-300"><?php esc_html_e( 'Previous', 'stride-commerce' ); ?></span>
								<span class="mt-1 block font-semibold text-ink-900"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
							</a>
						<?php endif; ?>
						<?php if ( $next_post ) : ?>
							<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="stride-card p-4 sm:text-right">
								<span class="text-xs font-semibold uppercase text-ink-300"><?php esc_html_e( 'Next', 'stride-commerce' ); ?></span>
								<span class="mt-1 block font-semibold text-ink-900"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
							</a>
						<?php endif; ?>
					</nav>

					<?php if ( comments_open() || get_comments_number() ) : ?>
						<div class="mt-12">
							<?php comments_template(); ?>
						</div>
					<?php endif; ?>

				<?php endwhile; ?>
			</article>

			<aside class="widget-area">
				<?php get_sidebar( 'blog' ); ?>
			</aside>
		</div>
	</div>
<?php endif; ?>
</main>

<?php
get_footer();
