<?php
/**
 * Homepage blog rail: one featured post + a row of recent posts.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$posts_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => false,
		'no_found_rows'       => true,
	)
);

if ( ! $posts_query->have_posts() ) {
	return;
}
?>
<section class="stride-section">
	<div class="stride-container">
		<div class="flex flex-wrap items-end justify-between gap-4" data-stride-reveal="fade-up">
			<div>
				<span class="stride-eyebrow"><?php esc_html_e( 'Journal', 'stride-commerce' ); ?></span>
				<h2 class="stride-section-heading mt-4"><?php esc_html_e( 'Stories from the road', 'stride-commerce' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) ); ?>" class="btn-secondary btn-sm">
				<?php esc_html_e( 'Read the journal', 'stride-commerce' ); ?>
			</a>
		</div>

		<div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-3">
			<?php
			$index = 0;
			while ( $posts_query->have_posts() ) :
				$posts_query->the_post();
				$is_featured = 0 === $index;
				?>
				<article class="stride-card overflow-hidden <?php echo $is_featured ? 'lg:col-span-2 lg:row-span-2' : ''; ?>" data-stride-reveal="fade-up" data-stride-reveal-delay="<?php echo esc_attr( $index * 0.08 ); ?>">
					<a href="<?php the_permalink(); ?>" class="block">
						<div class="aspect-[16/10] overflow-hidden bg-surface <?php echo $is_featured ? 'lg:aspect-[16/9]' : ''; ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'stride-blog-card', array( 'class' => 'h-full w-full object-cover transition-transform duration-slow ease-emphasized hover:scale-105' ) ); ?>
							<?php endif; ?>
						</div>
					</a>
					<div class="p-5">
						<?php
						$cats = get_the_category();
						if ( ! empty( $cats ) ) :
							?>
							<span class="stride-eyebrow"><?php echo esc_html( $cats[0]->name ); ?></span>
						<?php endif; ?>
						<h3 class="mt-3 font-heading <?php echo $is_featured ? 'text-2xl' : 'text-lg'; ?> font-bold text-ink-900">
							<a href="<?php the_permalink(); ?>" class="hover:text-primary-700"><?php the_title(); ?></a>
						</h3>
						<p class="mt-2 text-sm text-ink-500"><?php echo esc_html( stride_excerpt( $is_featured ? 26 : 16 ) ); ?></p>
						<div class="mt-4 text-xs text-ink-300">
							<?php stride_posted_on(); ?>
						</div>
					</div>
				</article>
				<?php
				$index++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
