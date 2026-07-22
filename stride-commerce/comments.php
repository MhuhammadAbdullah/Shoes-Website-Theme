<?php
/**
 * The template for displaying comments.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="font-heading text-xl font-bold text-ink-900">
			<?php
			$comment_count = get_comments_number();
			if ( 1 === (int) $comment_count ) {
				esc_html_e( '1 Comment', 'stride-commerce' );
			} else {
				printf(
					/* translators: %s: number of comments. */
					esc_html( _n( '%s Comment', '%s Comments', $comment_count, 'stride-commerce' ) ),
					esc_html( number_format_i18n( $comment_count ) )
				);
			}
			?>
		</h2>

		<ol class="comment-list mt-6 space-y-6">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
					'callback'    => 'stride_comment_markup',
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => stride_pagination_arrow( 'prev' ),
				'next_text' => stride_pagination_arrow( 'next' ),
			)
		);
		?>

	<?php endif; ?>

	<?php if ( comments_open() ) : ?>
		<div class="mt-8">
			<?php comment_form(); ?>
		</div>
	<?php elseif ( get_comments_number() ) : ?>
		<p class="mt-6 text-sm text-ink-500"><?php esc_html_e( 'Comments are closed.', 'stride-commerce' ); ?></p>
	<?php endif; ?>
</div>
