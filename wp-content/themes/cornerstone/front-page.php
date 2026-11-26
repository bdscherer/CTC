<?php
/**
 * Front page: renders the sections configured in
 * Customize → Theme: Front Page Sections, in the chosen order.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

ob_start();
ctc_render_front_sections();
$ctc_sections = trim( ob_get_clean() );

if ( $ctc_sections ) {
	echo $ctc_sections; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in section templates.
} elseif ( 'posts' === get_option( 'show_on_front' ) ) {
	// Nothing configured yet and the front page shows posts: fall back to the blog.
	get_template_part( 'template-parts/loop' );
}

get_footer();
