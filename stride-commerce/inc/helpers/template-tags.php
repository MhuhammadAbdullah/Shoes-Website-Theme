<?php
/**
 * General template tags used across templates & template-parts.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Breadcrumb trail. SEO-friendly, schema.org BreadcrumbList markup, and
 * safe to call from any template (falls back gracefully on the front page).
 */
function stride_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$trail = array(
		array(
			'label' => __( 'Home', 'stride-commerce' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() || is_product() ) ) {
		$trail[] = array(
			'label' => __( 'Shop', 'stride-commerce' ),
			'url'   => get_permalink( wc_get_page_id( 'shop' ) ),
		);
		if ( is_product_category() ) {
			$trail[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
		} elseif ( is_product() ) {
			$trail[] = array( 'label' => get_the_title(), 'url' => '' );
		}
	} elseif ( is_singular( 'post' ) ) {
		$trail[] = array( 'label' => __( 'Blog', 'stride-commerce' ), 'url' => get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) );
		$trail[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_category() || is_tag() ) {
		$trail[] = array( 'label' => single_cat_title( '', false ), 'url' => '' );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$trail[] = array( 'label' => sprintf( __( 'Search results for "%s"', 'stride-commerce' ), get_search_query() ), 'url' => '' );
	} elseif ( is_404() ) {
		$trail[] = array( 'label' => __( '404', 'stride-commerce' ), 'url' => '' );
	} elseif ( is_page() ) {
		$trail[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_singular() ) {
		$trail[] = array( 'label' => get_the_title(), 'url' => '' );
	}

	$list_items = array();
	echo '<nav class="stride-breadcrumbs text-sm text-ink-500" aria-label="' . esc_attr__( 'Breadcrumb', 'stride-commerce' ) . '"><ol class="flex flex-wrap items-center gap-1.5" itemscope itemtype="https://schema.org/BreadcrumbList">';
	foreach ( $trail as $i => $crumb ) {
		$position = $i + 1;
		echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-1.5">';
		if ( ! empty( $crumb['url'] ) && $position !== count( $trail ) ) {
			printf(
				'<a itemprop="item" href="%1$s" class="hover:text-primary-700 transition-colors"><span itemprop="name">%2$s</span></a>',
				esc_url( $crumb['url'] ),
				esc_html( $crumb['label'] )
			);
		} else {
			printf( '<span itemprop="name" class="text-ink-900 font-medium">%s</span>', esc_html( $crumb['label'] ) );
		}
		echo '<meta itemprop="position" content="' . esc_attr( $position ) . '" />';
		if ( $position !== count( $trail ) ) {
			echo '<span aria-hidden="true" class="text-ink-300">/</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Trimmed excerpt with a configurable word count — used on blog cards.
 */
function stride_excerpt( $word_count = 20 ) {
	$excerpt = get_the_excerpt();
	return wp_trim_words( $excerpt, $word_count, '…' );
}

/**
 * Estimated reading time in minutes for the current post.
 */
function stride_reading_time() {
	$content     = get_post_field( 'post_content', get_the_ID() );
	$word_count  = str_word_count( wp_strip_all_tags( $content ) );
	$minutes     = max( 1, (int) ceil( $word_count / 200 ) );
	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'stride-commerce' ), $minutes );
}

/**
 * Post meta line: author, date, reading time — used on blog cards & single posts.
 */
function stride_posted_on() {
	printf(
		'<span class="post-author">%1$s</span><span aria-hidden="true" class="mx-2 text-ink-300">·</span><time class="post-date" datetime="%2$s">%3$s</time><span aria-hidden="true" class="mx-2 text-ink-300">·</span><span class="post-reading-time">%4$s</span>',
		esc_html( get_the_author() ),
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( stride_reading_time() )
	);
}

/**
 * Render a static 5-star rating (used for testimonial cards where no WC
 * product review object is available).
 *
 * @param float $rating 0–5.
 */
function stride_render_stars( $rating = 5 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$full   = (int) floor( $rating );
	$half   = ( $rating - $full ) >= 0.5;

	echo '<span class="stride-rating" role="img" aria-label="' . esc_attr(
		/* translators: %s: numeric rating out of 5. */
		sprintf( __( 'Rated %s out of 5', 'stride-commerce' ), $rating )
	) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $i <= $full ) {
			echo '<svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.6l2.6 5.4 5.9.8-4.3 4.1 1 5.9L10 14.9l-5.2 2.9 1-5.9L1.5 7.8l5.9-.8L10 1.6z"/></svg>';
		} elseif ( $half && $i === $full + 1 ) {
			echo '<svg class="h-4 w-4 fill-current opacity-50" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.6l2.6 5.4 5.9.8-4.3 4.1 1 5.9L10 14.9l-5.2 2.9 1-5.9L1.5 7.8l5.9-.8L10 1.6z"/></svg>';
		} else {
			echo '<svg class="h-4 w-4 fill-current opacity-20" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.6l2.6 5.4 5.9.8-4.3 4.1 1 5.9L10 14.9l-5.2 2.9 1-5.9L1.5 7.8l5.9-.8L10 1.6z"/></svg>';
		}
	}
	echo '</span>';
}

/**
 * Inline SVG icon sprite loader — keeps markup free of external icon-font
 * requests. Icons live in assets/images/icons/{name}.svg.
 *
 * @param string $name  Icon file name (no extension).
 * @param string $class Additional CSS classes.
 */
function stride_icon( $name, $class = 'h-5 w-5' ) {
	$path = STRIDE_DIR . '/assets/images/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $path ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted theme-bundled SVGs only.
	echo '<span class="stride-icon inline-flex ' . esc_attr( $class ) . '" aria-hidden="true">' . file_get_contents( $path ) . '</span>';
}

/**
 * Numbered pagination (used on archive/blog/shop templates).
 */
function stride_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => stride_pagination_arrow( 'prev' ),
			'next_text' => stride_pagination_arrow( 'next' ),
			'screen_reader_text' => __( 'Posts navigation', 'stride-commerce' ),
			'class'     => 'stride-pagination',
		)
	);
}

