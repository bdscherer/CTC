<?php
/**
 * Featured video / livestream.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_embed = ctc_render_embed( ctc_mod( 'section_video', 'embed' ) );
if ( ! $ctc_embed && ctc_mod( 'section_video', 'video_url' ) ) {
	$ctc_embed = wp_oembed_get( ctc_mod( 'section_video', 'video_url' ) );
}
if ( ! $ctc_embed ) {
	return;
}

ctc_section_open( 'video' );
ctc_section_header( 'video' );
?>
<div class="ctc-narrow">
	<div class="ctc-embed"><?php echo $ctc_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-entered embed / oEmbed. ?></div>
	<?php if ( ctc_mod( 'section_video', 'content' ) ) : ?>
		<div class="ctc-prose ctc-align--<?php echo esc_attr( ctc_mod( 'section_video', 'align' ) ); ?>"><?php echo wp_kses_post( wpautop( ctc_mod( 'section_video', 'content' ) ) ); ?></div>
	<?php endif; ?>
</div>
<?php
ctc_section_footer_button( 'video' );
ctc_section_close();
