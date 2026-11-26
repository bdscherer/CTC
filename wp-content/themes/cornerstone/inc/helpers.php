<?php
/**
 * Setting accessors and small utilities.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme-mod name for a schema field.
 *
 * @param string $section Section ID.
 * @param string $field   Field ID.
 * @return string
 */
function ctc_setting_id( $section, $field ) {
	return 'ctc_' . $section . '_' . $field;
}

/**
 * Field definition lookup.
 *
 * @param string $section Section ID.
 * @param string $field   Field ID.
 * @return array|null
 */
function ctc_field( $section, $field ) {
	$map = ctc_fields_by_section();
	return isset( $map[ $section ][ $field ] ) ? $map[ $section ][ $field ] : null;
}

/**
 * Default for a field.
 *
 * @param string $section Section ID.
 * @param string $field   Field ID.
 * @return mixed
 */
function ctc_default( $section, $field ) {
	$def = ctc_field( $section, $field );
	if ( 'text' === $section ) {
		$defaults = ctc_text_defaults();
		return isset( $defaults[ $field ] ) ? $defaults[ $field ] : '';
	}
	if ( ! $def ) {
		return '';
	}
	if ( array_key_exists( 'default', $def ) ) {
		return $def['default'];
	}
	switch ( $def['type'] ) {
		case 'checkbox':
			return false;
		case 'image':
		case 'page':
		case 'category':
		case 'number':
			return 0;
		case 'repeater':
			return '[]';
		default:
			return '';
	}
}

/**
 * Read a theme setting.
 *
 * @param string $section Section ID.
 * @param string $field   Field ID.
 * @return mixed
 */
function ctc_mod( $section, $field ) {
	$value = get_theme_mod( ctc_setting_id( $section, $field ), ctc_default( $section, $field ) );
	return apply_filters( 'ctc_mod', $value, $section, $field );
}

/**
 * Interface label. An empty saved value falls back to the default; a value
 * containing only whitespace deliberately hides the label.
 *
 * @param string $key Label key.
 * @return string
 */
function ctc_text( $key ) {
	$saved = get_theme_mod( ctc_setting_id( 'text', $key ), '' );
	if ( '' === $saved || null === $saved ) {
		$defaults = ctc_text_defaults();
		$saved    = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}
	return apply_filters( 'ctc_text', trim( $saved ), $key );
}

/**
 * Repeater rows as an array of associative arrays.
 *
 * @param string $section Section ID.
 * @param string $field   Field ID.
 * @return array
 */
function ctc_rows( $section, $field ) {
	$raw  = ctc_mod( $section, $field );
	$rows = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );
	return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : array();
}

/**
 * Resolve a user-entered link: full URLs, /relative paths, #anchors,
 * mailto: and tel: are all accepted.
 *
 * @param string $url Raw URL.
 * @return string
 */
function ctc_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( '#' === $url[0] ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Replace {year} and {site} placeholders.
 *
 * @param string $text Text.
 * @return string
 */
function ctc_placeholders( $text ) {
	return strtr(
		(string) $text,
		array(
			'{year}' => wp_date( 'Y' ),
			'{site}' => get_bloginfo( 'name' ),
		)
	);
}

/**
 * Font stack and Google family for a typography slot.
 *
 * @param string $slot heading|body.
 * @return array [ stack, google family string ]
 */
function ctc_font( $slot ) {
	$fonts = ctc_font_choices();
	$key   = ctc_mod( 'typography', $slot . '_font' );
	if ( 'custom' === $key ) {
		$name = trim( preg_replace( '/[^A-Za-z0-9 ]/', '', (string) ctc_mod( 'typography', $slot . '_custom' ) ) );
		if ( '' === $name ) {
			return array( $fonts['system'][1], '' );
		}
		return array( '"' . $name . '", system-ui, sans-serif', str_replace( ' ', '+', $name ) . ':wght@400;500;600;700' );
	}
	if ( ! isset( $fonts[ $key ] ) ) {
		$key = 'system';
	}
	return array( $fonts[ $key ][1], $fonts[ $key ][2] );
}

/**
 * Google Fonts stylesheet URL, or '' when only system fonts are used.
 *
 * @return string
 */
function ctc_google_fonts_url() {
	$families = array();
	foreach ( array( 'heading', 'body' ) as $slot ) {
		$font = ctc_font( $slot );
		if ( $font[1] ) {
			$families[ $font[1] ] = 'family=' . $font[1];
		}
	}
	if ( ! $families ) {
		return '';
	}
	return 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap';
}

/**
 * Whether a content type is enabled.
 *
 * @param string $type sermon|event|ministry|staff.
 * @return bool
 */
function ctc_cpt_enabled( $type ) {
	return (bool) ctc_mod( 'cpt_' . $type, 'enabled' );
}

/**
 * Post type key for a theme content type.
 *
 * @param string $type sermon|event|ministry|staff.
 * @return string
 */
function ctc_post_type( $type ) {
	return 'ctc_' . $type;
}

/**
 * Formatted address as HTML (line breaks preserved).
 *
 * @return string
 */
function ctc_address_html() {
	$address = trim( (string) ctc_mod( 'contact', 'address' ) );
	return $address ? nl2br( esc_html( $address ) ) : '';
}

/**
 * Map query string.
 *
 * @return string
 */
function ctc_map_query() {
	$q = trim( (string) ctc_mod( 'contact', 'map_query' ) );
	if ( '' === $q ) {
		$q = trim( preg_replace( '/\s+/', ' ', (string) ctc_mod( 'contact', 'address' ) ) );
	}
	return $q;
}

/**
 * Attachment image HTML helper that tolerates missing IDs.
 *
 * @param int    $id    Attachment ID.
 * @param string $size  Size.
 * @param array  $attr  Attributes.
 * @return string
 */
function ctc_image( $id, $size = 'large', $attr = array() ) {
	$id = absint( $id );
	return $id ? wp_get_attachment_image( $id, $size, false, $attr ) : '';
}

/**
 * Get a post meta value for the theme's prefixed keys.
 *
 * @param string   $key     Meta key without prefix.
 * @param int|null $post_id Post ID.
 * @return string
 */
function ctc_meta( $key, $post_id = null ) {
	return (string) get_post_meta( $post_id ? $post_id : get_the_ID(), '_ctc_' . $key, true );
}

/**
 * Embed content: runs shortcodes and returns markup (already sanitised on save).
 *
 * @param string $code Code.
 * @return string
 */
function ctc_render_embed( $code ) {
	$code = trim( (string) $code );
	if ( '' === $code ) {
		return '';
	}
	return do_shortcode( $code );
}
