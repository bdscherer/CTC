<?php
/**
 * Template Name: Full width (no page header)
 * Template Post Type: page, post
 *
 * Content spans the full width; build every part of the page with blocks.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--full' ); ?>>
		<h1 class="screen-reader-text"><?php the_title(); ?></h1>
		<div class="entry-content ctc-prose ctc-prose--full">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
