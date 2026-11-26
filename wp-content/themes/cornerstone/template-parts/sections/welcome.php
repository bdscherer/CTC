<?php
/**
 * Welcome: text + image.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_content = ctc_mod( 'section_welcome', 'content' );
$ctc_image   = absint( ctc_mod( 'section_welcome', 'image' ) );
$ctc_buttons = ctc_rows( 'section_welcome', 'buttons' );
$ctc_title   = ctc_mod( 'section_welcome', 'title' );
$ctc_eyebrow = ctc_mod( 'section_welcome', 'eyebrow' );

if ( ! $ctc_content && ! $ctc_image && ! $ctc_title ) {
	return;
}

ctc_section_open( 'welcome' );
?>
<div class="ctc-split ctc-split--image-<?php echo esc_attr( ctc_mod( 'section_welcome', 'image_position' ) ); ?><?php echo $ctc_image ? '' : ' ctc-split--no-image'; ?>">
	<div class="ctc-split__text">
		<?php if ( $ctc_eyebrow ) : ?>
			<p class="ctc-eyebrow"><?php echo esc_html( $ctc_eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( $ctc_title ) : ?>
			<h2 class="ctc-section__title"><?php echo esc_html( $ctc_title ); ?></h2>
		<?php endif; ?>
		<?php if ( ctc_mod( 'section_welcome', 'intro' ) ) : ?>
			<div class="ctc-lead"><?php echo wp_kses_post( wpautop( ctc_mod( 'section_welcome', 'intro' ) ) ); ?></div>
		<?php endif; ?>
		<?php if ( $ctc_content ) : ?>
			<div class="ctc-prose"><?php echo wp_kses_post( wpautop( $ctc_content ) ); ?></div>
		<?php endif; ?>
		<?php ctc_buttons( $ctc_buttons ); ?>
	</div>
	<?php if ( $ctc_image ) : ?>
		<div class="ctc-split__media"><?php echo ctc_image( $ctc_image, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php endif; ?>
</div>
<?php
ctc_section_close();
