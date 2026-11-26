<?php
/**
 * 404.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();

ctc_page_header( esc_html( ctc_text( 'not_found_title' ) ) );
?>
<div class="ctc-section ctc-space--lg">
	<div class="ctc-container ctc-narrow ctc-align--center">
		<?php if ( ctc_text( 'not_found_text' ) ) : ?>
			<p class="ctc-lead"><?php echo esc_html( ctc_text( 'not_found_text' ) ); ?></p>
		<?php endif; ?>
		<?php get_search_form(); ?>
		<div class="ctc-buttons ctc-align--center">
			<?php ctc_button( ctc_text( 'not_found_button' ), home_url( '/' ) ); ?>
		</div>
	</div>
</div>
<?php
get_footer();
