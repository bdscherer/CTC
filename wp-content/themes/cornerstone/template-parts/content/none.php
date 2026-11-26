<?php
/**
 * No results.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ctc-empty ctc-narrow ctc-align--center">
	<?php if ( ctc_text( 'no_results_title' ) ) : ?>
		<h2><?php echo esc_html( ctc_text( 'no_results_title' ) ); ?></h2>
	<?php endif; ?>
	<?php if ( ctc_text( 'no_results_text' ) ) : ?>
		<p><?php echo esc_html( ctc_text( 'no_results_text' ) ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</div>
