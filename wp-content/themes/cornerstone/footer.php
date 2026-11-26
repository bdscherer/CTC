<?php
/**
 * Site footer.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_cols      = (int) ctc_mod( 'footer', 'widget_columns' );
$ctc_has_wdg   = false;
for ( $ctc_i = 1; $ctc_i <= $ctc_cols; $ctc_i++ ) {
	if ( is_active_sidebar( 'footer-' . $ctc_i ) ) {
		$ctc_has_wdg = true;
	}
}
$ctc_about     = ctc_mod( 'footer', 'about' );
$ctc_copyright = ctc_mod( 'footer', 'copyright' );
$ctc_contact   = '';
if ( ctc_mod( 'footer', 'show_contact' ) ) {
	ob_start();
	ctc_contact_details( false );
	$ctc_contact = trim( ob_get_clean() );
}
?>
</main>

<footer class="site-footer">
	<div class="ctc-container">
		<div class="site-footer__top">
			<?php if ( ctc_mod( 'footer', 'show_branding' ) || $ctc_about || ctc_mod( 'footer', 'show_social' ) ) : ?>
				<div class="site-footer__brand">
					<?php if ( ctc_mod( 'footer', 'show_branding' ) ) : ?>
						<?php if ( has_custom_logo() ) : ?>
							<?php the_custom_logo(); ?>
						<?php else : ?>
							<p class="site-footer__title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $ctc_about ) : ?>
						<div class="site-footer__about"><?php echo wp_kses_post( wpautop( $ctc_about ) ); ?></div>
					<?php endif; ?>
					<?php
					if ( ctc_mod( 'footer', 'show_social' ) ) {
						ctc_social_links( 'ctc-social--footer' );
					}
					?>
				</div>
			<?php endif; ?>

			<?php if ( $ctc_contact ) : ?>
				<div class="site-footer__contact"><?php echo $ctc_contact; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>

		<?php if ( $ctc_has_wdg ) : ?>
			<div class="site-footer__widgets ctc-cols-<?php echo esc_attr( $ctc_cols ); ?>">
				<?php for ( $ctc_i = 1; $ctc_i <= $ctc_cols; $ctc_i++ ) : ?>
					<div class="site-footer__col">
						<?php
						if ( is_active_sidebar( 'footer-' . $ctc_i ) ) {
							dynamic_sidebar( 'footer-' . $ctc_i );
						}
						?>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<div class="site-footer__bottom">
			<?php if ( $ctc_copyright ) : ?>
				<div class="site-footer__copyright"><?php echo wp_kses_post( ctc_placeholders( $ctc_copyright ) ); ?></div>
			<?php endif; ?>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => 'nav',
						'container_attr' => array( 'aria-label' => wp_get_nav_menu_name( 'footer' ) ),
						'menu_class'     => 'site-footer__menu',
						'depth'          => 1,
					)
				);
			}
			?>
			<?php if ( ctc_mod( 'footer', 'show_back_to_top' ) && ctc_text( 'back_to_top' ) ) : ?>
				<a class="site-footer__top-link" href="#site-header"><?php echo esc_html( ctc_text( 'back_to_top' ) ); ?> <?php echo ctc_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
