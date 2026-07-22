<?php
/**
 * The header for our theme.
 *
 * If Elementor Pro's Theme Builder has a "Header" template assigned, it
 * takes over completely and this markup is skipped — see the location
 * check below. Otherwise the theme's own premium header renders.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'stride-commerce' ); ?></a>

<?php
/*
 * Standard Elementor Pro Theme Builder integration pattern: attempt to
 * render an assigned "header" location; if Elementor Pro isn't active or
 * no header template has been assigned there, elementor_theme_do_location()
 * returns false without printing anything, and we fall back to the
 * theme's own header below.
 */
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	?>

	<?php get_template_part( 'template-parts/header/announcement-bar' ); ?>

	<header id="masthead" class="site-header sticky top-0 z-40 w-full transition-colors duration-base ease-emphasized" data-transparent="<?php echo is_front_page() ? 'true' : 'false'; ?>">
		<div class="stride-container flex h-20 items-center justify-between gap-4 lg:gap-8">

			<?php get_template_part( 'template-parts/header/site-branding' ); ?>

			<nav id="site-navigation" class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Primary', 'stride-commerce' ); ?>">
				<?php get_template_part( 'template-parts/header/nav-primary' ); ?>
			</nav>

			<?php get_template_part( 'template-parts/header/header-actions' ); ?>
		</div>
	</header>

	<?php get_template_part( 'template-parts/header/mobile-menu' ); ?>

<?php endif; ?>

<div id="page" class="site">
