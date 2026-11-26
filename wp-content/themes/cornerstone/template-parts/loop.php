<?php
/**
 * Generic archive loop (grid or list per Customizer).
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_layout = ctc_mod( 'layout', 'blog_layout' );
$ctc_type   = get_post_type();
?>
<div class="ctc-section ctc-space--md">
	<div class="ctc-container">
		<?php if ( have_posts() ) : ?>
			<div class="ctc-grid <?php echo 'list' === $ctc_layout ? 'ctc-cols-1 ctc-grid--list' : 'ctc-cols-3'; ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					$ctc_slug = in_array( get_post_type(), array( 'ctc_sermon', 'ctc_event', 'ctc_ministry', 'ctc_staff' ), true ) ? get_post_type() : null;
					get_template_part( 'template-parts/content/card', $ctc_slug );
				endwhile;
				?>
			</div>
			<?php ctc_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/none' ); ?>
		<?php endif; ?>
	</div>
</div>
