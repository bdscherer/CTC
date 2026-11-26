<?php
/**
 * The static front page's own block-editor content.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_page_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
$ctc_page    = $ctc_page_id ? get_post( $ctc_page_id ) : null;
if ( ! $ctc_page || '' === trim( $ctc_page->post_content ) ) {
	return;
}

ctc_section_open( 'content' );
ctc_section_header( 'content' );
echo '<div class="entry-content ctc-prose">';
echo apply_filters( 'the_content', $ctc_page->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals
echo '</div>';
ctc_section_close();
