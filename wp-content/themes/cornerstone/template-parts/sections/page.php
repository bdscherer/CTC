<?php
/**
 * Embedded page section (page_1, page_2, page_3).
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_key  = isset( $args['key'] ) ? $args['key'] : 'page_1';
$ctc_page_id = (int) ctc_mod( 'section_' . $ctc_key, 'page' );
$ctc_page    = $ctc_page_id ? get_post( $ctc_page_id ) : null;
if ( ! $ctc_page || 'publish' !== $ctc_page->post_status || '' === trim( $ctc_page->post_content ) ) {
	return;
}

ctc_section_open( $ctc_key, 'ctc-section--page' );
ctc_section_header( $ctc_key );
echo '<div class="entry-content ctc-prose">';
echo apply_filters( 'the_content', $ctc_page->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals
echo '</div>';
ctc_section_close();
