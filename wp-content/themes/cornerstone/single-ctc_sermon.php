<?php
/**
 * Single sermon.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$ctc_series = get_the_terms( get_the_ID(), 'ctc_series' );
	$ctc_eyebrow = ( $ctc_series && ! is_wp_error( $ctc_series ) ) ? $ctc_series[0]->name : get_the_date();
	ctc_page_header( get_the_title(), '', get_post_thumbnail_id(), esc_html( $ctc_eyebrow ) );
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container ctc-narrow">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div id="listen"><?php ctc_sermon_media(); ?></div>
				<div class="ctc-entry-meta">
					<p class="ctc-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<?php ctc_sermon_meta(); ?>
					<?php
					$ctc_notes = ctc_meta( 'sermon_notes' );
					if ( $ctc_notes && ctc_text( 'notes_label' ) ) {
						echo '<div class="ctc-chips"><a class="ctc-chip" href="' . esc_url( $ctc_notes ) . '" target="_blank" rel="noopener">' . ctc_icon( 'file' ) . esc_html( ctc_text( 'notes_label' ) ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
				<div class="entry-content ctc-prose"><?php the_content(); ?></div>
				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="ctc-postnav__label">' . esc_html( ctc_text( 'post_prev' ) ) . '</span><span class="ctc-postnav__title">%title</span>',
						'next_text' => '<span class="ctc-postnav__label">' . esc_html( ctc_text( 'post_next' ) ) . '</span><span class="ctc-postnav__title">%title</span>',
					)
				);
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
		</div>
	</div>
	<?php
endwhile;

get_footer();
