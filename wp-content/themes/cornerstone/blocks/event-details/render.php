<?php
/**
 * Event Details block render.
 *
 * @package Cornerstone
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$ctc_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
if ( ! $ctc_id || 'ctc_event' !== get_post_type( $ctc_id ) ) {
	return;
}

$ctc_rows    = array();
$ctc_date    = ctc_event_date( $ctc_id, $attributes['dateFormat'] );
$ctc_time    = get_post_meta( $ctc_id, '_ctc_event_time', true );
$ctc_loc     = get_post_meta( $ctc_id, '_ctc_event_location', true );
$ctc_address = get_post_meta( $ctc_id, '_ctc_event_address', true );
$ctc_link    = get_post_meta( $ctc_id, '_ctc_event_link', true );
$ctc_label   = get_post_meta( $ctc_id, '_ctc_event_link_label', true );

if ( $ctc_date ) {
	$ctc_rows[] = array( $attributes['dateLabel'], esc_html( $ctc_date ) );
}
if ( $ctc_time ) {
	$ctc_rows[] = array( $attributes['timeLabel'], esc_html( $ctc_time ) );
}
if ( $ctc_loc || $ctc_address ) {
	$ctc_val = esc_html( $ctc_loc );
	if ( $ctc_address ) {
		$ctc_val .= ( $ctc_val ? '<br />' : '' ) . '<span class="ctc-details__sub">' . nl2br( esc_html( $ctc_address ) ) . '</span>';
		if ( '' !== trim( (string) $attributes['directionsLabel'] ) ) {
			$ctc_val .= '<br /><a class="ctc-details__sub" href="' . esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( preg_replace( '/\s+/', ' ', $ctc_address ) ) ) . '" target="_blank" rel="noopener">' . esc_html( $attributes['directionsLabel'] ) . '</a>';
		}
	}
	$ctc_rows[] = array( $attributes['locationLabel'], $ctc_val );
}

if ( ! $ctc_rows && ! $ctc_link ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'ctc-details' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $ctc_rows as $ctc_row ) : ?>
		<div class="ctc-details__row">
			<?php if ( '' !== trim( (string) $ctc_row[0] ) ) : ?>
				<span class="ctc-details__label"><?php echo esc_html( $ctc_row[0] ); ?></span>
			<?php endif; ?>
			<span class="ctc-details__value"><?php echo wp_kses_post( $ctc_row[1] ); ?></span>
		</div>
	<?php endforeach; ?>
	<?php if ( $ctc_link && $ctc_label ) : ?>
		<div class="wp-block-buttons ctc-details__cta"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $ctc_link ); ?>"><?php echo esc_html( $ctc_label ); ?></a></div></div>
	<?php endif; ?>
</div>
