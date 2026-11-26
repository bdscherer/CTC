<?php
/**
 * Feature cards.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_items = array_filter(
	ctc_rows( 'section_cards', 'items' ),
	function ( $row ) {
		return ! empty( $row['title'] ) || ! empty( $row['text'] ) || ! empty( $row['image'] );
	}
);
if ( ! $ctc_items ) {
	return;
}
$ctc_style = ctc_mod( 'section_cards', 'style' );

ctc_section_open( 'cards' );
ctc_section_header( 'cards' );
?>
<div class="ctc-grid ctc-cols-<?php echo esc_attr( ctc_mod( 'section_cards', 'columns' ) ); ?>">
	<?php
	foreach ( $ctc_items as $ctc_row ) :
		$ctc_url = ! empty( $ctc_row['link_url'] ) ? ctc_link( $ctc_row['link_url'] ) : '';
		?>
		<article class="ctc-card ctc-card--<?php echo esc_attr( $ctc_style ); ?><?php echo $ctc_url ? ' is-linked' : ''; ?>">
			<?php if ( 'plain' !== $ctc_style && ! empty( $ctc_row['image'] ) ) : ?>
				<div class="ctc-card__media"><?php echo ctc_image( $ctc_row['image'], 'ctc-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<div class="ctc-card__body">
				<?php if ( ! empty( $ctc_row['title'] ) ) : ?>
					<h3 class="ctc-card__title">
						<?php if ( $ctc_url ) : ?>
							<a href="<?php echo esc_url( $ctc_url ); ?>"><?php echo esc_html( $ctc_row['title'] ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $ctc_row['title'] ); ?>
						<?php endif; ?>
					</h3>
				<?php endif; ?>
				<?php if ( ! empty( $ctc_row['text'] ) ) : ?>
					<p class="ctc-card__text"><?php echo nl2br( esc_html( $ctc_row['text'] ) ); ?></p>
				<?php endif; ?>
				<?php if ( $ctc_url && ! empty( $ctc_row['link_label'] ) ) : ?>
					<span class="ctc-card__more" aria-hidden="true"><?php echo esc_html( $ctc_row['link_label'] ); ?> <?php echo ctc_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</div>
<?php
ctc_section_close();
