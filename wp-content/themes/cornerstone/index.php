<?php
/**
 * Fallback template: blog index.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_home() && ! is_front_page() ) {
	$ctc_page_id = (int) get_option( 'page_for_posts' );
	ctc_page_header( get_the_title( $ctc_page_id ), get_post_field( 'post_excerpt', $ctc_page_id ), get_post_thumbnail_id( $ctc_page_id ) );
}

get_template_part( 'template-parts/loop' );

get_footer();
