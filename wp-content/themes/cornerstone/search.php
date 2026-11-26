<?php
/**
 * Search results.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ctc_title = ctc_text( 'search_results_title' );
ctc_page_header( $ctc_title ? sprintf( esc_html( $ctc_title ), esc_html( get_search_query() ) ) : esc_html( get_search_query() ) );

get_template_part( 'template-parts/loop' );

get_footer();
