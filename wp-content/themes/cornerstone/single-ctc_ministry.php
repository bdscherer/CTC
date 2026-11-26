<?php
/**
 * Single ministry.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$ctc_tagline = ctc_meta( 'ministry_tagline' );
	$ctc_contact = ctc_meta( 'ministry_contact' );
	$ctc_email   = ctc_meta( 'ministry_email' );
	$ctc_link    = ctc_meta( 'ministry_link' );
	ctc_page_header( get_the_title(), $ctc_tagline ? esc_html( $ctc_tagline ) : '', get_post_thumbnail_id() );
	$ctc_has_aside = $ctc_contact || $ctc_email || $ctc_link;
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container<?php echo $ctc_has_aside ? ' ctc-with-aside' : ''; ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content ctc-prose"><?php the_content(); ?></div>
			</article>
			<?php if ( $ctc_has_aside ) : ?>
				<aside class="ctc-aside-card">
					<ul class="ctc-detail-list">
						<?php if ( $ctc_contact ) : ?>
							<li><?php echo ctc_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $ctc_contact ); ?></span></li>
						<?php endif; ?>
						<?php if ( $ctc_email ) : ?>
							<li><?php echo ctc_icon( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( 'mailto:' . antispambot( $ctc_email ) ); ?>"><?php echo esc_html( antispambot( $ctc_email ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $ctc_link ) : ?>
							<li><?php echo ctc_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( $ctc_link ); ?>" target="_blank" rel="noopener"><?php echo esc_html( wp_parse_url( $ctc_link, PHP_URL_HOST ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				</aside>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
