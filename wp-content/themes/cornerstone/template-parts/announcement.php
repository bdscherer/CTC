<?php
/**
 * Announcement bar.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_text  = ctc_mod( 'announcement', 'text' );
$ctc_label = ctc_mod( 'announcement', 'link_label' );
$ctc_url   = ctc_mod( 'announcement', 'link_url' );

if ( ! ctc_mod( 'announcement', 'enabled' ) || ( ! $ctc_text && ! $ctc_label ) ) {
	return;
}

// Hash of the content so a changed message re-appears for visitors who dismissed an old one.
$ctc_hash = substr( md5( $ctc_text . $ctc_label . $ctc_url ), 0, 8 );
?>
<div class="ctc-announcement ctc-bg--<?php echo esc_attr( ctc_mod( 'announcement', 'style' ) ); ?>" data-id="<?php echo esc_attr( $ctc_hash ); ?>">
	<div class="ctc-container ctc-announcement__inner">
		<div class="ctc-announcement__text">
			<?php echo wp_kses_post( $ctc_text ); ?>
			<?php if ( $ctc_label && $ctc_url ) : ?>
				<a href="<?php echo esc_url( ctc_link( $ctc_url ) ); ?>"><?php echo esc_html( $ctc_label ); ?> <?php echo ctc_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
		<?php if ( ctc_mod( 'announcement', 'dismissible' ) ) : ?>
			<button type="button" class="ctc-announcement__close">
				<?php echo ctc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php echo esc_html( ctc_text( 'announcement_dismiss' ) ); ?></span>
			</button>
		<?php endif; ?>
	</div>
</div>
