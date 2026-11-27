<?php
/**
 * Events content type.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Event display names.
 *
 * @param bool $singular Singular?.
 * @return string
 */
function ctc_events_name( $singular = false ) {
	$custom = trim( (string) ctc_option( $singular ? 'events_singular' : 'events_plural' ) );
	if ( $custom ) {
		return $custom;
	}
	return $singular ? __( 'Event', 'cornerstone' ) : __( 'Events', 'cornerstone' );
}

/**
 * Event meta fields: key => [ type, admin label ].
 *
 * @return array
 */
function ctc_event_fields() {
	return array(
		'event_start'      => array( 'date', __( 'Start date', 'cornerstone' ) ),
		'event_end'        => array( 'date', __( 'End date (optional, for multi-day events)', 'cornerstone' ) ),
		'event_time'       => array( 'text', __( 'Time (free text)', 'cornerstone' ) ),
		'event_location'   => array( 'text', __( 'Location', 'cornerstone' ) ),
		'event_address'    => array( 'textarea', __( 'Address (optional)', 'cornerstone' ) ),
		'event_link'       => array( 'url', __( 'Registration / info link (optional)', 'cornerstone' ) ),
		'event_link_label' => array( 'text', __( 'Link button text', 'cornerstone' ) ),
	);
}

/**
 * Register post type and meta.
 */
