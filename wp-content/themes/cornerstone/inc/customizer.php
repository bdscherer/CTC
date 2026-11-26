<?php
/**
 * Customizer registration, built from the schema.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom controls, panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ctc_customize_register( $wp_customize ) {
	require_once CTC_DIR . '/inc/customizer-controls.php';

	// Live-update core title/tagline.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => function () {
					return get_bloginfo( 'name', 'display' );
				},
			)
		);
	}

	foreach ( ctc_schema() as $panel_id => $panel ) {
		$wp_customize->add_panel(
			$panel_id,
			array(
				'title'       => $panel['title'],
				'description' => isset( $panel['description'] ) ? $panel['description'] : '',
				'priority'    => isset( $panel['priority'] ) ? $panel['priority'] : 30,
			)
		);

		$priority = 0;
		foreach ( $panel['sections'] as $section_id => $section ) {
			$wp_customize->add_section(
				'ctc_' . $section_id,
				array(
					'title'       => $section['title'],
					'description' => isset( $section['description'] ) ? $section['description'] : '',
					'panel'       => $panel_id,
					'priority'    => $priority += 5,
				)
			);

			$field_priority = 0;
			foreach ( $section['fields'] as $field_id => $def ) {
				ctc_customize_add_field( $wp_customize, $section_id, $field_id, $def, $field_priority += 5 );
			}
		}
	}
}
add_action( 'customize_register', 'ctc_customize_register' );

/**
 * Register a single setting + control.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 * @param string               $section_id   Section.
 * @param string               $field_id     Field.
 * @param array                $def          Definition.
 * @param int                  $priority     Priority.
 */
function ctc_customize_add_field( $wp_customize, $section_id, $field_id, $def, $priority ) {
	$id      = ctc_setting_id( $section_id, $field_id );
	$default = 'text' === $section_id ? '' : ctc_default( $section_id, $field_id );

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'transport'         => 'refresh',
			'sanitize_callback' => function ( $value ) use ( $def ) {
				return ctc_sanitize_value( $value, $def );
			},
		)
	);

	$args = array(
		'label'       => $def['label'],
		'description' => isset( $def['description'] ) ? $def['description'] : '',
		'section'     => 'ctc_' . $section_id,
		'settings'    => $id,
		'priority'    => $priority,
	);

	switch ( $def['type'] ) {
		case 'color':
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
			break;

		case 'image':
			$args['mime_type'] = 'image';
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, $args ) );
			break;

		case 'repeater':
			$args['fields'] = $def['fields'];
			$args['max']    = isset( $def['max'] ) ? (int) $def['max'] : 0;
			$wp_customize->add_control( new CTC_Repeater_Control( $wp_customize, $id, $args ) );
			break;

		case 'sortable':
			$args['choices'] = $def['choices'];
			$wp_customize->add_control( new CTC_Sortable_Control( $wp_customize, $id, $args ) );
			break;

		case 'select':
			$args['type']    = 'select';
			$args['choices'] = $def['choices'];
			$wp_customize->add_control( $id, $args );
			break;

		case 'checkbox':
			$args['type'] = 'checkbox';
			$wp_customize->add_control( $id, $args );
			break;

		case 'number':
			$args['type']        = 'number';
			$args['input_attrs'] = array_filter(
				array(
					'min'  => isset( $def['min'] ) ? $def['min'] : null,
					'max'  => isset( $def['max'] ) ? $def['max'] : null,
					'step' => isset( $def['step'] ) ? $def['step'] : 1,
				),
				function ( $v ) {
					return null !== $v;
				}
			);
			$wp_customize->add_control( $id, $args );
			break;

		case 'page':
			$args['type'] = 'dropdown-pages';
			$wp_customize->add_control( $id, $args );
			break;

		case 'category':
			$choices = array( 0 => __( '— Any —', 'cornerstone' ) );
			foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
				$choices[ $cat->term_id ] = $cat->name;
			}
			$args['type']    = 'select';
			$args['choices'] = $choices;
			$wp_customize->add_control( $id, $args );
			break;

		case 'textarea':
		case 'html':
		case 'embed':
			$args['type'] = 'textarea';
			if ( 'html' === $def['type'] ) {
				$args['description'] = trim( $args['description'] . ' ' . __( 'Basic HTML allowed.', 'cornerstone' ) );
			}
			$wp_customize->add_control( $id, $args );
			break;

		case 'email':
			$args['type'] = 'email';
			$wp_customize->add_control( $id, $args );
			break;

		case 'url':
			$args['type']        = 'text';
			$args['input_attrs'] = array( 'placeholder' => 'https://' );
			$wp_customize->add_control( $id, $args );
			break;

		case 'label':
		case 'slug':
		case 'text':
		default:
			$args['type'] = 'text';
			if ( isset( $def['placeholder'] ) ) {
				$args['input_attrs'] = array( 'placeholder' => $def['placeholder'] );
			}
			$wp_customize->add_control( $id, $args );
			break;
	}
}

/**
 * Controls script & styles.
 */
function ctc_customize_controls_assets() {
	wp_enqueue_media();
	wp_enqueue_style( 'ctc-customizer', CTC_URI . '/assets/css/customizer.css', array(), CTC_VERSION );
	wp_enqueue_script( 'ctc-customizer', CTC_URI . '/assets/js/customizer-controls.js', array( 'customize-controls', 'jquery', 'jquery-ui-sortable' ), CTC_VERSION, true );
	wp_localize_script(
		'ctc-customizer',
		'ctcCustomizer',
		array(
			'add'         => __( 'Add item', 'cornerstone' ),
			'remove'      => __( 'Remove', 'cornerstone' ),
			'moveUp'      => __( 'Move up', 'cornerstone' ),
			'moveDown'    => __( 'Move down', 'cornerstone' ),
			'untitled'    => __( 'New item', 'cornerstone' ),
			'selectImage' => __( 'Select image', 'cornerstone' ),
			'changeImage' => __( 'Change', 'cornerstone' ),
			'useImage'    => __( 'Use this image', 'cornerstone' ),
			'edit'        => __( 'Edit section', 'cornerstone' ),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'ctc_customize_controls_assets' );

/**
 * Preview script for live title/tagline.
 */
function ctc_customize_preview_assets() {
	wp_enqueue_script( 'ctc-customizer-preview', CTC_URI . '/assets/js/customizer-preview.js', array( 'customize-preview' ), CTC_VERSION, true );
}
add_action( 'customize_preview_init', 'ctc_customize_preview_assets' );

/**
 * Flag rewrite flush when content type slugs or toggles change.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ctc_maybe_flag_flush( $wp_customize ) {
	foreach ( array( 'sermon', 'event', 'ministry', 'staff' ) as $type ) {
		foreach ( array( 'slug', 'enabled', 'series_slug' ) as $field ) {
			$setting = $wp_customize->get_setting( ctc_setting_id( 'cpt_' . $type, $field ) );
			if ( $setting && null !== $setting->post_value() ) {
				update_option( 'ctc_flush_rewrite', 1 );
				return;
			}
		}
	}
}
add_action( 'customize_save_after', 'ctc_maybe_flag_flush' );
