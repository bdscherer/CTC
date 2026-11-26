<?php
/**
 * Categories & tags under a post.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( 'post' !== get_post_type() ) {
	return;
}
$ctc_cats = get_the_category_list( ', ' );
$ctc_tags = get_the_tag_list( '', ', ' );
if ( ! $ctc_cats && ! $ctc_tags ) {
	return;
}
?>
<footer class="entry-footer">
	<?php if ( $ctc_cats ) : ?>
		<p><?php echo ctc_text( 'posted_in' ) ? '<strong>' . esc_html( ctc_text( 'posted_in' ) ) . '</strong> ' : ''; ?><?php echo wp_kses_post( $ctc_cats ); ?></p>
	<?php endif; ?>
	<?php if ( $ctc_tags && ! is_wp_error( $ctc_tags ) ) : ?>
		<p><?php echo ctc_text( 'tagged' ) ? '<strong>' . esc_html( ctc_text( 'tagged' ) ) . '</strong> ' : ''; ?><?php echo wp_kses_post( $ctc_tags ); ?></p>
	<?php endif; ?>
</footer>
