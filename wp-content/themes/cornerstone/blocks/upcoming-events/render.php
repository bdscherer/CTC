<?php
/**
 * Upcoming Events block render.
 *
 * @package Cornerstone
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

if ( ! post_type_exists( 'ctc_event' ) ) {
	return;
}

$ctc_layout = 'facts' === $attributes['layout'] ? 'facts' : 'list';
$ctc_count  = max( 1, min( 50, (int) $attributes['count'] ) );
$ctc_format = $attributes['dateFormat'] ? $attributes['dateFormat'] : get_option( 'date_format' );
$ctc_query  = new WP_Query( ctc_events_query_args( $ctc_count, ! empty( $attributes['past'] ) ) );

$ctc_wrapper = get_block_wrapper_attributes( array( 'class' => 'ctc-events ctc-events--' . $ctc_layout ) );

if ( ! $ctc_query->have_posts() ) {
	if ( '' !== trim( (string) $attributes['emptyText'] ) ) {
		echo '<div ' . $ctc_wrapper . '><p class="ctc-events__empty">' . esc_html( $attributes['emptyText'] ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	return;
}

echo '<div ' . $ctc_wrapper . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
while ( $ctc_query->have_posts() ) {
	$ctc_query->the_post();
	$ctc_id       = get_the_ID();
	$ctc_date     = ctc_event_date( $ctc_id, $ctc_format );
	$ctc_time     = get_post_meta( $ctc_id, '_ctc_event_time', true );
	$ctc_location = get_post_meta( $ctc_id, '_ctc_event_location', true );
	$ctc_link     = get_permalink();

	if ( 'facts' === $ctc_layout ) {
		printf(
			'<a class="ctc-events__fact" href="%1$s"><span class="ctc-events__label">%2$s</span><span class="ctc-events__value">%3$s</span></a>',
			esc_url( $ctc_link ),
			esc_html( get_the_title() ),
			esc_html( $ctc_date )
		);
		continue;
	}

	echo '<a class="ctc-events__row" href="' . esc_url( $ctc_link ) . '">';
	echo '<span class="ctc-events__date">' . esc_html( $ctc_date ) . '</span>';
	echo '<span class="ctc-events__main"><span class="ctc-events__title">' . esc_html( get_the_title() ) . '</span>';
	if ( $attributes['showLocation'] && $ctc_location ) {
		echo '<span class="ctc-events__where">' . esc_html( $ctc_location ) . '</span>';
	}
	echo '</span>';
	echo '<span class="ctc-events__time">' . ( $attributes['showTime'] && $ctc_time ? esc_html( $ctc_time ) : '' ) . '</span>';
	echo '</a>';
}
wp_reset_postdata();
echo '</div>';
