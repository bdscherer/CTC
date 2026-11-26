<?php
/**
 * Comments.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ctc-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ctc-comments__title"><?php echo esc_html( ctc_text( 'comments_title' ) ); ?> <span class="ctc-comments__count">(<?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?>)</span></h2>
		<ol class="ctc-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
