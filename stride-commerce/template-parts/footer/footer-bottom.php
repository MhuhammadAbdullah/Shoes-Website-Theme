<?php
/**
 * Footer bottom bar: copyright + legal policy links.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="border-t border-white/10">
	<div class="stride-container flex flex-col items-center justify-between gap-3 py-6 text-xs text-primary-100 sm:flex-row">
		<p><?php echo esc_html( stride_get_option( 'copyright_text' ) ); ?></p>
		<nav aria-label="<?php esc_attr_e( 'Legal', 'stride-commerce' ); ?>">
			<ul class="flex flex-wrap items-center gap-x-5 gap-y-2">
				<?php
				$privacy_id = get_option( 'wp_page_for_privacy_policy' );
				if ( $privacy_id ) :
					?>
					<li><a class="hover:text-white" href="<?php echo esc_url( get_permalink( $privacy_id ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'stride-commerce' ); ?></a></li>
				<?php endif; ?>
				<?php if ( function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id() ) : ?>
					<li><a class="hover:text-white" href="<?php echo esc_url( get_permalink( wc_terms_and_conditions_page_id() ) ); ?>"><?php esc_html_e( 'Terms of Service', 'stride-commerce' ); ?></a></li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
</div>
