<?php
/**
 * Cornerstone block theme bootstrap.
 *
 * Content lives in the database: pages are built from block patterns,
 * header/footer are template parts edited in the Site Editor.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

define( 'CTC_VERSION', '2.0.0' );
define( 'CTC_DIR', get_template_directory() );
define( 'CTC_URI', get_template_directory_uri() );

require CTC_DIR . '/inc/options.php';
require CTC_DIR . '/inc/events.php';
require CTC_DIR . '/inc/blocks.php';

/**
 * Theme supports & editor styles.
 */
function ctc_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'cornerstone', CTC_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'ctc_setup' );

/**
 * Front-end stylesheet (block styles & a few layout refinements).
 */
function ctc_enqueue() {
	wp_enqueue_style( 'cornerstone', CTC_URI . '/assets/css/theme.css', array(), CTC_VERSION );
}
add_action( 'wp_enqueue_scripts', 'ctc_enqueue' );

/**
 * Block style variations. Labels are admin-facing.
 */
function ctc_block_styles() {
	$styles = array(
		'core/button'    => array(
			'light'         => __( 'Light (for dark backgrounds)', 'cornerstone' ),
			'outline-light' => __( 'Outline light (for dark backgrounds)', 'cornerstone' ),
			'amount'        => __( 'Amount chip', 'cornerstone' ),
		),
		'core/paragraph' => array(
			'eyebrow'      => __( 'Label', 'cornerstone' ),
			'eyebrow-rust' => __( 'Label (accent)', 'cornerstone' ),
			'lede'         => __( 'Lede', 'cornerstone' ),
		),
		'core/heading'   => array(
			'display' => __( 'Display', 'cornerstone' ),
		),
		'core/columns'   => array(
			'divided' => __( 'Divided (hairlines between columns)', 'cornerstone' ),
		),
		'core/group'     => array(
			'rule-top'    => __( 'Rule above', 'cornerstone' ),
			'rule-bottom' => __( 'Rule below', 'cornerstone' ),
			'boxed'       => __( 'Boxed (hairline frame)', 'cornerstone' ),
			'row-list'    => __( 'Row list (hairline between rows)', 'cornerstone' ),
		),
		'core/navigation' => array(
			'stacked-right' => __( 'Stacked, right-aligned', 'cornerstone' ),
		),
		'core/navigation-link' => array(
			'button' => __( 'Button', 'cornerstone' ),
		),
		'core/separator' => array(
			'on-dark' => __( 'On dark background', 'cornerstone' ),
		),
		'core/image'     => array(
			'icon' => __( 'Icon (small, no crop)', 'cornerstone' ),
		),
	);
	foreach ( $styles as $block => $variants ) {
		foreach ( $variants as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'ctc_block_styles' );

/**
 * Pattern categories.
 */
function ctc_pattern_categories() {
	register_block_pattern_category( 'cornerstone-sections', array( 'label' => __( 'Cornerstone: Sections', 'cornerstone' ) ) );
	register_block_pattern_category( 'cornerstone-pages', array( 'label' => __( 'Cornerstone: Page layouts', 'cornerstone' ) ) );
}
add_action( 'init', 'ctc_pattern_categories' );

/**
 * Patterns use theme image placeholders only where an image is required;
 * this returns a neutral placeholder image URL bundled with the theme.
 *
 * @return string
 */
function ctc_placeholder_image() {
	return esc_url( CTC_URI . '/assets/images/placeholder.svg' );
}
