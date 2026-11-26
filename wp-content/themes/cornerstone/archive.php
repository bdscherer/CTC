<?php
/**
 * Archives (categories, tags, dates, authors, series, content types).
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ctc_map = array(
	'ctc_sermon'   => 'sermon',
	'ctc_event'    => 'event',
	'ctc_ministry' => 'ministry',
	'ctc_staff'    => 'staff',
);

if ( is_post_type_archive( array_keys( $ctc_map ) ) ) {
	ctc_cpt_archive_header( $ctc_map[ get_query_var( 'post_type' ) ] );
} elseif ( is_tax( 'ctc_series' ) ) {
	$ctc_term = get_queried_object();
	ctc_page_header( single_term_title( '', false ), term_description(), 0, esc_html( ctc_text( 'series_label' ) ) );
} else {
	ctc_page_header( get_the_archive_title(), get_the_archive_description() );
}

get_template_part( 'template-parts/loop' );

get_footer();
