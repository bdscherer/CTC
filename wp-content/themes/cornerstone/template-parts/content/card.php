<?php
/**
 * Generic post card (blog posts, pages in search, etc.).
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ctc-card ctc-card--card is-linked' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="ctc-card__media"><?php the_post_thumbnail( 'ctc-card' ); ?></div>
	<?php endif; ?>
	<div class="ctc-card__body">
		<?php ctc_post_meta(); ?>
		<h3 class="ctc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( has_excerpt() || get_the_content() ) : ?>
			<div class="ctc-card__text"><?php the_excerpt(); ?></div>
		<?php endif; ?>
		<?php if ( ctc_text( 'read_more' ) ) : ?>
			<span class="ctc-card__more" aria-hidden="true"><?php echo esc_html( ctc_text( 'read_more' ) ); ?> <?php echo ctc_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>
	</div>
</article>
