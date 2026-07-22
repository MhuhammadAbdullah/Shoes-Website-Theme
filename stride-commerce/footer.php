<?php
/**
 * The footer for our theme.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</div><!-- #page -->

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>

	<footer id="colophon" class="site-footer bg-primary-800 text-white">
		<?php get_template_part( 'template-parts/footer/footer-newsletter' ); ?>
		<?php get_template_part( 'template-parts/footer/footer-columns' ); ?>
		<?php get_template_part( 'template-parts/footer/footer-bottom' ); ?>
	</footer>

<?php endif; ?>

<?php get_template_part( 'template-parts/content/quick-view-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
