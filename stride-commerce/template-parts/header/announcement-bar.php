<?php
/**
 * Site-wide announcement bar, controlled from Customizer → Announcement Bar.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! stride_get_option( 'announcement_enabled' ) ) {
	return;
}

$text = stride_get_option( 'announcement_text' );
if ( ! $text ) {
	return;
}

$link = stride_get_option( 'announcement_link' );
$tag  = $link ? 'a' : 'div';
?>
<div class="stride-announcement bg-primary-900 text-white">
	<div class="stride-container">
		<<?php echo esc_html( $tag ); ?>
			class="flex items-center justify-center gap-2 py-2.5 text-center text-xs font-medium tracking-wide sm:text-sm"
			<?php echo $link ? 'href="' . esc_url( $link ) . '"' : ''; ?>
		>
			<?php echo esc_html( $text ); ?>
		</<?php echo esc_html( $tag ); ?>>
	</div>
</div>