/**
 * Small helper for the pagination arrow markup.
 */
function stride_pagination_arrow( $dir ) {
	$label = 'prev' === $dir ? __( 'Previous', 'stride-commerce' ) : __( 'Next', 'stride-commerce' );
	return '<span class="sr-only">' . esc_html( $label ) . '</span><span aria-hidden="true">' . ( 'prev' === $dir ? '←' : '→' ) . '</span>';
}

/**
 * Whether the current query is the WooCommerce shop / product archive.
 * Safe to call even when WooCommerce is inactive.
 */
function stride_is_shop_context() {
	return function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() );
}

/**
 * Custom comment markup for wp_list_comments() — Tailwind-styled, threaded.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    wp_list_comments() args.
 * @param int        $depth   Nesting depth.
 */
function stride_comment_markup( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_html( $tag ); ?> <?php comment_class( 'stride-card p-5' ); ?> id="comment-<?php comment_ID(); ?>">
		<div class="flex items-start gap-3">
			<?php echo get_avatar( $comment, 44, '', '', array( 'class' => 'rounded-full shrink-0' ) ); ?>
			<div class="flex-1">
				<div class="flex flex-wrap items-baseline gap-2">
					<span class="font-semibold text-ink-900"><?php echo get_comment_author_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<time class="text-xs text-ink-300" datetime="<?php comment_time( DATE_W3C ); ?>">
						<a href="<?php echo esc_url( get_comment_link( $comment ) ); ?>" class="hover:text-primary-700">
							<?php comment_date(); ?>
						</a>
					</time>
				</div>

				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="mt-2 text-sm italic text-warning"><?php esc_html_e( 'Your comment is awaiting moderation.', 'stride-commerce' ); ?></p>
				<?php endif; ?>

				<div class="comment-text mt-2 text-sm text-ink-700">
					<?php comment_text(); ?>
				</div>

				<?php
				comment_reply_link(
					array_merge(
						$args,
						array(
							'reply_text' => __( 'Reply', 'stride-commerce' ),
							'depth'      => $depth,
							'max_depth'  => $args['max_depth'],
							'before'     => '<div class="mt-2 text-xs font-semibold [&_a]:text-primary-700 [&_a]:hover:underline">',
							'after'      => '</div>',
						)
					)
				);
				?>
			</div>
		</div>
	<?php
}
