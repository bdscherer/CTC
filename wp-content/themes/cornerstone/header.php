<?php
/**
 * Site header.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( ctc_text( 'skip_link' ) ) : ?>
	<a class="skip-link screen-reader-text" href="#content"><?php echo esc_html( ctc_text( 'skip_link' ) ); ?></a>
<?php endif; ?>

<?php get_template_part( 'template-parts/announcement' ); ?>

<header class="site-header" id="site-header">
	<div class="ctc-container site-header__inner">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			if ( ctc_mod( 'header', 'show_title' ) || ! has_custom_logo() ) :
				?>
				<div class="site-branding__text">
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php if ( ctc_mod( 'header', 'show_tagline' ) && get_bloginfo( 'description' ) ) : ?>
						<p class="site-tagline"><?php bloginfo( 'description' ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" aria-controls="site-navigation" aria-expanded="false">
			<?php echo ctc_icon( 'menu', 'menu-toggle__open' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo ctc_icon( 'close', 'menu-toggle__close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="menu-toggle__label" data-open="<?php echo esc_attr( ctc_text( 'menu_toggle' ) ); ?>" data-close="<?php echo esc_attr( ctc_text( 'menu_close' ) ); ?>"><?php echo esc_html( ctc_text( 'menu_toggle' ) ); ?></span>
		</button>

		<nav id="site-navigation" class="site-nav"<?php echo wp_get_nav_menu_name( 'primary' ) ? ' aria-label="' . esc_attr( wp_get_nav_menu_name( 'primary' ) ) . '"' : ''; ?>>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__menu',
						'depth'          => 3,
					)
				);
			}
			?>
			<div class="site-nav__extras">
				<?php if ( ctc_mod( 'header', 'show_search' ) ) : ?>
					<div class="site-nav__search"><?php get_search_form(); ?></div>
				<?php endif; ?>
				<?php
				if ( ctc_mod( 'social', 'show_header' ) ) {
					ctc_social_links( 'ctc-social--header' );
				}
				ctc_button( ctc_mod( 'header', 'cta_label' ), ctc_mod( 'header', 'cta_url' ), 'accent', ctc_mod( 'header', 'cta_new_tab' ) );
				?>
			</div>
		</nav>
	</div>
</header>

<main id="content" class="site-main" tabindex="-1">
