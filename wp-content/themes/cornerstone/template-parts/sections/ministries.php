<?php
/**
 * Front-page ministries grid.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( ! ctc_cpt_enabled( 'ministry' ) ) {
	return;
}

$ctc_query = new WP_Query(
	array(
		'post_type'      => ctc_post_type( 'ministry' ),
		'posts_per_page' => (int) ctc_mod( 'section_ministries', 'count' ),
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

ctc_section_open( 'ministries' );
ctc_section_header( 'ministries' );
?>
<div class="ctc-grid ctc-cols-<?php echo esc_attr( ctc_mod( 'section_ministries', 'columns' ) ); ?>">
	<?php
	while ( $ctc_query->have_posts() ) :
		$ctc_query->the_post();
		get_template_part( 'template-parts/content/card', 'ctc_ministry' );
	endwhile;
	wp_reset_postdata();
	?>
</div>
<?php
ctc_section_footer_button( 'ministries', ctc_cpt_archive_url( 'ministry' ) );
ctc_section_close();
