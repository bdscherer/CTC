<?php
/**
 * Contact & map.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

ob_start();
if ( ctc_mod( 'section_contact', 'show_details' ) ) {
	ctc_contact_details();
}
$ctc_details = trim( ob_get_clean() );

$ctc_form = ctc_render_embed( ctc_mod( 'section_contact', 'form' ) );

ob_start();
if ( ctc_mod( 'section_contact', 'show_map' ) ) {
	ctc_map_embed( (int) ctc_mod( 'section_contact', 'map_zoom' ) );
}
$ctc_map = trim( ob_get_clean() );

if ( ! $ctc_details && ! $ctc_form && ! $ctc_map ) {
	return;
}

ctc_section_open( 'contact' );
ctc_section_header( 'contact' );
?>
<div class="ctc-contact-layout<?php echo ( $ctc_details || $ctc_form ) && $ctc_map ? ' has-map' : ''; ?>">
	<?php if ( $ctc_details || $ctc_form ) : ?>
		<div class="ctc-contact-layout__info">
			<?php echo $ctc_details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $ctc_form ) : ?>
				<div class="ctc-contact-layout__form"><?php echo $ctc_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-entered. ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php echo $ctc_map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php
ctc_section_close();
