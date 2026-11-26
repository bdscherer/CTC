<?php
/**
 * Page.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	ctc_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '', get_post_thumbnail_id() );
	?>
	<div class="ctc-section ctc-space--md">
		<div class="ctc-container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content ctc-prose">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
