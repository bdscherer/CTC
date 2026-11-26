<?php
/**
 * Cornerstone theme bootstrap.
 *
 * Every piece of visible, site-specific content is stored in the database
 * (Customizer settings, posts, menus, widgets). Templates only read it.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

define( 'CTC_VERSION', '1.0.0' );
define( 'CTC_DIR', get_template_directory() );
define( 'CTC_URI', get_template_directory_uri() );

require CTC_DIR . '/inc/defaults.php';
require CTC_DIR . '/inc/schema.php';
require CTC_DIR . '/inc/helpers.php';
require CTC_DIR . '/inc/sanitize.php';
require CTC_DIR . '/inc/customizer.php';
require CTC_DIR . '/inc/post-types.php';
require CTC_DIR . '/inc/meta-boxes.php';
require CTC_DIR . '/inc/dynamic-css.php';
require CTC_DIR . '/inc/template-tags.php';
require CTC_DIR . '/inc/icons.php';
require CTC_DIR . '/inc/settings-transfer.php';

/**
 * Theme supports, menus and image sizes.
 */
function ctc_setup() {
	load_theme_textdomain( 'cornerstone', CTC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'cornerstone' ),
			'footer'  => __( 'Footer bottom links', 'cornerstone' ),
		)
	);

	add_image_size( 'ctc-card', 720, 480, true );
	add_image_size( 'ctc-portrait', 600, 750, true );
	add_image_size( 'ctc-hero', 2000, 1200, false );
}
add_action( 'after_setup_theme', 'ctc_setup' );

/**
 * Editor colour palette mirrors the Customizer colours so block content
 * always matches the site brand.
 */
function ctc_editor_palette() {
	$palette = array();
	foreach ( ctc_color_settings() as $key => $label ) {
		$palette[] = array(
			'name'  => $label,
			'slug'  => 'ctc-' . str_replace( '_', '-', $key ),
			'color' => ctc_mod( 'colors', $key ),
		);
	}
	add_theme_support( 'editor-color-palette', $palette );
}
add_action( 'after_setup_theme', 'ctc_editor_palette', 20 );

/**
 * Content width for embeds.
 */
function ctc_content_width() {
	$GLOBALS['content_width'] = (int) apply_filters( 'ctc_content_width', 760 );
}
add_action( 'after_setup_theme', 'ctc_content_width', 0 );

/**
 * Widget areas. Footer columns are toggled in the Customizer.
 */
function ctc_widgets_init() {
	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'Footer column %d', 'cornerstone' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
	register_sidebar(
		array(
			'name'          => __( 'Sidebar (blog & pages with sidebar)', 'cornerstone' ),
			'id'            => 'sidebar-1',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ctc_widgets_init' );

/**
 * Front-end assets.
 */
function ctc_enqueue_assets() {
	$fonts_url = ctc_google_fonts_url();
	if ( $fonts_url ) {
		wp_enqueue_style( 'ctc-fonts', $fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	wp_enqueue_style( 'ctc-main', CTC_URI . '/assets/css/main.css', array(), CTC_VERSION );
	wp_add_inline_style( 'ctc-main', ctc_dynamic_css() );

	wp_enqueue_script( 'ctc-main', CTC_URI . '/assets/js/main.js', array(), CTC_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ctc_enqueue_assets' );

/**
 * Editor assets: same fonts and colour variables in the block editor.
 */
function ctc_enqueue_editor_assets() {
	$fonts_url = ctc_google_fonts_url();
	if ( $fonts_url ) {
		wp_enqueue_style( 'ctc-editor-fonts', $fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
	wp_register_style( 'ctc-editor-vars', false, array(), CTC_VERSION );
	wp_enqueue_style( 'ctc-editor-vars' );
	wp_add_inline_style( 'ctc-editor-vars', ctc_dynamic_css( '.editor-styles-wrapper' ) );
}
add_action( 'enqueue_block_editor_assets', 'ctc_enqueue_editor_assets' );

/**
 * Preconnect to Google Fonts when used.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function ctc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && ctc_google_fonts_url() ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ctc_resource_hints', 10, 2 );

/**
 * Body classes driven by settings.
 *
 * @param array $classes Classes.
 * @return array
 */
function ctc_body_classes( $classes ) {
	if ( ctc_mod( 'header', 'sticky' ) ) {
		$classes[] = 'has-sticky-header';
	}
	if ( is_front_page() && ctc_mod( 'header', 'transparent_home' ) && ctc_mod( 'section_hero', 'enabled' ) ) {
		$classes[] = 'has-transparent-header';
	}
	$classes[] = 'header-layout-' . sanitize_html_class( ctc_mod( 'header', 'layout' ) );
	$classes[] = 'button-style-' . sanitize_html_class( ctc_mod( 'layout', 'button_style' ) );
	if ( ctc_mod( 'typography', 'uppercase_headings' ) ) {
		$classes[] = 'has-uppercase-headings';
	}
	return $classes;
}
add_filter( 'body_class', 'ctc_body_classes' );

/**
 * Customisable excerpt length and "more" string.
 */
add_filter(
	'excerpt_length',
	function () {
		return max( 5, (int) ctc_mod( 'layout', 'excerpt_length' ) );
	},
	99
);
add_filter(
	'excerpt_more',
	function () {
		return ctc_text( 'excerpt_more' );
	}
);
