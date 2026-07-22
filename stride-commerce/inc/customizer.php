<?php
/**
 * WordPress Customizer: colors, typography, social links, footer, and the
 * site-wide announcement bar. Everything here is exposed with a live
 * postMessage preview where practical so non-technical editors get instant
 * feedback without a full page reload.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Central registry of default values so front-end code and the Customizer
 * definitions never drift out of sync.
 */
function stride_customizer_defaults() {
	return array(
		'color_primary'         => '#16241f',
		'color_secondary'       => '#5c6b62',
		'color_accent'          => '#8f5e2c',
		'color_success'         => '#2f7a4d',
		'color_warning'         => '#c94b2b',
		'color_surface'         => '#f6f4ef',
		'body_font'             => 'Manrope',
		'heading_font'          => 'Sora',
		'announcement_enabled'  => false,
		'announcement_text'     => __( 'Free shipping on orders over $75 — Shop new arrivals →', 'stride-commerce' ),
		'announcement_link'     => '',
		'footer_text'           => __( 'Premium footwear engineered for movement. Built for every stride, every street, every city.', 'stride-commerce' ),
		'contact_phone'         => '1-800-555-0134',
		'contact_email'         => 'support@example.com',
		'contact_address'       => '',
		'social_instagram'      => '',
		'social_facebook'       => '',
		'social_twitter'        => '',
		'social_youtube'        => '',
		'social_tiktok'         => '',
		'hero_eyebrow'            => __( 'New Season Collection', 'stride-commerce' ),
		'hero_heading'            => __( 'Engineered for every stride you take', 'stride-commerce' ),
		'hero_subheading'         => __( 'Premium footwear built with adaptive cushioning, breathable materials, and a fit tuned for real movement — from morning runs to late-night city walks.', 'stride-commerce' ),
		'hero_cta_primary_text'   => __( 'Shop Collection', 'stride-commerce' ),
		'hero_cta_primary_url'    => '',
		'hero_cta_secondary_text' => __( 'Explore Technology', 'stride-commerce' ),
		'hero_cta_secondary_url'  => '',
		'hero_image'              => '',
		'hero_stat_rating'        => '4.9',
		'hero_stat_customers'     => __( '10,000+ happy customers', 'stride-commerce' ),
		'copyright_text'        => sprintf(
			/* translators: %s: current year. */
			__( '© %s Stride Commerce. All rights reserved.', 'stride-commerce' ),
			gmdate( 'Y' )
		),
	);
}

/**
 * Shorthand accessor: stride_get_option( 'color_primary' ).
 */
function stride_get_option( $key ) {
	$defaults = stride_customizer_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'stride_' . $key, $default );
}

