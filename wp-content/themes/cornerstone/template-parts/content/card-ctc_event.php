<?php
/**
 * Event card.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_badge = ctc_event_badge();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ctc-card ctc-card--card ctc-card--event is-linked' ); ?>>
	<div class="ctc-card__media<?php echo has_post_thumbnail() ? '' : ' ctc-card__media--empty'; ?>">
		<?php the_post_thumbnail( 'ctc-card' ); ?>
		<?php if ( $ctc_badge ) : ?>
			<span class="ctc-date-badge" aria-hidden="true"><span class="ctc-date-badge__month"><?php echo esc_html( $ctc_badge[0] ); ?></span><span class="ctc-date-badge__day"><?php echo esc_html( $ctc_badge[1] ); ?></span></span>
		<?php endif; ?>
	</div>
	<div class="ctc-card__body">
		<h3 class="ctc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php ctc_event_meta(); ?>
		<?php if ( has_excerpt() ) : ?>
			<div class="ctc-card__text"><?php the_excerpt(); ?></div>
		<?php endif; ?>
	</div>
</article>
