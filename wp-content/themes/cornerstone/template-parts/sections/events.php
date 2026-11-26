<?php
/**
 * Upcoming events.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( ! ctc_cpt_enabled( 'event' ) ) {
	return;
}

$ctc_query = new WP_Query( ctc_upcoming_events_args( (int) ctc_mod( 'section_events', 'count' ) ) );

if ( ! $ctc_query->have_posts() && ! ctc_mod( 'section_events', 'show_empty' ) ) {
	return;
}

ctc_section_open( 'events' );
ctc_section_header( 'events' );

if ( $ctc_query->have_posts() ) :
	?>
	<div class="ctc-grid ctc-cols-<?php echo esc_attr( min( 3, $ctc_query->post_count ) ); ?>">
		<?php
		while ( $ctc_query->have_posts() ) :
			$ctc_query->the_post();
			get_template_part( 'template-parts/content/card', 'ctc_event' );
		endwhile;
		?>
	</div>
	<?php
else :
	echo '<p class="ctc-empty ctc-align--center">' . esc_html( ctc_text( 'no_events' ) ) . '</p>';
endif;
wp_reset_postdata();

ctc_section_footer_button( 'events', ctc_cpt_archive_url( 'event' ) );
ctc_section_close();
