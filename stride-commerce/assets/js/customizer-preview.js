/**
 * Live Customizer preview bindings (postMessage transport). Loaded only
 * inside the Customizer preview iframe — see inc/customizer.php:
 * stride_customize_preview_js().
 *
 * @package StrideCommerce
 */

( function ( wp, $ ) {
	if ( ! wp || ! wp.customize ) {
		return;
	}

	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( newVal ) {
			$( '.site-branding a' ).each( function () {
				if ( ! $( this ).find( 'img' ).length ) {
					$( this ).text( newVal );
				}
			} );
		} );
	} );

	const colorMap = {
		stride_color_primary: '--stride-color-primary',
		stride_color_secondary: '--stride-color-secondary',
		stride_color_accent: '--stride-color-accent',
		stride_color_success: '--stride-color-success',
		stride_color_warning: '--stride-color-warning',
		stride_color_surface: '--stride-color-surface',
	};

	Object.keys( colorMap ).forEach( function ( settingId ) {
		wp.customize( settingId, function ( value ) {
			value.bind( function ( newVal ) {
				document.documentElement.style.setProperty( colorMap[ settingId ], newVal );
			} );
		} );
	} );
} )( window.wp, window.jQuery );
