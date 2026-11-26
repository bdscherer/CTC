<?php
/**
 * Staff card.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_role    = ctc_meta( 'staff_role' );
$ctc_has_bio = '' !== trim( get_the_content() );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ctc-person' . ( $ctc_has_bio ? ' is-linked' : '' ) ); ?>>
	<div class="ctc-person__photo<?php echo has_post_thumbnail() ? '' : ' ctc-person__photo--empty'; ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'ctc-portrait' );
		} else {
			echo ctc_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>
	<h3 class="ctc-person__name">
		<?php if ( $ctc_has_bio ) : ?>
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		<?php else : ?>
			<?php the_title(); ?>
		<?php endif; ?>
	</h3>
	<?php if ( $ctc_role ) : ?>
		<p class="ctc-person__role"><?php echo esc_html( $ctc_role ); ?></p>
	<?php endif; ?>
</article>
