<?php
/**
 * Single event.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	ctc_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '', get_post_thumbnail_id(), esc_html( ctc_event_date_string() ) );
	$ctc_reg_url   = ctc_meta( 'event_register_url' );
	$ctc_reg_label = ctc_meta( 'event_register_label' );
	$ctc_reg_label = $ctc_reg_label ? $ctc_reg_label : ctc_text( 'register_label' );
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container ctc-with-aside">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content ctc-prose"><?php the_content(); ?></div>
			</article>
			<aside class="ctc-aside-card">
				<?php ctc_event_meta( null, true ); ?>
				<?php ctc_button( $ctc_reg_label, $ctc_reg_url, 'primary', 0 === strpos( $ctc_reg_url, 'http' ) && false === strpos( $ctc_reg_url, home_url() ) ); ?>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
