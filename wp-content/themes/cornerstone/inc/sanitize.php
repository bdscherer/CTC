<?php
/**
 * Sanitisation for every schema field type.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitise a value according to a field definition.
 *
 * @param mixed $value Raw value.
 * @param array $def   Field definition.
 * @return mixed
 */
function ctc_sanitize_value( $value, $def ) {
	$type = isset( $def['type'] ) ? $def['type'] : 'text';

	switch ( $type ) {
		case 'checkbox':
			return ! empty( $value ) && 'false' !== $value;

		case 'number':
			$num = is_numeric( $value ) ? $value + 0 : ( isset( $def['default'] ) ? $def['default'] : 0 );
			if ( isset( $def['min'] ) ) {
				$num = max( $def['min'], $num );
			}
			if ( isset( $def['max'] ) ) {
				$num = min( $def['max'], $num );
			}
			return $num;

		case 'image':
		case 'page':
		case 'category':
			return absint( $value );

		case 'color':
			$color = sanitize_hex_color( $value );
			return $color ? $color : ( isset( $def['default'] ) ? $def['default'] : '' );

		case 'select':
			$value = (string) $value;
			if ( isset( $def['choices'][ $value ] ) ) {
				return $value;
			}
			return isset( $def['default'] ) ? $def['default'] : (string) key( $def['choices'] );

		case 'sortable':
			$allowed = array_keys( $def['choices'] );
			$items   = array_filter( array_map( 'sanitize_key', explode( ',', (string) $value ) ) );
			$items   = array_values( array_intersect( array_unique( $items ), $allowed ) );
			// Append any sections added after the order was saved.
			foreach ( $allowed as $key ) {
				if ( ! in_array( $key, $items, true ) ) {
					$items[] = $key;
				}
			}
			return implode( ',', $items );

		case 'url':
			return ctc_sanitize_link( $value );

		case 'email':
			return sanitize_email( $value );

		case 'slug':
			return sanitize_title( $value );

		case 'textarea':
			return sanitize_textarea_field( $value );

		case 'html':
			return wp_kses_post( $value );

		case 'embed':
			return current_user_can( 'unfiltered_html' ) ? (string) $value : wp_kses_post( $value );

		case 'repeater':
			return ctc_sanitize_repeater( $value, $def );

		case 'label':
			// Preserve a lone space (= "hide this label").
			$value = (string) $value;
			$clean = sanitize_text_field( $value );
			return ( '' === $clean && '' !== $value ) ? ' ' : $clean;

		case 'text':
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Accepts absolute URLs, relative paths, anchors, mailto: and tel:.
 *
 * @param string $value Raw.
 * @return string
 */
function ctc_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	if ( '/' === $value[0] && ( ! isset( $value[1] ) || '/' !== $value[1] ) ) {
		return '/' . ltrim( preg_replace( '~[^A-Za-z0-9\-._\~/?#&=%+]~', '', $value ), '/' );
	}
	return esc_url_raw( $value, array( 'http', 'https', 'mailto', 'tel', 'sms' ) );
}

/**
 * Sanitise repeater JSON.
 *
 * @param mixed $value JSON string or array.
 * @param array $def   Field definition.
 * @return string JSON.
 */
function ctc_sanitize_repeater( $value, $def ) {
	$rows = is_array( $value ) ? $value : json_decode( wp_unslash( (string) $value ), true );
	if ( ! is_array( $rows ) ) {
		return '[]';
	}
	$clean = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$item  = array();
		$empty = true;
		foreach ( $def['fields'] as $key => $sub ) {
			$raw          = isset( $row[ $key ] ) ? $row[ $key ] : '';
			$item[ $key ] = ctc_sanitize_value( $raw, $sub );
			if ( 'select' !== $sub['type'] && 'checkbox' !== $sub['type'] && ! empty( $item[ $key ] ) ) {
				$empty = false;
			}
		}
		if ( ! $empty ) {
			$clean[] = $item;
		}
		if ( ! empty( $def['max'] ) && count( $clean ) >= $def['max'] ) {
			break;
		}
	}
	return wp_json_encode( $clean );
}
