<?php
/**
 * Front-page staff grid.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( ! ctc_cpt_enabled( 'staff' ) ) {
	return;
}

$ctc_query = new WP_Query(
	array(
		'post_type'      => ctc_post_type( 'staff' ),
		'posts_per_page' => (int) ctc_mod( 'section_staff', 'count' ),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'  => true,
	)
);
if ( ! $ctc_query->have_posts() ) {
	return;
}

ctc_section_open( 'staff' );
ctc_section_header( 'staff' );
?>
<div class="ctc-grid ctc-cols-<?php echo esc_attr( ctc_mod( 'section_staff', 'columns' ) ); ?>">
	<?php
	while ( $ctc_query->have_posts() ) :
		$ctc_query->the_post();
		get_template_part( 'template-parts/content/card', 'ctc_staff' );
	endwhile;
	wp_reset_postdata();
	?>
</div>
<?php
ctc_section_footer_button( 'staff', ctc_cpt_archive_url( 'staff' ) );
ctc_section_close();
