<?php
/**
 * Single post.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ctc_sidebar = ctc_mod( 'layout', 'blog_sidebar' ) && 'post' === get_post_type() && is_active_sidebar( 'sidebar-1' );

while ( have_posts() ) :
	the_post();
	ob_start();
	ctc_post_meta();
	$ctc_meta = ob_get_clean();
	ctc_page_header( get_the_title(), '', get_post_thumbnail_id(), wp_strip_all_tags( $ctc_meta ) );
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container<?php echo $ctc_sidebar ? ' ctc-with-sidebar' : ''; ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content ctc-prose">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<?php get_template_part( 'template-parts/content/entry-footer' ); ?>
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
			<?php if ( $ctc_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
