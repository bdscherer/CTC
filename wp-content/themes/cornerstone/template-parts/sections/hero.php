<?php
/**
 * Hero section.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_title   = ctc_mod( 'section_hero', 'title' );
$ctc_title   = $ctc_title ? $ctc_title : get_bloginfo( 'name' );
$ctc_text    = ctc_mod( 'section_hero', 'text' );
$ctc_text    = $ctc_text ? $ctc_text : get_bloginfo( 'description' );
$ctc_eyebrow = ctc_mod( 'section_hero', 'eyebrow' );
$ctc_image   = absint( ctc_mod( 'section_hero', 'image' ) );
$ctc_video   = ctc_mod( 'section_hero', 'video' );
$ctc_buttons = ctc_rows( 'section_hero', 'buttons' );

if ( ! $ctc_title && ! $ctc_text && ! $ctc_image && ! $ctc_buttons ) {
	return;
}

$ctc_classes = array(
	'ctc-hero',
	'ctc-hero--' . ctc_mod( 'section_hero', 'height' ),
	'ctc-align--' . ctc_mod( 'section_hero', 'align' ),
	( $ctc_image || $ctc_video ) ? 'has-media' : 'no-media',
);
?>
<section class="<?php echo esc_attr( implode( ' ', $ctc_classes ) ); ?>">
	<?php if ( $ctc_image || $ctc_video ) : ?>
		<div class="ctc-hero__media" aria-hidden="true">
			<?php if ( $ctc_video ) : ?>
				<video autoplay muted loop playsinline <?php echo $ctc_image ? 'poster="' . esc_url( wp_get_attachment_image_url( $ctc_image, 'ctc-hero' ) ) . '"' : ''; ?>>
					<source src="<?php echo esc_url( ctc_link( $ctc_video ) ); ?>" type="video/mp4" />
				</video>
			<?php else : ?>
				<?php echo ctc_image( $ctc_image, 'ctc-hero', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="ctc-container ctc-hero__content">
		<?php if ( $ctc_eyebrow ) : ?>
			<p class="ctc-eyebrow"><?php echo esc_html( $ctc_eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( $ctc_title ) : ?>
			<h1 class="ctc-hero__title"><?php echo esc_html( $ctc_title ); ?></h1>
		<?php endif; ?>
		<?php if ( $ctc_text ) : ?>
			<div class="ctc-hero__text"><?php echo wp_kses_post( wpautop( $ctc_text ) ); ?></div>
		<?php endif; ?>
		<?php ctc_buttons( $ctc_buttons, 'ctc-hero__buttons' ); ?>
	</div>
</section>
