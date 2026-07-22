<?php
/**
 * Post card used in the blog index, archives, and search results.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'stride-card overflow-hidden' ); ?>>
	<a href="<?php the_permalink(); ?>" class="block">
		<div class="aspect-[16/10] overflow-hidden bg-surface">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'stride-blog-card', array( 'class' => 'h-full w-full object-cover transition-transform duration-slow ease-emphasized hover:scale-105' ) ); ?>
			<?php else : ?>
				<div class="flex h-full w-full items-center justify-center text-ink-300">
					<svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M3 15l5-5 4 4 3-3 6 6" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
				</div>
			<?php endif; ?>
		</div>
	</a>
	<div class="p-5">
		<?php
		$cats = get_the_category();
		if ( ! empty( $cats ) ) :
			?>
			<a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>" class="stride-eyebrow"><?php echo esc_html( $cats[0]->name ); ?></a>
		<?php endif; ?>
		<h2 class="mt-3 font-heading text-lg font-bold text-ink-900">
			<a href="<?php the_permalink(); ?>" class="hover:text-primary-700"><?php the_title(); ?></a>
		</h2>
		<p class="mt-2 text-sm text-ink-500"><?php echo esc_html( stride_excerpt( 18 ) ); ?></p>
		<div class="mt-4 text-xs text-ink-300">
			<?php stride_posted_on(); ?>
		</div>
	</div>
</article>
