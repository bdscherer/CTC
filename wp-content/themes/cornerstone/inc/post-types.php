<?php
/**
 * Content types: sermons (+ series), events, ministries, staff.
 *
 * Names and URL slugs are editable in Customize → Theme: Content Types,
 * and each type can be switched off.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Generic fallback names (only used until set in the Customizer).
 *
 * @return array type => [ plural, singular, dashicon ]
 */
function ctc_cpt_defaults() {
	return array(
		'sermon'   => array( __( 'Sermons', 'cornerstone' ), __( 'Sermon', 'cornerstone' ), 'dashicons-microphone' ),
		'event'    => array( __( 'Events', 'cornerstone' ), __( 'Event', 'cornerstone' ), 'dashicons-calendar-alt' ),
		'ministry' => array( __( 'Ministries', 'cornerstone' ), __( 'Ministry', 'cornerstone' ), 'dashicons-groups' ),
		'staff'    => array( __( 'Staff', 'cornerstone' ), __( 'Staff Member', 'cornerstone' ), 'dashicons-id' ),
	);
}

/**
 * Display name for a content type.
 *
 * @param string $type     Type.
 * @param bool   $singular Singular?.
 * @return string
 */
function ctc_cpt_name( $type, $singular = false ) {
	$custom = trim( (string) ctc_mod( 'cpt_' . $type, $singular ? 'singular' : 'plural' ) );
	if ( $custom ) {
		return $custom;
	}
	$defaults = ctc_cpt_defaults();
	return $defaults[ $type ][ $singular ? 1 : 0 ];
}

/**
 * Register post types and taxonomy.
 */
function ctc_register_content_types() {
	$supports = array(
		'sermon'   => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments', 'revisions', 'custom-fields' ),
		'event'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
		'ministry' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes', 'custom-fields' ),
		'staff'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes', 'custom-fields' ),
	);

	foreach ( ctc_cpt_defaults() as $type => $def ) {
		if ( ! ctc_cpt_enabled( $type ) ) {
			continue;
		}
		$plural   = ctc_cpt_name( $type );
		$singular = ctc_cpt_name( $type, true );
		$slug     = ctc_mod( 'cpt_' . $type, 'slug' );

		register_post_type(
			ctc_post_type( $type ),
			array(
				'labels'       => array(
					'name'               => $plural,
					'singular_name'      => $singular,
					'menu_name'          => $plural,
					'all_items'          => $plural,
					/* translators: %s: singular content type name. */
					'add_new_item'       => sprintf( __( 'Add %s', 'cornerstone' ), $singular ),
					/* translators: %s: singular content type name. */
					'edit_item'          => sprintf( __( 'Edit %s', 'cornerstone' ), $singular ),
					/* translators: %s: singular content type name. */
					'new_item'           => sprintf( __( 'New %s', 'cornerstone' ), $singular ),
					/* translators: %s: singular content type name. */
					'view_item'          => sprintf( __( 'View %s', 'cornerstone' ), $singular ),
					/* translators: %s: plural content type name. */
					'search_items'       => sprintf( __( 'Search %s', 'cornerstone' ), $plural ),
					'not_found'          => __( 'Nothing found.', 'cornerstone' ),
					'not_found_in_trash' => __( 'Nothing found in Trash.', 'cornerstone' ),
					'archives'           => $plural,
				),
				'public'       => true,
				'show_in_rest' => true,
				'has_archive'  => $slug ? $slug : true,
				'rewrite'      => array(
					'slug'       => $slug ? $slug : $type,
					'with_front' => false,
				),
				'menu_icon'    => $def[2],
				'menu_position' => 21,
				'supports'     => $supports[ $type ],
				'hierarchical' => false,
			)
		);
	}

	if ( ctc_cpt_enabled( 'sermon' ) ) {
		$s_plural   = trim( (string) ctc_mod( 'cpt_sermon', 'series_plural' ) );
		$s_singular = trim( (string) ctc_mod( 'cpt_sermon', 'series_singular' ) );
		$s_plural   = $s_plural ? $s_plural : __( 'Series', 'cornerstone' );
		$s_singular = $s_singular ? $s_singular : __( 'Series', 'cornerstone' );

		register_taxonomy(
			'ctc_series',
			ctc_post_type( 'sermon' ),
			array(
				'labels'            => array(
					'name'          => $s_plural,
					'singular_name' => $s_singular,
					'menu_name'     => $s_plural,
					/* translators: %s: taxonomy singular name. */
					'add_new_item'  => sprintf( __( 'Add %s', 'cornerstone' ), $s_singular ),
					/* translators: %s: taxonomy singular name. */
					'edit_item'     => sprintf( __( 'Edit %s', 'cornerstone' ), $s_singular ),
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => ctc_mod( 'cpt_sermon', 'series_slug' ) ? ctc_mod( 'cpt_sermon', 'series_slug' ) : 'series',
					'with_front' => false,
				),
			)
		);
	}

	if ( get_option( 'ctc_flush_rewrite' ) ) {
		delete_option( 'ctc_flush_rewrite' );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'ctc_register_content_types' );

/**
 * Flush on theme activation.
 */
function ctc_activation_flush() {
	update_option( 'ctc_flush_rewrite', 1 );
}
add_action( 'after_switch_theme', 'ctc_activation_flush' );

/**
 * Archive queries: per-page counts, ordering, upcoming events.
 *
 * @param WP_Query $query Query.
 */
function ctc_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	foreach ( array( 'sermon', 'event', 'ministry', 'staff' ) as $type ) {
		if ( $query->is_post_type_archive( ctc_post_type( $type ) ) || ( 'sermon' === $type && $query->is_tax( 'ctc_series' ) ) ) {
			$query->set( 'posts_per_page', (int) ctc_mod( 'cpt_' . $type, 'per_page' ) );

			if ( in_array( $type, array( 'ministry', 'staff' ), true ) ) {
				$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
			}

			if ( 'event' === $type ) {
				$past = isset( $_GET['past'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$query->set( 'meta_key', '_ctc_event_start' );
				$query->set( 'orderby', 'meta_value' );
				$query->set( 'order', $past ? 'DESC' : 'ASC' );
				$query->set(
					'meta_query',
					array(
						array(
							'key'     => '_ctc_event_end_sort',
							'value'   => wp_date( 'Y-m-d' ),
							'compare' => $past ? '<' : '>=',
							'type'    => 'DATE',
						),
					)
				);
			}
		}
	}
}
add_action( 'pre_get_posts', 'ctc_pre_get_posts' );

/**
 * Query args for upcoming events.
 *
 * @param int $count Count.
 * @return array
 */
function ctc_upcoming_events_args( $count ) {
	return array(
		'post_type'           => ctc_post_type( 'event' ),
		'posts_per_page'      => $count,
		'meta_key'            => '_ctc_event_start', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'             => 'meta_value',
		'order'               => 'ASC',
		'ignore_sticky_posts' => true,
		'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => '_ctc_event_end_sort',
				'value'   => wp_date( 'Y-m-d' ),
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	);
}
