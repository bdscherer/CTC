<?php
/**
 * Ministry card.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_url      = ctc_ministry_url();
$ctc_external = (bool) ctc_meta( 'ministry_link' );
$ctc_tagline  = ctc_meta( 'ministry_tagline' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ctc-card ctc-card--overlay is-linked' ); ?>>
	<div class="ctc-card__media<?php echo has_post_thumbnail() ? '' : ' ctc-card__media--empty'; ?>"><?php the_post_thumbnail( 'ctc-card' ); ?></div>
	<div class="ctc-card__body">
		<h3 class="ctc-card__title"><a href="<?php echo esc_url( $ctc_url ); ?>"<?php echo $ctc_external ? ' target="_blank" rel="noopener"' : ''; ?>><?php the_title(); ?></a></h3>
		<?php if ( $ctc_tagline ) : ?>
			<p class="ctc-card__text"><?php echo esc_html( $ctc_tagline ); ?></p>
		<?php elseif ( has_excerpt() ) : ?>
			<div class="ctc-card__text"><?php the_excerpt(); ?></div>
		<?php endif; ?>
	</div>
</article>
