<?php
/**
 * Empty-state markup when no posts are found.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="stride-card flex flex-col items-center gap-4 p-12 text-center">
	<svg class="h-12 w-12 text-ink-300" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>

	<?php if ( is_search() ) : ?>
		<h2 class="font-heading text-xl font-bold text-ink-900"><?php esc_html_e( 'Nothing found', 'stride-commerce' ); ?></h2>
		<p class="max-w-sm text-ink-500">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'We couldn’t find anything for "%s". Try a different search term.', 'stride-commerce' ),
				esc_html( get_search_query() )
			);
			?>
		</p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<h2 class="font-heading text-xl font-bold text-ink-900"><?php esc_html_e( 'No posts yet', 'stride-commerce' ); ?></h2>
		<p class="max-w-sm text-ink-500"><?php esc_html_e( 'Check back soon — new stories are on the way.', 'stride-commerce' ); ?></p>
	<?php endif; ?>
</div>
