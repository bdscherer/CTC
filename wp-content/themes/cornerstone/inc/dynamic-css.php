<?php
/**
 * CSS custom properties generated from Customizer settings.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert hex to "r, g, b".
 *
 * @param string $hex Hex colour.
 * @return string
 */
function ctc_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return '0, 0, 0';
	}
	return hexdec( substr( $hex, 0, 2 ) ) . ', ' . hexdec( substr( $hex, 2, 2 ) ) . ', ' . hexdec( substr( $hex, 4, 2 ) );
}

/**
 * Build the variable block.
 *
 * @param string $selector Root selector.
 * @return string
 */
function ctc_dynamic_css( $selector = ':root' ) {
	$vars = array();

	foreach ( array_keys( ctc_color_settings() ) as $key ) {
		$color = ctc_mod( 'colors', $key );
		$name  = str_replace( '_', '-', $key );
		$vars[ '--ctc-' . $name ]          = $color;
		$vars[ '--ctc-' . $name . '-rgb' ] = ctc_hex_to_rgb( $color );
	}

	$heading = ctc_font( 'heading' );
	$body    = ctc_font( 'body' );

	$vars['--ctc-font-heading']    = $heading[0];
	$vars['--ctc-font-body']       = $body[0];
	$vars['--ctc-base-size']       = absint( ctc_mod( 'typography', 'base_size' ) ) . 'px';
	$vars['--ctc-heading-weight']  = absint( ctc_mod( 'typography', 'heading_weight' ) );
	$vars['--ctc-heading-scale']   = (float) ctc_mod( 'typography', 'heading_scale' );
	$vars['--ctc-container']       = absint( ctc_mod( 'layout', 'container_width' ) ) . 'px';
	$vars['--ctc-radius']          = absint( ctc_mod( 'layout', 'radius' ) ) . 'px';
	$vars['--ctc-hero-overlay']    = ctc_mod( 'section_hero', 'overlay_color' );
	$vars['--ctc-hero-opacity']    = max( 0, min( 100, (int) ctc_mod( 'section_hero', 'overlay_opacity' ) ) ) / 100;
	$vars['--ctc-hero-text']       = ctc_mod( 'section_hero', 'text_color' );

	$css = $selector . '{';
	foreach ( $vars as $prop => $value ) {
		// Values are sanitised on save; strip anything that could break out of the block.
		$css .= $prop . ':' . str_replace( array( '{', '}', ';', '<' ), '', (string) $value ) . ';';
	}
	$css .= '}';

	// Editor palette classes.
	foreach ( array_keys( ctc_color_settings() ) as $key ) {
		$slug = 'ctc-' . str_replace( '_', '-', $key );
		$css .= '.has-' . $slug . '-color{color:var(--' . $slug . ')!important}';
		$css .= '.has-' . $slug . '-background-color{background-color:var(--' . $slug . ')!important}';
	}

	return apply_filters( 'ctc_dynamic_css', $css, $selector );
}
