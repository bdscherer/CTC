<?php
/**
 * Generic interface-label defaults.
 *
 * These are *not* content: they are neutral UI words (e.g. "Search", "Menu")
 * used only until a site owner sets their own wording under
 * Customize → Theme Text. All are translatable and filterable via
 * `ctc_text_defaults`, and every one can be replaced or blanked.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Interface label definitions: key => [ admin label, default value, group ].
 *
 * @return array
 */
function ctc_text_definitions() {
	$defs = array(
		// Navigation & accessibility.
		'skip_link'            => array( __( 'Skip-to-content link', 'cornerstone' ), __( 'Skip to content', 'cornerstone' ), 'nav' ),
		'menu_toggle'          => array( __( 'Mobile menu button', 'cornerstone' ), __( 'Menu', 'cornerstone' ), 'nav' ),
		'menu_close'           => array( __( 'Mobile menu close button', 'cornerstone' ), __( 'Close', 'cornerstone' ), 'nav' ),
		'back_to_top'          => array( __( 'Back-to-top link', 'cornerstone' ), __( 'Back to top', 'cornerstone' ), 'nav' ),
		'announcement_dismiss' => array( __( 'Announcement dismiss button (screen readers)', 'cornerstone' ), __( 'Dismiss', 'cornerstone' ), 'nav' ),

		// Search.
		'search_label'         => array( __( 'Search label (screen readers)', 'cornerstone' ), __( 'Search', 'cornerstone' ), 'search' ),
		'search_placeholder'   => array( __( 'Search field placeholder', 'cornerstone' ), __( 'Search…', 'cornerstone' ), 'search' ),
		'search_button'        => array( __( 'Search button', 'cornerstone' ), __( 'Search', 'cornerstone' ), 'search' ),
		/* translators: %s: search query. */
		'search_results_title' => array( __( 'Search results heading (%s = query)', 'cornerstone' ), __( 'Results for “%s”', 'cornerstone' ), 'search' ),
		'no_results_title'     => array( __( 'No results heading', 'cornerstone' ), __( 'Nothing found', 'cornerstone' ), 'search' ),
		'no_results_text'      => array( __( 'No results text', 'cornerstone' ), __( 'Try a different search.', 'cornerstone' ), 'search' ),

		// Posts & archives.
		'read_more'            => array( __( 'Read more link', 'cornerstone' ), __( 'Read more', 'cornerstone' ), 'posts' ),
		'excerpt_more'         => array( __( 'Excerpt ending', 'cornerstone' ), '…', 'posts' ),
		'view_details'         => array( __( 'Card details link', 'cornerstone' ), __( 'Learn more', 'cornerstone' ), 'posts' ),
		'posts_prev'           => array( __( 'Pagination: older', 'cornerstone' ), __( 'Older', 'cornerstone' ), 'posts' ),
		'posts_next'           => array( __( 'Pagination: newer', 'cornerstone' ), __( 'Newer', 'cornerstone' ), 'posts' ),
		'post_prev'            => array( __( 'Single post: previous', 'cornerstone' ), __( 'Previous', 'cornerstone' ), 'posts' ),
		'post_next'            => array( __( 'Single post: next', 'cornerstone' ), __( 'Next', 'cornerstone' ), 'posts' ),
		'by_label'             => array( __( 'Author prefix', 'cornerstone' ), __( 'By', 'cornerstone' ), 'posts' ),
		'posted_in'            => array( __( 'Categories prefix', 'cornerstone' ), __( 'Filed under', 'cornerstone' ), 'posts' ),
		'tagged'               => array( __( 'Tags prefix', 'cornerstone' ), __( 'Tagged', 'cornerstone' ), 'posts' ),
		'comments_title'       => array( __( 'Comments heading', 'cornerstone' ), __( 'Comments', 'cornerstone' ), 'posts' ),

		// Sermons.
		'speaker_label'        => array( __( 'Speaker label', 'cornerstone' ), __( 'Speaker', 'cornerstone' ), 'sermons' ),
		'scripture_label'      => array( __( 'Scripture label', 'cornerstone' ), __( 'Scripture', 'cornerstone' ), 'sermons' ),
		'series_label'         => array( __( 'Series label', 'cornerstone' ), __( 'Series', 'cornerstone' ), 'sermons' ),
		'watch_label'          => array( __( 'Watch button', 'cornerstone' ), __( 'Watch', 'cornerstone' ), 'sermons' ),
		'listen_label'         => array( __( 'Listen button', 'cornerstone' ), __( 'Listen', 'cornerstone' ), 'sermons' ),
		'notes_label'          => array( __( 'Notes / download button', 'cornerstone' ), __( 'Notes', 'cornerstone' ), 'sermons' ),

		// Events.
		'date_label'           => array( __( 'Date label', 'cornerstone' ), __( 'Date', 'cornerstone' ), 'events' ),
		'time_label'           => array( __( 'Time label', 'cornerstone' ), __( 'Time', 'cornerstone' ), 'events' ),
		'location_label'       => array( __( 'Location label', 'cornerstone' ), __( 'Location', 'cornerstone' ), 'events' ),
		'register_label'       => array( __( 'Default registration button', 'cornerstone' ), __( 'Register', 'cornerstone' ), 'events' ),
		'no_events'            => array( __( 'No upcoming events message', 'cornerstone' ), __( 'No upcoming events right now.', 'cornerstone' ), 'events' ),
		'past_events'          => array( __( 'Past events link', 'cornerstone' ), __( 'Past events', 'cornerstone' ), 'events' ),
		'upcoming_events'      => array( __( 'Upcoming events link', 'cornerstone' ), __( 'Upcoming events', 'cornerstone' ), 'events' ),

		// Contact.
		'address_label'        => array( __( 'Address label', 'cornerstone' ), __( 'Address', 'cornerstone' ), 'contact' ),
		'phone_label'          => array( __( 'Phone label', 'cornerstone' ), __( 'Phone', 'cornerstone' ), 'contact' ),
		'email_label'          => array( __( 'Email label', 'cornerstone' ), __( 'Email', 'cornerstone' ), 'contact' ),
		'directions_label'     => array( __( 'Directions link', 'cornerstone' ), __( 'Get directions', 'cornerstone' ), 'contact' ),

		// 404.
		'not_found_title'      => array( __( '404 heading', 'cornerstone' ), __( 'Page not found', 'cornerstone' ), '404' ),
		'not_found_text'       => array( __( '404 text', 'cornerstone' ), __( 'The page you’re looking for doesn’t exist or has moved.', 'cornerstone' ), '404' ),
		'not_found_button'     => array( __( '404 button', 'cornerstone' ), __( 'Go to homepage', 'cornerstone' ), '404' ),
	);

	return apply_filters( 'ctc_text_definitions', $defs );
}

/**
 * Flat key => default map.
 *
 * @return array
 */
function ctc_text_defaults() {
	$out = array();
	foreach ( ctc_text_definitions() as $key => $def ) {
		$out[ $key ] = $def[1];
	}
	return apply_filters( 'ctc_text_defaults', $out );
}
