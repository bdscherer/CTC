<?php
/**
 * Latest blog posts.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => (int) ctc_mod( 'section_posts', 'count' ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( ctc_mod( 'section_posts', 'category' ) ) {
	$ctc_args['cat'] = (int) ctc_mod( 'section_posts', 'category' );
}
$ctc_query = new WP_Query( $ctc_args );
if ( ! $ctc_query->have_posts() ) {
	return;
}

$ctc_blog_url = 'page' === get_option( 'show_on_front' ) && get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '';
if ( ctc_mod( 'section_posts', 'category' ) ) {
	$ctc_blog_url = get_category_link( (int) ctc_mod( 'section_posts', 'category' ) );
}

ctc_section_open( 'posts' );
ctc_section_header( 'posts' );
?>
<div class="ctc-grid ctc-cols-3">
	<?php
	while ( $ctc_query->have_posts() ) :
		$ctc_query->the_post();
		get_template_part( 'template-parts/content/card' );
	endwhile;
	wp_reset_postdata();
	?>
</div>
<?php
ctc_section_footer_button( 'posts', $ctc_blog_url );
ctc_section_close();