function ctc_register_events() {
	if ( ! ctc_option( 'events_enabled' ) ) {
		return;
	}
	$plural   = ctc_events_name();
	$singular = ctc_events_name( true );
	$slug     = ctc_option( 'events_slug' );

	register_post_type(
		'ctc_event',
		array(
			'labels'        => array(
				'name'          => $plural,
				'singular_name' => $singular,
				'menu_name'     => $plural,
				'all_items'     => $plural,
				/* translators: %s: singular name. */
				'add_new_item'  => sprintf( __( 'Add %s', 'cornerstone' ), $singular ),
				/* translators: %s: singular name. */
				'edit_item'     => sprintf( __( 'Edit %s', 'cornerstone' ), $singular ),
				/* translators: %s: singular name. */
				'view_item'     => sprintf( __( 'View %s', 'cornerstone' ), $singular ),
				'archives'      => $plural,
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => $slug,
			'rewrite'       => array(
				'slug'       => $slug,
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
		)
	);

	foreach ( array_keys( ctc_event_fields() ) as $key ) {
		register_post_meta(
			'ctc_event',
			'_ctc_' . $key,
			array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	if ( get_option( 'ctc_flush_rewrite' ) ) {
		delete_option( 'ctc_flush_rewrite' );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'ctc_register_events' );

add_action(
	'after_switch_theme',
	function () {
		update_option( 'ctc_flush_rewrite', 1 );
	}
);

/**
 * Meta box.
 */
add_action(
	'add_meta_boxes_ctc_event',
	function () {
		add_meta_box(
			'ctc_event_details',
			/* translators: %s: singular name. */
			sprintf( __( '%s details', 'cornerstone' ), ctc_events_name( true ) ),
			'ctc_event_meta_box',
			'ctc_event',
			'normal',
			'high'
		);
	}
);

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function ctc_event_meta_box( $post ) {
	wp_nonce_field( 'ctc_event_meta', 'ctc_event_nonce' );
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:4px 20px">';
	foreach ( ctc_event_fields() as $key => $def ) {
		$id    = 'ctc_' . $key;
		$value = get_post_meta( $post->ID, '_ctc_' . $key, true );
		echo '<p><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $def[1] ) . '</strong></label><br />';
		if ( 'textarea' === $def[0] ) {
			echo '<textarea class="widefat" rows="2" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="' . esc_attr( $def[0] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '" />';
		}
		echo '</p>';
	}
	echo '</div>';
}

/**
 * Save meta.
 *
 * @param int $post_id Post ID.
 */
function ctc_save_event_meta( $post_id ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST['ctc_event_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ctc_event_nonce'] ) ), 'ctc_event_meta' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( ctc_event_fields() as $key => $def ) {
		$raw = isset( $_POST[ 'ctc_' . $key ] ) ? wp_unslash( $_POST[ 'ctc_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		switch ( $def[0] ) {
			case 'date':
				$val = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
				break;
			case 'url':
				$val = esc_url_raw( $raw );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			default:
				$val = sanitize_text_field( $raw );
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, '_ctc_' . $key );
		} else {
			update_post_meta( $post_id, '_ctc_' . $key, $val );
		}
	}
	ctc_sync_event_sort( $post_id );
}
add_action( 'save_post_ctc_event', 'ctc_save_event_meta' );

/**
 * Sort key: end date (or start date) so multi-day events stay upcoming
 * until they finish.
 *
 * @param int $post_id Post ID.
 */
function ctc_sync_event_sort( $post_id ) {
	$start = get_post_meta( $post_id, '_ctc_event_start', true );
	$end   = get_post_meta( $post_id, '_ctc_event_end', true );
	$sort  = ( $end && $end >= $start ) ? $end : $start;
	if ( $sort ) {
		update_post_meta( $post_id, '_ctc_event_until', $sort );
	} else {
		delete_post_meta( $post_id, '_ctc_event_until' );
	}
}
add_action(
	'rest_after_insert_ctc_event',
	function ( $post ) {
		ctc_sync_event_sort( $post->ID );
	}
);

/**
 * Query args for upcoming (or past) events.
 *
 * @param int  $count Count (-1 for all).
 * @param bool $past  Past events instead.
 * @return array
 */
function ctc_events_query_args( $count, $past = false ) {
	return array(
		'post_type'           => 'ctc_event',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'meta_key'            => '_ctc_event_start', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'             => 'meta_value',
		'order'               => $past ? 'DESC' : 'ASC',
		'ignore_sticky_posts' => true,
		'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => '_ctc_event_until',
				'value'   => wp_date( 'Y-m-d' ),
				'compare' => $past ? '<' : '>=',
				'type'    => 'DATE',
			),
		),
	);
}

/**
 * Main archive: upcoming events by default, ?past=1 for past ones.
 *
 * @param WP_Query $q Query.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_post_type_archive( 'ctc_event' ) ) {
			return;
		}
		$args = ctc_events_query_args( (int) ctc_option( 'events_per_page' ), isset( $_GET['past'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		foreach ( array( 'posts_per_page', 'meta_key', 'orderby', 'order', 'meta_query' ) as $k ) {
			$q->set( $k, $args[ $k ] );
		}
	}
);

/**
 * Format an event's date range.
 *
 * @param int    $post_id Post ID.
 * @param string $format  PHP date format ('' = site setting).
 * @return string
 */
function ctc_event_date( $post_id, $format = '' ) {
	$start = get_post_meta( $post_id, '_ctc_event_start', true );
	if ( ! $start ) {
		return '';
	}
	$format = $format ? $format : get_option( 'date_format' );
	$tz     = wp_timezone();
	$s      = date_create_immutable( $start, $tz );
	$out    = $s ? wp_date( $format, $s->getTimestamp(), $tz ) : $start;
	$end    = get_post_meta( $post_id, '_ctc_event_end', true );
	if ( $end && $end > $start ) {
		$e = date_create_immutable( $end, $tz );
		if ( $e ) {
			$out .= ' – ' . wp_date( $format, $e->getTimestamp(), $tz );
		}
	}
	return $out;
}

/**
 * Admin list column.
 */
add_filter(
	'manage_ctc_event_posts_columns',
	function ( $cols ) {
		$cols['ctc_date'] = __( 'Event date', 'cornerstone' );
		return $cols;
	}
);
add_action(
	'manage_ctc_event_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'ctc_date' === $col ) {
			echo esc_html( ctc_event_date( $post_id ) );
		}
	},
	10,
	2
);