/**
 * Register all Customizer panels, sections, settings & controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function stride_customize_register( $wp_customize ) {
	$defaults = stride_customizer_defaults();

	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	/* ---------------------------------------------------------------
	 * Panel: Stride Theme Options
	 * ------------------------------------------------------------- */
	$wp_customize->add_panel(
		'stride_theme_options',
		array(
			'title'    => __( 'Stride Theme Options', 'stride-commerce' ),
			'priority' => 30,
		)
	);

	/* ---- Section: Brand Colors ---- */
	$wp_customize->add_section(
		'stride_colors',
		array(
			'title' => __( 'Brand Colors', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$color_fields = array(
		'color_primary'   => __( 'Primary Color', 'stride-commerce' ),
		'color_secondary' => __( 'Secondary Color', 'stride-commerce' ),
		'color_accent'    => __( 'Accent Color', 'stride-commerce' ),
		'color_success'   => __( 'Success Color', 'stride-commerce' ),
		'color_warning'   => __( 'Warning / Sale Color', 'stride-commerce' ),
		'color_surface'   => __( 'Surface / Background Tint', 'stride-commerce' ),
	);

	foreach ( $color_fields as $key => $label ) {
		$wp_customize->add_setting(
			'stride_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'stride_' . $key,
				array(
					'label'   => $label,
					'section' => 'stride_colors',
				)
			)
		);
	}

	/* ---- Section: Typography ---- */
	$wp_customize->add_section(
		'stride_typography',
		array(
			'title' => __( 'Typography', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$font_choices = array(
		'Manrope'    => 'Manrope',
		'Sora'       => 'Sora',
		'Inter'      => 'Inter',
		'Poppins'    => 'Poppins',
		'Space Grotesk' => 'Space Grotesk',
	);

	$wp_customize->add_setting(
		'stride_body_font',
		array(
			'default'           => $defaults['body_font'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'stride_body_font',
		array(
			'type'    => 'select',
			'label'   => __( 'Body Font', 'stride-commerce' ),
			'section' => 'stride_typography',
			'choices' => $font_choices,
		)
	);

	$wp_customize->add_setting(
		'stride_heading_font',
		array(
			'default'           => $defaults['heading_font'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'stride_heading_font',
		array(
			'type'    => 'select',
			'label'   => __( 'Heading Font', 'stride-commerce' ),
			'section' => 'stride_typography',
			'choices' => $font_choices,
		)
	);

	/* ---- Section: Announcement Bar ---- */
	$wp_customize->add_section(
		'stride_announcement',
		array(
			'title' => __( 'Announcement Bar', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$wp_customize->add_setting(
		'stride_announcement_enabled',
		array(
			'default'           => $defaults['announcement_enabled'],
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'stride_announcement_enabled',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Show announcement bar', 'stride-commerce' ),
			'section' => 'stride_announcement',
		)
	);

	$wp_customize->add_setting(
		'stride_announcement_text',
		array(
			'default'           => $defaults['announcement_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'stride_announcement_text',
		array(
			'type'    => 'text',
			'label'   => __( 'Announcement Text', 'stride-commerce' ),
			'section' => 'stride_announcement',
		)
	);

	$wp_customize->add_setting(
		'stride_announcement_link',
		array(
			'default'           => $defaults['announcement_link'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'stride_announcement_link',
		array(
			'type'    => 'url',
			'label'   => __( 'Announcement Link (optional)', 'stride-commerce' ),
			'section' => 'stride_announcement',
		)
	);

	/* ---- Section: Contact Information ---- */
	$wp_customize->add_section(
		'stride_contact',
		array(
			'title' => __( 'Contact Information', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$contact_fields = array(
		'contact_phone'   => array( 'text', __( 'Phone Number', 'stride-commerce' ), 'sanitize_text_field' ),
		'contact_email'   => array( 'email', __( 'Support Email', 'stride-commerce' ), 'sanitize_email' ),
		'contact_address' => array( 'textarea', __( 'Store Address', 'stride-commerce' ), 'sanitize_textarea_field' ),
	);
	foreach ( $contact_fields as $key => $field ) {
		list( $type, $label, $sanitize ) = $field;
		$wp_customize->add_setting(
			'stride_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'stride_' . $key,
			array(
				'type'    => $type,
				'label'   => $label,
				'section' => 'stride_contact',
			)
		);
	}

	/* ---- Section: Social Links ---- */
	$wp_customize->add_section(
		'stride_social',
		array(
			'title' => __( 'Social Links', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$socials = array(
		'social_instagram' => 'Instagram',
		'social_facebook'  => 'Facebook',
		'social_twitter'   => 'X / Twitter',
		'social_youtube'   => 'YouTube',
		'social_tiktok'    => 'TikTok',
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'stride_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'stride_' . $key,
			array(
				'type'    => 'url',
				'label'   => $label,
				'section' => 'stride_social',
			)
		);
	}

	/* ---- Section: Footer ---- */
	$wp_customize->add_section(
		'stride_footer',
		array(
			'title' => __( 'Footer', 'stride-commerce' ),
			'panel' => 'stride_theme_options',
		)
	);

	$wp_customize->add_setting(
		'stride_footer_text',
		array(
			'default'           => $defaults['footer_text'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'stride_footer_text',
		array(
			'type'    => 'textarea',
			'label'   => __( 'Footer Brand Statement', 'stride-commerce' ),
			'section' => 'stride_footer',
		)
	);

	$wp_customize->add_setting(
		'stride_copyright_text',
		array(
			'default'           => $defaults['copyright_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'stride_copyright_text',
		array(
			'type'    => 'text',
			'label'   => __( 'Copyright Line', 'stride-commerce' ),
			'section' => 'stride_footer',
		)
	);

	/* ---- Section: Homepage Hero ---- */
	$wp_customize->add_section(
		'stride_hero',
		array(
			'title'       => __( 'Homepage Hero', 'stride-commerce' ),
			'panel'       => 'stride_theme_options',
			'description' => __( 'Used only when the homepage is not built with Elementor.', 'stride-commerce' ),
		)
	);

	$hero_text_fields = array(
		'hero_eyebrow'            => array( 'text', __( 'Eyebrow Badge', 'stride-commerce' ) ),
		'hero_heading'            => array( 'text', __( 'Headline', 'stride-commerce' ) ),
		'hero_subheading'         => array( 'textarea', __( 'Supporting Text', 'stride-commerce' ) ),
		'hero_cta_primary_text'   => array( 'text', __( 'Primary Button Text', 'stride-commerce' ) ),
		'hero_cta_primary_url'    => array( 'url', __( 'Primary Button Link', 'stride-commerce' ) ),
		'hero_cta_secondary_text' => array( 'text', __( 'Secondary Button Text', 'stride-commerce' ) ),
		'hero_cta_secondary_url'  => array( 'url', __( 'Secondary Button Link', 'stride-commerce' ) ),
		'hero_stat_rating'        => array( 'text', __( 'Stat: Rating (e.g. 4.9)', 'stride-commerce' ) ),
		'hero_stat_customers'     => array( 'text', __( 'Stat: Customer Label', 'stride-commerce' ) ),
	);
	foreach ( $hero_text_fields as $key => $field ) {
		list( $type, $label ) = $field;
		$sanitize = 'url' === $type ? 'esc_url_raw' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting(
			'stride_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'stride_' . $key,
			array(
				'type'    => $type,
				'label'   => $label,
				'section' => 'stride_hero',
			)
		);
	}

	$wp_customize->add_setting(
		'stride_hero_image',
		array(
			'default'           => $defaults['hero_image'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'stride_hero_image',
			array(
				'label'     => __( 'Hero Image', 'stride-commerce' ),
				'section'   => 'stride_hero',
				'mime_type' => 'image',
			)
		)
	);
}
add_action( 'customize_register', 'stride_customize_register' );

/**
 * Output Customizer-driven values as CSS custom properties so every
 * stylesheet (theme + Elementor) can reference `var(--stride-color-primary)`.
 */
function stride_customizer_css_vars() {
	$color_props = array(
		'--stride-color-primary'   => 'color_primary',
		'--stride-color-secondary' => 'color_secondary',
		'--stride-color-accent'    => 'color_accent',
		'--stride-color-success'   => 'color_success',
		'--stride-color-warning'   => 'color_warning',
		'--stride-color-surface'   => 'color_surface',
	);

	$font_props = array(
		'--stride-font-body'    => 'body_font',
		'--stride-font-heading' => 'heading_font',
	);

	$declarations = '';

	foreach ( $color_props as $prop => $option_key ) {
		// Re-validate at output time: <style> is an HTML "raw text" element,
		// so esc_html()/esc_attr() would HTML-entity-encode characters like
		// quotes without the browser ever decoding them back — sanitize for
		// CSS validity instead, not for HTML context.
		$hex = sanitize_hex_color( stride_get_option( $option_key ) );
		if ( $hex ) {
			$declarations .= $prop . ':' . $hex . ';';
		}
	}

	foreach ( $font_props as $prop => $option_key ) {
		// Font family names only need letters, numbers, spaces and hyphens;
		// strip anything else so no stray value can break out of the
		// declaration (e.g. quotes, semicolons, braces).
		$font_name = preg_replace( '/[^A-Za-z0-9\s\-]/', '', (string) stride_get_option( $option_key ) );
		$font_name = trim( $font_name );
		if ( $font_name ) {
			$declarations .= $prop . ":'" . $font_name . "', sans-serif;";
		}
	}

	if ( ! $declarations ) {
		return;
	}

	echo '<style id="stride-customizer-vars">:root{' . $declarations . '}</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $declarations is built exclusively from sanitize_hex_color() output and a whitelist-filtered font name, not raw user HTML.
}
add_action( 'wp_head', 'stride_customizer_css_vars', 20 );

/**
 * Live-preview JS for the Customizer (postMessage transport bindings).
 */
function stride_customize_preview_js() {
	wp_enqueue_script(
		'stride-customizer-preview',
		STRIDE_URI . '/assets/js/customizer-preview.js',
		array( 'customize-preview' ),
		STRIDE_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'stride_customize_preview_js' );
