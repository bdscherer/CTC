<?php
/**
 * Gathering / service times.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_items = array_filter(
	ctc_rows( 'section_times', 'items' ),
	function ( $row ) {
		return ! empty( $row['heading'] ) || ! empty( $row['time'] );
	}
);
$ctc_note    = ctc_mod( 'section_times', 'note' );
$ctc_address = ctc_mod( 'section_times', 'show_address' ) ? ctc_address_html() : '';

if ( ! $ctc_items && ! $ctc_note && ! ctc_mod( 'section_times', 'title' ) ) {
	return;
}

ctc_section_open( 'times' );
ctc_section_header( 'times' );
?>
<?php if ( $ctc_items ) : ?>
	<ul class="ctc-times ctc-times--<?php echo esc_attr( min( 4, count( $ctc_items ) ) ); ?>">
		<?php foreach ( $ctc_items as $ctc_row ) : ?>
			<li class="ctc-times__item">
				<?php if ( ! empty( $ctc_row['heading'] ) ) : ?>
					<h3 class="ctc-times__heading"><?php echo esc_html( $ctc_row['heading'] ); ?></h3>
				<?php endif; ?>
				<?php if ( ! empty( $ctc_row['time'] ) ) : ?>
					<p class="ctc-times__time"><?php echo esc_html( $ctc_row['time'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $ctc_row['detail'] ) ) : ?>
					<p class="ctc-times__detail"><?php echo nl2br( esc_html( $ctc_row['detail'] ) ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
<?php if ( $ctc_address || $ctc_note ) : ?>
	<div class="ctc-times__footer">
		<?php if ( $ctc_address ) : ?>
			<p class="ctc-times__address"><?php echo ctc_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo $ctc_address; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></p>
		<?php endif; ?>
		<?php if ( $ctc_note ) : ?>
			<div class="ctc-times__note"><?php echo wp_kses_post( wpautop( $ctc_note ) ); ?></div>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php
ctc_section_footer_button( 'times' );
ctc_section_close();
