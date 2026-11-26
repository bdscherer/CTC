<?php
/**
 * Single staff member.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$ctc_role  = ctc_meta( 'staff_role' );
	$ctc_email = ctc_meta( 'staff_email' );
	$ctc_phone = ctc_meta( 'staff_phone' );
	ctc_page_header( get_the_title(), '', 0, esc_html( $ctc_role ) );
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container ctc-profile">
			<div class="ctc-profile__aside">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="ctc-person__photo"><?php the_post_thumbnail( 'ctc-portrait' ); ?></div>
				<?php endif; ?>
				<?php if ( $ctc_email || $ctc_phone ) : ?>
					<ul class="ctc-detail-list">
						<?php if ( $ctc_email ) : ?>
							<li><?php echo ctc_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( 'mailto:' . antispambot( $ctc_email ) ); ?>"><?php echo esc_html( antispambot( $ctc_email ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $ctc_phone ) : ?>
							<li><?php echo ctc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $ctc_phone ) ); ?>"><?php echo esc_html( $ctc_phone ); ?></a></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content ctc-prose"><?php the_content(); ?></div>
			</article>
		</div>
	</div>
	<?php
endwhile;

get_footer();
