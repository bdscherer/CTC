<?php
/**
 * Latest sermons.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

if ( ! ctc_cpt_enabled( 'sermon' ) ) {
	return;
}

$ctc_query = new WP_Query(
	array(
		'post_type'           => ctc_post_type( 'sermon' ),
		'posts_per_page'      => (int) ctc_mod( 'section_sermons', 'count' ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $ctc_query->have_posts() ) {
	return;
}

$ctc_layout = ctc_mod( 'section_sermons', 'layout' );

ctc_section_open( 'sermons' );
ctc_section_header( 'sermons' );

if ( 'featured' === $ctc_layout ) :
	$ctc_query->the_post();
	?>
	<div class="ctc-sermon-feature">
		<div class="ctc-sermon-feature__media">
			<?php
			$ctc_video = ctc_meta( 'sermon_video' );
			$ctc_embed = $ctc_video ? wp_oembed_get( $ctc_video ) : '';
			if ( $ctc_embed ) {
				echo '<div class="ctc-embed">' . $ctc_embed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} elseif ( has_post_thumbnail() ) {
				echo '<a href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( null, 'large' ) . '</a>';
			}
			?>
		</div>
		<div class="ctc-sermon-feature__body">
			<p class="ctc-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			<h3 class="ctc-sermon-feature__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php ctc_sermon_meta(); ?>
			<?php if ( has_excerpt() ) : ?>
				<div class="ctc-prose"><?php the_excerpt(); ?></div>
			<?php endif; ?>
			<?php ctc_sermon_actions(); ?>
		</div>
	</div>
	<?php if ( $ctc_query->have_posts() ) : ?>
		<div class="ctc-grid ctc-cols-<?php echo esc_attr( min( 3, max( 1, $ctc_query->post_count - 1 ) ) ); ?> ctc-sermon-list">
			<?php
			while ( $ctc_query->have_posts() ) :
				$ctc_query->the_post();
				get_template_part( 'template-parts/content/card', 'ctc_sermon' );
			endwhile;
			?>
		</div>
	<?php endif; ?>
<?php else : ?>
	<div class="ctc-grid ctc-cols-3">
		<?php
		while ( $ctc_query->have_posts() ) :
			$ctc_query->the_post();
			get_template_part( 'template-parts/content/card', 'ctc_sermon' );
		endwhile;
		?>
	</div>
	<?php
endif;
wp_reset_postdata();

ctc_section_footer_button( 'sermons', ctc_cpt_archive_url( 'sermon' ) );
ctc_section_close();
