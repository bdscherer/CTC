<?php
/**
 * Events listing (upcoming by default, ?past for past events).
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

get_header();
ctc_cpt_archive_header( 'event' );

$ctc_past = isset( $_GET['past'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ctc_base = get_post_type_archive_link( 'ctc_event' );
?>
<div class="ctc-section ctc-space--md">
	<div class="ctc-container">
		<nav class="ctc-tabs">
			<?php if ( ctc_text( 'upcoming_events' ) ) : ?>
				<a href="<?php echo esc_url( $ctc_base ); ?>"<?php echo $ctc_past ? '' : ' aria-current="page"'; ?>><?php echo esc_html( ctc_text( 'upcoming_events' ) ); ?></a>
			<?php endif; ?>
			<?php if ( ctc_text( 'past_events' ) ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'past', '1', $ctc_base ) ); ?>"<?php echo $ctc_past ? ' aria-current="page"' : ''; ?>><?php echo esc_html( ctc_text( 'past_events' ) ); ?></a>
			<?php endif; ?>
		</nav>

		<?php if ( have_posts() ) : ?>
			<div class="ctc-grid ctc-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/card', 'ctc_event' );
				endwhile;
				?>
			</div>
			<?php ctc_pagination(); ?>
		<?php else : ?>
			<p class="ctc-empty ctc-align--center"><?php echo esc_html( ctc_text( 'no_events' ) ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
