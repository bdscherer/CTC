<?php
/**
 * Staff listing.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();
ctc_cpt_archive_header( 'staff' );
?>
<div class="ctc-section ctc-space--md">
	<div class="ctc-container">
		<?php if ( have_posts() ) : ?>
			<div class="ctc-grid ctc-cols-4">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/card', 'ctc_staff' );
				endwhile;
				?>
			</div>
			<?php ctc_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/none' ); ?>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
