<?php
/**
 * Giving.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_content = ctc_mod( 'section_give', 'content' );
$ctc_buttons = ctc_rows( 'section_give', 'buttons' );
$ctc_embed   = ctc_render_embed( ctc_mod( 'section_give', 'embed' ) );
$ctc_image   = absint( ctc_mod( 'section_give', 'image' ) );

if ( ! $ctc_content && ! $ctc_buttons && ! $ctc_embed && ! ctc_mod( 'section_give', 'title' ) ) {
	return;
}

ctc_section_open( 'give' );
$ctc_has_side = $ctc_image || $ctc_embed;
?>
<div class="ctc-split ctc-split--image-right<?php echo $ctc_has_side ? '' : ' ctc-split--no-image'; ?>">
	<div class="ctc-split__text">
		<?php if ( ctc_mod( 'section_give', 'eyebrow' ) ) : ?>
			<p class="ctc-eyebrow"><?php echo esc_html( ctc_mod( 'section_give', 'eyebrow' ) ); ?></p>
		<?php endif; ?>
		<?php if ( ctc_mod( 'section_give', 'title' ) ) : ?>
			<h2 class="ctc-section__title"><?php echo esc_html( ctc_mod( 'section_give', 'title' ) ); ?></h2>
		<?php endif; ?>
		<?php if ( ctc_mod( 'section_give', 'intro' ) ) : ?>
			<div class="ctc-lead"><?php echo wp_kses_post( wpautop( ctc_mod( 'section_give', 'intro' ) ) ); ?></div>
		<?php endif; ?>
		<?php if ( $ctc_content ) : ?>
			<div class="ctc-prose"><?php echo wp_kses_post( wpautop( $ctc_content ) ); ?></div>
		<?php endif; ?>
		<?php ctc_buttons( $ctc_buttons ); ?>
	</div>
	<?php if ( $ctc_embed ) : ?>
		<div class="ctc-split__media ctc-split__embed"><?php echo $ctc_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-entered. ?></div>
	<?php elseif ( $ctc_image ) : ?>
		<div class="ctc-split__media"><?php echo ctc_image( $ctc_image, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php endif; ?>
</div>
<?php
ctc_section_close();
