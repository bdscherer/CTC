<?php
/**
 * Call to action banner.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_buttons = ctc_rows( 'section_cta', 'buttons' );
if ( ! ctc_mod( 'section_cta', 'title' ) && ! ctc_mod( 'section_cta', 'intro' ) && ! $ctc_buttons ) {
	return;
}

ctc_section_open( 'cta' );
ctc_section_header( 'cta' );
ctc_buttons( $ctc_buttons, 'ctc-align--' . ctc_mod( 'section_cta', 'align' ) );
ctc_section_close();
