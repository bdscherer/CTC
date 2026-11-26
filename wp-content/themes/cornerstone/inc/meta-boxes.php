<?php
/**
 * Detail fields for the theme's content types.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta field definitions per type.
 *
 * @return array
 */
function ctc_meta_fields() {
	return array(
		'sermon'   => array(
			'sermon_speaker'   => array( 'text', __( 'Speaker', 'cornerstone' ) ),
			'sermon_scripture' => array( 'text', __( 'Scripture / reference', 'cornerstone' ) ),
			'sermon_video'     => array( 'url', __( 'Video URL (YouTube, Vimeo, Facebook…)', 'cornerstone' ) ),
			'sermon_audio'     => array( 'url', __( 'Audio file URL (MP3)', 'cornerstone' ) ),
			'sermon_notes'     => array( 'url', __( 'Notes / handout URL (PDF)', 'cornerstone' ) ),
		),
		'event'    => array(
			'event_start'          => array( 'date', __( 'Start date', 'cornerstone' ) ),
			'event_end'            => array( 'date', __( 'End date (optional)', 'cornerstone' ) ),
			'event_time'           => array( 'text', __( 'Time (free text, e.g. a start–end range)', 'cornerstone' ) ),
			'event_recurrence'     => array( 'text', __( 'Recurrence note (optional, e.g. “every week”)', 'cornerstone' ) ),
			'event_location'       => array( 'text', __( 'Location name', 'cornerstone' ) ),
			'event_address'        => array( 'textarea', __( 'Location address', 'cornerstone' ) ),
			'event_register_url'   => array( 'url', __( 'Registration / info link', 'cornerstone' ) ),
			'event_register_label' => array( 'text', __( 'Registration button text (optional)', 'cornerstone' ) ),
		),
		'ministry' => array(
			'ministry_tagline' => array( 'text', __( 'Short tagline (e.g. ages or meeting time)', 'cornerstone' ) ),
			'ministry_contact' => array( 'text', __( 'Contact name', 'cornerstone' ) ),
			'ministry_email'   => array( 'email', __( 'Contact email', 'cornerstone' ) ),
			'ministry_link'    => array( 'url', __( 'External link (optional — replaces the detail page)', 'cornerstone' ) ),
		),
		'staff'    => array(
			'staff_role'  => array( 'text', __( 'Role / title', 'cornerstone' ) ),
			'staff_email' => array( 'email', __( 'Email', 'cornerstone' ) ),
			'staff_phone' => array( 'text', __( 'Phone', 'cornerstone' ) ),
		),
	);
}

/**
 * Register meta for REST/block editor.
 */
function ctc_register_meta() {
	foreach ( ctc_meta_fields() as $type => $fields ) {
		foreach ( $fields as $key => $def ) {
			register_post_meta(
				ctc_post_type( $type ),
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
	}
}
add_action( 'init', 'ctc_register_meta', 20 );

/**
 * Add meta boxes.
 */
function ctc_add_meta_boxes() {
	foreach ( array_keys( ctc_meta_fields() ) as $type ) {
		add_meta_box(
			'ctc_details_' . $type,
			/* translators: %s: content type singular name. */
			sprintf( __( '%s details', 'cornerstone' ), ctc_cpt_name( $type, true ) ),
			'ctc_render_meta_box',
			ctc_post_type( $type ),
			'normal',
			'high',
			array( 'type' => $type )
		);
	}
}
add_action( 'add_meta_boxes', 'ctc_add_meta_boxes' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Box args.
 */
function ctc_render_meta_box( $post, $box ) {
	$type   = $box['args']['type'];
	$fields = ctc_meta_fields();
	wp_nonce_field( 'ctc_meta_' . $type, 'ctc_meta_nonce' );
	echo '<div class="ctc-meta">';
	foreach ( $fields[ $type ] as $key => $def ) {
		$value = get_post_meta( $post->ID, '_ctc_' . $key, true );
		$id    = 'ctc_' . $key;
		echo '<p><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $def[1] ) . '</strong></label><br />';
		if ( 'textarea' === $def[0] ) {
			echo '<textarea class="widefat" rows="2" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			$input_type = in_array( $def[0], array( 'date', 'email', 'url' ), true ) ? $def[0] : 'text';
			echo '<input class="widefat" type="' . esc_attr( $input_type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '" />';
		}
		echo '</p>';
	}
	echo '</div>';
}

/**
 * Save meta.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function ctc_save_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$type = preg_replace( '/^ctc_/', '', $post->post_type );
	$all  = ctc_meta_fields();
	if ( ! isset( $all[ $type ] ) || ! isset( $_POST['ctc_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ctc_meta_nonce'] ) ), 'ctc_meta_' . $type ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( $all[ $type ] as $key => $def ) {
		$raw = isset( $_POST[ 'ctc_' . $key ] ) ? wp_unslash( $_POST[ 'ctc_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		switch ( $def[0] ) {
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'email':
				$value = sanitize_email( $raw );
				break;
			case 'date':
				$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			default:
				$value = sanitize_text_field( $raw );
		}
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_ctc_' . $key );
		} else {
			update_post_meta( $post_id, '_ctc_' . $key, $value );
		}
	}

	if ( 'event' === $type ) {
		ctc_sync_event_sort( $post_id );
	}
}
add_action( 'save_post', 'ctc_save_meta', 10, 2 );

/**
 * Keep a sortable "end" key for events (end date, else start date) so
 * multi-day events stay "upcoming" until they finish. Also runs for
 * REST/block-editor meta updates.
 *
 * @param int $post_id Post ID.
 */
function ctc_sync_event_sort( $post_id ) {
	$start = get_post_meta( $post_id, '_ctc_event_start', true );
	$end   = get_post_meta( $post_id, '_ctc_event_end', true );
	$sort  = $end && $end >= $start ? $end : $start;
	if ( $sort ) {
		update_post_meta( $post_id, '_ctc_event_end_sort', $sort );
	} else {
		delete_post_meta( $post_id, '_ctc_event_end_sort' );
	}
}
add_action(
	'rest_after_insert_ctc_event',
	function ( $post ) {
		ctc_sync_event_sort( $post->ID );
	}
);

/**
 * Admin list columns for events and staff.
 */
add_filter(
	'manage_ctc_event_posts_columns',
	function ( $cols ) {
		$cols['ctc_event_start'] = __( 'Date', 'cornerstone' );
		return $cols;
	}
);
add_action(
	'manage_ctc_event_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'ctc_event_start' === $col ) {
			echo esc_html( ctc_event_date_string( $post_id ) );
		}
	},
	10,
	2
);
add_filter(
	'manage_ctc_staff_posts_columns',
	function ( $cols ) {
		$cols['ctc_staff_role'] = __( 'Role', 'cornerstone' );
		return $cols;
	}
);
add_action(
	'manage_ctc_staff_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'ctc_staff_role' === $col ) {
			echo esc_html( ctc_meta( 'staff_role', $post_id ) );
		}
	},
	10,
	2
);
