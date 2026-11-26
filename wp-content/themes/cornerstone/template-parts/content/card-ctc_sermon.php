<?php
/**
 * Sermon card.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ctc-card ctc-card--card ctc-card--sermon is-linked' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="ctc-card__media">
			<?php the_post_thumbnail( 'ctc-card' ); ?>
			<?php if ( ctc_meta( 'sermon_video' ) ) : ?>
				<span class="ctc-card__play"><?php echo ctc_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="ctc-card__body">
		<p class="ctc-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<h3 class="ctc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php ctc_sermon_meta(); ?>
	</div>
</article>
