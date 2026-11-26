<?php
/**
 * Settings schema.
 *
 * One declarative map drives the Customizer, sanitisation, defaults and the
 * export/import tool. A setting is stored as the theme mod
 * `ctc_{section}_{field}` and read with ctc_mod( $section, $field ).
 *
 * Content defaults are intentionally empty. The only non-empty defaults are
 * design values (colours, sizes, toggles) and the generic interface labels in
 * defaults.php.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Colour settings: key => admin label.
 *
 * @return array
 */
function ctc_color_settings() {
	return array(
		'primary'          => __( 'Primary', 'cornerstone' ),
		'primary_contrast' => __( 'Text on primary', 'cornerstone' ),
		'accent'           => __( 'Accent', 'cornerstone' ),
		'accent_contrast'  => __( 'Text on accent', 'cornerstone' ),
		'text'             => __( 'Body text', 'cornerstone' ),
		'muted'            => __( 'Muted text', 'cornerstone' ),
		'background'       => __( 'Page background', 'cornerstone' ),
		'surface_alt'      => __( 'Alternate section background', 'cornerstone' ),
		'dark'             => __( 'Dark section background', 'cornerstone' ),
		'dark_text'        => __( 'Text on dark sections', 'cornerstone' ),
		'border'           => __( 'Borders & dividers', 'cornerstone' ),
		'header_bg'        => __( 'Header background', 'cornerstone' ),
		'header_text'      => __( 'Header text', 'cornerstone' ),
		'footer_bg'        => __( 'Footer background', 'cornerstone' ),
		'footer_text'      => __( 'Footer text', 'cornerstone' ),
	);
}

/**
 * Neutral design defaults for colours.
 *
 * @return array
 */
function ctc_color_defaults() {
	return array(
		'primary'          => '#1d4e6e',
		'primary_contrast' => '#ffffff',
		'accent'           => '#c8963e',
		'accent_contrast'  => '#1b1b1b',
		'text'             => '#1f2a33',
		'muted'            => '#5c6b77',
		'background'       => '#ffffff',
		'surface_alt'      => '#f4f1ec',
		'dark'             => '#14232e',
		'dark_text'        => '#f3f5f7',
		'border'           => '#e2ddd5',
		'header_bg'        => '#ffffff',
		'header_text'      => '#1f2a33',
		'footer_bg'        => '#14232e',
		'footer_text'      => '#d5dde3',
	);
}

/**
 * Font choices: key => [ label, CSS stack, Google family or '' ].
 *
 * @return array
 */
function ctc_font_choices() {
	$fonts = array(
		'system'             => array( __( 'System UI (no download)', 'cornerstone' ), 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif', '' ),
		'system-serif'       => array( __( 'System serif (no download)', 'cornerstone' ), 'Georgia, Cambria, "Times New Roman", Times, serif', '' ),
		'inter'              => array( 'Inter', '"Inter", system-ui, sans-serif', 'Inter:wght@400;500;600;700;800' ),
		'dm-sans'            => array( 'DM Sans', '"DM Sans", system-ui, sans-serif', 'DM+Sans:wght@400;500;700' ),
		'lato'               => array( 'Lato', '"Lato", system-ui, sans-serif', 'Lato:wght@400;700;900' ),
		'montserrat'         => array( 'Montserrat', '"Montserrat", system-ui, sans-serif', 'Montserrat:wght@400;500;600;700;800' ),
		'nunito'             => array( 'Nunito', '"Nunito", system-ui, sans-serif', 'Nunito:wght@400;600;700;800' ),
		'open-sans'          => array( 'Open Sans', '"Open Sans", system-ui, sans-serif', 'Open+Sans:wght@400;600;700;800' ),
		'poppins'            => array( 'Poppins', '"Poppins", system-ui, sans-serif', 'Poppins:wght@400;500;600;700;800' ),
		'raleway'            => array( 'Raleway', '"Raleway", system-ui, sans-serif', 'Raleway:wght@400;500;600;700;800' ),
		'source-sans-3'      => array( 'Source Sans 3', '"Source Sans 3", system-ui, sans-serif', 'Source+Sans+3:wght@400;600;700;800' ),
		'work-sans'          => array( 'Work Sans', '"Work Sans", system-ui, sans-serif', 'Work+Sans:wght@400;500;600;700;800' ),
		'oswald'             => array( 'Oswald', '"Oswald", Impact, sans-serif', 'Oswald:wght@400;500;600;700' ),
		'cormorant-garamond' => array( 'Cormorant Garamond', '"Cormorant Garamond", Georgia, serif', 'Cormorant+Garamond:wght@400;500;600;700' ),
		'eb-garamond'        => array( 'EB Garamond', '"EB Garamond", Georgia, serif', 'EB+Garamond:wght@400;500;600;700;800' ),
		'libre-baskerville'  => array( 'Libre Baskerville', '"Libre Baskerville", Georgia, serif', 'Libre+Baskerville:wght@400;700' ),
		'lora'               => array( 'Lora', '"Lora", Georgia, serif', 'Lora:wght@400;500;600;700' ),
		'merriweather'       => array( 'Merriweather', '"Merriweather", Georgia, serif', 'Merriweather:wght@400;700;900' ),
		'playfair-display'   => array( 'Playfair Display', '"Playfair Display", Georgia, serif', 'Playfair+Display:wght@400;500;600;700;800' ),
		'roboto-slab'        => array( 'Roboto Slab', '"Roboto Slab", Georgia, serif', 'Roboto+Slab:wght@400;500;600;700;800' ),
		'custom'             => array( __( 'Custom Google Font (enter name below)', 'cornerstone' ), '', '' ),
	);
	return apply_filters( 'ctc_font_choices', $fonts );
}

/**
 * Social network choices (used for icons only — URLs and labels are yours).
 *
 * @return array
 */
function ctc_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'vimeo'     => 'Vimeo',
		'x'         => 'X / Twitter',
		'tiktok'    => 'TikTok',
		'threads'   => 'Threads',
		'linkedin'  => 'LinkedIn',
		'spotify'   => 'Spotify',
		'podcast'   => __( 'Podcast', 'cornerstone' ),
		'email'     => __( 'Email', 'cornerstone' ),
		'phone'     => __( 'Phone', 'cornerstone' ),
		'link'      => __( 'Other link', 'cornerstone' ),
	);
}

/**
 * Re-usable field set for front-page sections.
 *
 * @param array $extra Extra fields to append.
 * @return array
 */
function ctc_section_fields( $extra = array() ) {
	$common = array(
		'enabled'    => array(
			'type'        => 'checkbox',
			'label'       => __( 'Show this section', 'cornerstone' ),
			'description' => __( 'Sections with no content are skipped automatically.', 'cornerstone' ),
			'default'     => true,
		),
		'anchor'     => array(
			'type'        => 'slug',
			'label'       => __( 'Anchor ID', 'cornerstone' ),
			'description' => __( 'Lets menus link to this section with #anchor.', 'cornerstone' ),
			'default'     => '',
		),
		'eyebrow'    => array(
			'type'  => 'text',
			'label' => __( 'Small label above heading', 'cornerstone' ),
		),
		'title'      => array(
			'type'  => 'text',
			'label' => __( 'Heading', 'cornerstone' ),
		),
		'intro'      => array(
			'type'  => 'html',
			'label' => __( 'Intro text', 'cornerstone' ),
		),
		'background' => array(
			'type'    => 'select',
			'label'   => __( 'Background', 'cornerstone' ),
			'default' => 'default',
			'choices' => array(
				'default' => __( 'Page background', 'cornerstone' ),
				'alt'     => __( 'Alternate', 'cornerstone' ),
				'dark'    => __( 'Dark', 'cornerstone' ),
				'primary' => __( 'Primary colour', 'cornerstone' ),
				'accent'  => __( 'Accent colour', 'cornerstone' ),
				'image'   => __( 'Image (choose below)', 'cornerstone' ),
			),
		),
		'bg_image'   => array(
			'type'  => 'image',
			'label' => __( 'Background image', 'cornerstone' ),
		),
		'align'      => array(
			'type'    => 'select',
			'label'   => __( 'Heading alignment', 'cornerstone' ),
			'default' => 'center',
			'choices' => array(
				'left'   => __( 'Left', 'cornerstone' ),
				'center' => __( 'Centre', 'cornerstone' ),
			),
		),
		'spacing'    => array(
			'type'    => 'select',
			'label'   => __( 'Vertical spacing', 'cornerstone' ),
			'default' => 'md',
			'choices' => array(
				'sm' => __( 'Compact', 'cornerstone' ),
				'md' => __( 'Normal', 'cornerstone' ),
				'lg' => __( 'Spacious', 'cornerstone' ),
			),
		),
	);
	return array_merge( $common, $extra );
}

/**
 * Button repeater sub-fields.
 *
 * @return array
 */
function ctc_button_subfields() {
	return array(
		'label'   => array(
			'type'  => 'text',
			'label' => __( 'Button text', 'cornerstone' ),
		),
		'url'     => array(
			'type'  => 'url',
			'label' => __( 'Link (URL, /page or #anchor)', 'cornerstone' ),
		),
		'style'   => array(
			'type'    => 'select',
			'label'   => __( 'Style', 'cornerstone' ),
			'choices' => array(
				'primary' => __( 'Primary', 'cornerstone' ),
				'accent'  => __( 'Accent', 'cornerstone' ),
				'outline' => __( 'Outline', 'cornerstone' ),
				'light'   => __( 'Light', 'cornerstone' ),
			),
		),
		'new_tab' => array(
			'type'  => 'checkbox',
			'label' => __( 'Open in new tab', 'cornerstone' ),
		),
	);
}

/**
 * Generic "button below section" fields.
 *
 * @return array
 */
function ctc_section_button_fields() {
	return array(
		'button_label' => array(
			'type'  => 'text',
			'label' => __( 'Button text', 'cornerstone' ),
		),
		'button_url'   => array(
			'type'        => 'url',
			'label'       => __( 'Button link', 'cornerstone' ),
			'description' => __( 'Leave empty to link to the full listing page, where one exists.', 'cornerstone' ),
		),
	);
}

/**
 * Columns select.
 *
 * @param int $default Default.
 * @return array
 */
function ctc_columns_field( $default = 3 ) {
	return array(
		'type'    => 'select',
		'label'   => __( 'Columns', 'cornerstone' ),
		'default' => (string) $default,
		'choices' => array(
			'1' => '1',
			'2' => '2',
			'3' => '3',
			'4' => '4',
		),
	);
}

/**
 * Count field.
 *
 * @param int $default Default.
 * @return array
 */
function ctc_count_field( $default = 3 ) {
	return array(
		'type'    => 'number',
		'label'   => __( 'Number of items', 'cornerstone' ),
		'default' => $default,
		'min'     => 1,
		'max'     => 24,
	);
}

/**
 * Front-page sections available for ordering: id => admin label.
 *
 * @return array
 */
function ctc_front_sections() {
	return apply_filters(
		'ctc_front_sections',
		array(
			'hero'       => __( 'Hero banner', 'cornerstone' ),
			'times'      => __( 'Gathering / service times', 'cornerstone' ),
			'welcome'    => __( 'Welcome (text + image)', 'cornerstone' ),
			'cards'      => __( 'Feature cards', 'cornerstone' ),
			'video'      => __( 'Featured video / livestream', 'cornerstone' ),
			'sermons'    => __( 'Latest sermons', 'cornerstone' ),
			'events'     => __( 'Upcoming events', 'cornerstone' ),
			'ministries' => __( 'Ministries', 'cornerstone' ),
			'staff'      => __( 'Staff & leadership', 'cornerstone' ),
			'posts'      => __( 'Latest blog posts', 'cornerstone' ),
			'give'       => __( 'Giving', 'cornerstone' ),
			'cta'        => __( 'Call to action banner', 'cornerstone' ),
			'content'    => __( 'Front page editor content', 'cornerstone' ),
			'page_1'     => __( 'Embedded page #1', 'cornerstone' ),
			'page_2'     => __( 'Embedded page #2', 'cornerstone' ),
			'page_3'     => __( 'Embedded page #3', 'cornerstone' ),
			'contact'    => __( 'Contact & map', 'cornerstone' ),
		)
	);
}

/**
 * Content-type settings fields.
 *
 * @param string $slug Default slug.
 * @param bool   $has_count Whether to include per-page.
 * @return array
 */
function ctc_cpt_fields( $slug, $has_count = true ) {
	$fields = array(
		'enabled'       => array(
			'type'    => 'checkbox',
			'label'   => __( 'Enable this content type', 'cornerstone' ),
			'default' => true,
		),
		'plural'        => array(
			'type'        => 'text',
			'label'       => __( 'Name (plural)', 'cornerstone' ),
			'description' => __( 'Used in the admin menu and page titles. Leave empty for the generic default.', 'cornerstone' ),
		),
		'singular'      => array(
			'type'  => 'text',
			'label' => __( 'Name (singular)', 'cornerstone' ),
		),
		'slug'          => array(
			'type'        => 'slug',
			'label'       => __( 'URL slug', 'cornerstone' ),
			'description' => __( 'After changing, visit Settings → Permalinks and click Save.', 'cornerstone' ),
			'default'     => $slug,
		),
		'archive_title' => array(
			'type'  => 'text',
			'label' => __( 'Listing page heading', 'cornerstone' ),
		),
		'archive_intro' => array(
			'type'  => 'html',
			'label' => __( 'Listing page intro', 'cornerstone' ),
		),
		'archive_image' => array(
			'type'  => 'image',
			'label' => __( 'Listing page header image', 'cornerstone' ),
		),
	);
	if ( $has_count ) {
		$fields['per_page'] = array(
			'type'    => 'number',
			'label'   => __( 'Items per listing page', 'cornerstone' ),
			'default' => 12,
			'min'     => 1,
			'max'     => 100,
		);
	}
	return $fields;
}

/**
 * The full schema: panels → sections → fields.
 *
 * @return array
 */
function ctc_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	// Colours.
	$color_fields  = array();
	$color_default = ctc_color_defaults();
	foreach ( ctc_color_settings() as $key => $label ) {
		$color_fields[ $key ] = array(
			'type'    => 'color',
			'label'   => $label,
			'default' => $color_default[ $key ],
		);
	}

	$font_choices = array();
	foreach ( ctc_font_choices() as $key => $font ) {
		$font_choices[ $key ] = $font[0];
	}

	// Theme text.
	$text_fields = array();
	foreach ( ctc_text_definitions() as $key => $def ) {
		$text_fields[ $key ] = array(
			'type'        => 'label',
			'label'       => $def[0],
			'default'     => null, // Resolved at runtime from ctc_text_defaults().
			'placeholder' => $def[1],
		);
	}

	$schema = array(

		'ctc_brand'   => array(
			'title'    => __( 'Theme: Brand & Design', 'cornerstone' ),
			'priority' => 21,
			'sections' => array(
				'colors'     => array(
					'title'  => __( 'Colours', 'cornerstone' ),
					'fields' => $color_fields,
				),
				'typography' => array(
					'title'  => __( 'Typography', 'cornerstone' ),
					'fields' => array(
						'heading_font'       => array(
							'type'    => 'select',
							'label'   => __( 'Heading font', 'cornerstone' ),
							'default' => 'playfair-display',
							'choices' => $font_choices,
						),
						'heading_custom'     => array(
							'type'        => 'text',
							'label'       => __( 'Custom heading Google Font name', 'cornerstone' ),
							'description' => __( 'Exact family name from fonts.google.com, used when “Custom” is selected.', 'cornerstone' ),
						),
						'body_font'          => array(
							'type'    => 'select',
							'label'   => __( 'Body font', 'cornerstone' ),
							'default' => 'source-sans-3',
							'choices' => $font_choices,
						),
						'body_custom'        => array(
							'type'  => 'text',
							'label' => __( 'Custom body Google Font name', 'cornerstone' ),
						),
						'base_size'          => array(
							'type'    => 'number',
							'label'   => __( 'Base font size (px)', 'cornerstone' ),
							'default' => 18,
							'min'     => 14,
							'max'     => 24,
						),
						'heading_weight'     => array(
							'type'    => 'select',
							'label'   => __( 'Heading weight', 'cornerstone' ),
							'default' => '600',
							'choices' => array(
								'400' => '400',
								'500' => '500',
								'600' => '600',
								'700' => '700',
								'800' => '800',
							),
						),
						'heading_scale'      => array(
							'type'    => 'select',
							'label'   => __( 'Heading size', 'cornerstone' ),
							'default' => '1',
							'choices' => array(
								'0.85' => __( 'Small', 'cornerstone' ),
								'1'    => __( 'Normal', 'cornerstone' ),
								'1.15' => __( 'Large', 'cornerstone' ),
							),
						),
						'uppercase_headings' => array(
							'type'    => 'checkbox',
							'label'   => __( 'Uppercase headings', 'cornerstone' ),
							'default' => false,
						),
					),
				),
				'layout'     => array(
					'title'  => __( 'Layout & Style', 'cornerstone' ),
					'fields' => array(
						'container_width' => array(
							'type'    => 'number',
							'label'   => __( 'Maximum content width (px)', 'cornerstone' ),
							'default' => 1200,
							'min'     => 900,
							'max'     => 1800,
						),
						'radius'          => array(
							'type'    => 'number',
							'label'   => __( 'Corner roundness (px)', 'cornerstone' ),
							'default' => 10,
							'min'     => 0,
							'max'     => 32,
						),
						'button_style'    => array(
							'type'    => 'select',
							'label'   => __( 'Button shape', 'cornerstone' ),
							'default' => 'rounded',
							'choices' => array(
								'rounded' => __( 'Rounded', 'cornerstone' ),
								'pill'    => __( 'Pill', 'cornerstone' ),
								'square'  => __( 'Square', 'cornerstone' ),
							),
						),
						'blog_layout'     => array(
							'type'    => 'select',
							'label'   => __( 'Blog & archive layout', 'cornerstone' ),
							'default' => 'grid',
							'choices' => array(
								'grid' => __( 'Grid of cards', 'cornerstone' ),
								'list' => __( 'List', 'cornerstone' ),
							),
						),
						'blog_sidebar'    => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show sidebar on blog posts', 'cornerstone' ),
							'default' => false,
						),
						'show_author'     => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show post author', 'cornerstone' ),
							'default' => true,
						),
						'show_date'       => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show post date', 'cornerstone' ),
							'default' => true,
						),
						'excerpt_length'  => array(
							'type'    => 'number',
							'label'   => __( 'Excerpt length (words)', 'cornerstone' ),
							'default' => 24,
							'min'     => 5,
							'max'     => 120,
						),
						'page_header'     => array(
							'type'    => 'select',
							'label'   => __( 'Page header style', 'cornerstone' ),
							'default' => 'banner',
							'choices' => array(
								'banner' => __( 'Coloured banner (uses featured image when set)', 'cornerstone' ),
								'simple' => __( 'Simple title', 'cornerstone' ),
								'none'   => __( 'Hidden (build your own with blocks)', 'cornerstone' ),
							),
						),
					),
				),
				'contact'    => array(
					'title'       => __( 'Contact Details', 'cornerstone' ),
					'description' => __( 'Used by the Contact section, the footer and search-engine data.', 'cornerstone' ),
					'fields'      => array(
						'address'   => array(
							'type'  => 'textarea',
							'label' => __( 'Street address', 'cornerstone' ),
						),
						'map_query' => array(
							'type'        => 'text',
							'label'       => __( 'Map search text', 'cornerstone' ),
							'description' => __( 'Optional. Defaults to the address.', 'cornerstone' ),
						),
						'phone'     => array(
							'type'  => 'text',
							'label' => __( 'Phone', 'cornerstone' ),
						),
						'email'     => array(
							'type'  => 'email',
							'label' => __( 'Email', 'cornerstone' ),
						),
						'extra'     => array(
							'type'  => 'html',
							'label' => __( 'Additional details (office hours, mailing address…)', 'cornerstone' ),
						),
					),
				),
			),
		),

		'ctc_header'  => array(
			'title'    => __( 'Theme: Header', 'cornerstone' ),
			'priority' => 22,
			'sections' => array(
				'header'       => array(
					'title'  => __( 'Header', 'cornerstone' ),
					'fields' => array(
						'layout'           => array(
							'type'    => 'select',
							'label'   => __( 'Layout', 'cornerstone' ),
							'default' => 'left',
							'choices' => array(
								'left'     => __( 'Logo left, menu right', 'cornerstone' ),
								'centered' => __( 'Logo centred above menu', 'cornerstone' ),
							),
						),
						'show_title'       => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show site title next to logo', 'cornerstone' ),
							'default' => true,
						),
						'show_tagline'     => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show tagline', 'cornerstone' ),
							'default' => false,
						),
						'sticky'           => array(
							'type'    => 'checkbox',
							'label'   => __( 'Sticky header', 'cornerstone' ),
							'default' => true,
						),
						'transparent_home' => array(
							'type'    => 'checkbox',
							'label'   => __( 'Transparent header over the front-page hero', 'cornerstone' ),
							'default' => true,
						),
						'show_search'      => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show search', 'cornerstone' ),
							'default' => false,
						),
						'cta_label'        => array(
							'type'  => 'text',
							'label' => __( 'Header button text', 'cornerstone' ),
						),
						'cta_url'          => array(
							'type'  => 'url',
							'label' => __( 'Header button link', 'cornerstone' ),
						),
						'cta_new_tab'      => array(
							'type'  => 'checkbox',
							'label' => __( 'Open header button in new tab', 'cornerstone' ),
						),
					),
				),
				'announcement' => array(
					'title'  => __( 'Announcement Bar', 'cornerstone' ),
					'fields' => array(
						'enabled'     => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show announcement bar', 'cornerstone' ),
							'default' => false,
						),
						'text'        => array(
							'type'  => 'html',
							'label' => __( 'Message', 'cornerstone' ),
						),
						'link_label'  => array(
							'type'  => 'text',
							'label' => __( 'Link text', 'cornerstone' ),
						),
						'link_url'    => array(
							'type'  => 'url',
							'label' => __( 'Link', 'cornerstone' ),
						),
						'style'       => array(
							'type'    => 'select',
							'label'   => __( 'Colour', 'cornerstone' ),
							'default' => 'accent',
							'choices' => array(
								'primary' => __( 'Primary', 'cornerstone' ),
								'accent'  => __( 'Accent', 'cornerstone' ),
								'dark'    => __( 'Dark', 'cornerstone' ),
							),
						),
						'dismissible' => array(
							'type'    => 'checkbox',
							'label'   => __( 'Visitors can dismiss it', 'cornerstone' ),
							'default' => true,
						),
					),
				),
			),
		),

		'ctc_front'   => array(
			'title'       => __( 'Theme: Front Page Sections', 'cornerstone' ),
			'description' => __( 'Build the home page from these sections. Use “Section Order” to rearrange them. For a static home page, set Homepage Settings → “A static page”; its editor content is available as its own section.', 'cornerstone' ),
			'priority'    => 23,
			'sections'    => array(
				'front_order'        => array(
					'title'  => __( 'Section Order', 'cornerstone' ),
					'fields' => array(
						'order' => array(
							'type'    => 'sortable',
							'label'   => __( 'Drag to reorder', 'cornerstone' ),
							'default' => implode( ',', array_keys( ctc_front_sections() ) ),
							'choices' => ctc_front_sections(),
						),
					),
				),
				'section_hero'       => array(
					'title'  => __( 'Hero Banner', 'cornerstone' ),
					'fields' => array(
						'enabled'         => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show this section', 'cornerstone' ),
							'default' => true,
						),
						'eyebrow'         => array(
							'type'  => 'text',
							'label' => __( 'Small label above heading', 'cornerstone' ),
						),
						'title'           => array(
							'type'        => 'text',
							'label'       => __( 'Heading', 'cornerstone' ),
							'description' => __( 'Leave empty to use the Site Title.', 'cornerstone' ),
						),
						'text'            => array(
							'type'        => 'html',
							'label'       => __( 'Text', 'cornerstone' ),
							'description' => __( 'Leave empty to use the Tagline.', 'cornerstone' ),
						),
						'buttons'         => array(
							'type'   => 'repeater',
							'label'  => __( 'Buttons', 'cornerstone' ),
							'fields' => ctc_button_subfields(),
							'max'    => 3,
						),
						'image'           => array(
							'type'  => 'image',
							'label' => __( 'Background image', 'cornerstone' ),
						),
						'video'           => array(
							'type'        => 'url',
							'label'       => __( 'Background video (MP4 URL)', 'cornerstone' ),
							'description' => __( 'Optional, muted and looping. The image is used as its poster.', 'cornerstone' ),
						),
						'overlay_color'   => array(
							'type'    => 'color',
							'label'   => __( 'Overlay colour', 'cornerstone' ),
							'default' => '#0d1820',
						),
						'overlay_opacity' => array(
							'type'    => 'number',
							'label'   => __( 'Overlay opacity (%)', 'cornerstone' ),
							'default' => 55,
							'min'     => 0,
							'max'     => 100,
						),
						'text_color'      => array(
							'type'    => 'color',
							'label'   => __( 'Text colour', 'cornerstone' ),
							'default' => '#ffffff',
						),
						'height'          => array(
							'type'    => 'select',
							'label'   => __( 'Height', 'cornerstone' ),
							'default' => 'large',
							'choices' => array(
								'auto'   => __( 'Fit content', 'cornerstone' ),
								'medium' => __( 'Medium', 'cornerstone' ),
								'large'  => __( 'Large', 'cornerstone' ),
								'full'   => __( 'Full screen', 'cornerstone' ),
							),
						),
						'align'           => array(
							'type'    => 'select',
							'label'   => __( 'Text alignment', 'cornerstone' ),
							'default' => 'center',
							'choices' => array(
								'left'   => __( 'Left', 'cornerstone' ),
								'center' => __( 'Centre', 'cornerstone' ),
							),
						),
					),
				),
				'section_times'      => array(
					'title'  => __( 'Gathering / Service Times', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'items'        => array(
									'type'   => 'repeater',
									'label'  => __( 'Times', 'cornerstone' ),
									'fields' => array(
										'heading' => array(
											'type'  => 'text',
											'label' => __( 'Day or name', 'cornerstone' ),
										),
										'time'    => array(
											'type'  => 'text',
											'label' => __( 'Time', 'cornerstone' ),
										),
										'detail'  => array(
											'type'  => 'textarea',
											'label' => __( 'Details', 'cornerstone' ),
										),
									),
								),
								'show_address' => array(
									'type'    => 'checkbox',
									'label'   => __( 'Show address from Contact Details', 'cornerstone' ),
									'default' => true,
								),
								'note'         => array(
									'type'  => 'html',
									'label' => __( 'Note below times', 'cornerstone' ),
								),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_welcome'    => array(
					'title'  => __( 'Welcome (Text + Image)', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array(
							'content'        => array(
								'type'  => 'html',
								'label' => __( 'Body text', 'cornerstone' ),
							),
							'image'          => array(
								'type'  => 'image',
								'label' => __( 'Image', 'cornerstone' ),
							),
							'image_position' => array(
								'type'    => 'select',
								'label'   => __( 'Image position', 'cornerstone' ),
								'default' => 'right',
								'choices' => array(
									'left'  => __( 'Left', 'cornerstone' ),
									'right' => __( 'Right', 'cornerstone' ),
								),
							),
							'buttons'        => array(
								'type'   => 'repeater',
								'label'  => __( 'Buttons', 'cornerstone' ),
								'fields' => ctc_button_subfields(),
								'max'    => 3,
							),
						)
					),
				),
				'section_cards'      => array(
					'title'  => __( 'Feature Cards', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array(
							'columns' => ctc_columns_field( 3 ),
							'style'   => array(
								'type'    => 'select',
								'label'   => __( 'Card style', 'cornerstone' ),
								'default' => 'card',
								'choices' => array(
									'card'    => __( 'Card with image', 'cornerstone' ),
									'overlay' => __( 'Text over image', 'cornerstone' ),
									'plain'   => __( 'Plain text', 'cornerstone' ),
								),
							),
							'items'   => array(
								'type'   => 'repeater',
								'label'  => __( 'Cards', 'cornerstone' ),
								'fields' => array(
									'image'      => array(
										'type'  => 'image',
										'label' => __( 'Image', 'cornerstone' ),
									),
									'title'      => array(
										'type'  => 'text',
										'label' => __( 'Title', 'cornerstone' ),
									),
									'text'       => array(
										'type'  => 'textarea',
										'label' => __( 'Text', 'cornerstone' ),
									),
									'link_label' => array(
										'type'  => 'text',
										'label' => __( 'Link text', 'cornerstone' ),
									),
									'link_url'   => array(
										'type'  => 'url',
										'label' => __( 'Link', 'cornerstone' ),
									),
								),
							),
						)
					),
				),
				'section_video'      => array(
					'title'  => __( 'Featured Video / Livestream', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'video_url' => array(
									'type'        => 'url',
									'label'       => __( 'Video URL', 'cornerstone' ),
									'description' => __( 'YouTube, Vimeo, Facebook or any oEmbed URL.', 'cornerstone' ),
								),
								'embed'     => array(
									'type'        => 'embed',
									'label'       => __( 'Or paste embed code', 'cornerstone' ),
									'description' => __( 'Used instead of the URL when filled in.', 'cornerstone' ),
								),
								'content'   => array(
									'type'  => 'html',
									'label' => __( 'Text below video', 'cornerstone' ),
								),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_sermons'    => array(
					'title'  => __( 'Latest Sermons', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'count'  => ctc_count_field( 3 ),
								'layout' => array(
									'type'    => 'select',
									'label'   => __( 'Layout', 'cornerstone' ),
									'default' => 'featured',
									'choices' => array(
										'featured' => __( 'Latest featured + list', 'cornerstone' ),
										'grid'     => __( 'Grid', 'cornerstone' ),
									),
								),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_events'     => array(
					'title'  => __( 'Upcoming Events', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'count'      => ctc_count_field( 3 ),
								'show_empty' => array(
									'type'    => 'checkbox',
									'label'   => __( 'Show section with a message when there are no upcoming events', 'cornerstone' ),
									'default' => false,
								),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_ministries' => array(
					'title'  => __( 'Ministries', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'count'   => ctc_count_field( 6 ),
								'columns' => ctc_columns_field( 3 ),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_staff'      => array(
					'title'  => __( 'Staff & Leadership', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'count'   => ctc_count_field( 4 ),
								'columns' => ctc_columns_field( 4 ),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_posts'      => array(
					'title'  => __( 'Latest Blog Posts', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array_merge(
							array(
								'count'    => ctc_count_field( 3 ),
								'category' => array(
									'type'    => 'category',
									'label'   => __( 'Only from category', 'cornerstone' ),
									'default' => 0,
								),
							),
							ctc_section_button_fields()
						)
					),
				),
				'section_give'       => array(
					'title'  => __( 'Giving', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array(
							'content' => array(
								'type'  => 'html',
								'label' => __( 'Body text', 'cornerstone' ),
							),
							'image'   => array(
								'type'  => 'image',
								'label' => __( 'Image', 'cornerstone' ),
							),
							'buttons' => array(
								'type'   => 'repeater',
								'label'  => __( 'Buttons (e.g. links to your giving platform)', 'cornerstone' ),
								'fields' => ctc_button_subfields(),
								'max'    => 4,
							),
							'embed'   => array(
								'type'        => 'embed',
								'label'       => __( 'Giving form embed code', 'cornerstone' ),
								'description' => __( 'Paste an embed snippet or shortcode from your giving provider.', 'cornerstone' ),
							),
						)
					),
				),
				'section_cta'        => array(
					'title'  => __( 'Call to Action Banner', 'cornerstone' ),
					'fields' => ctc_section_fields(
						array(
							'buttons' => array(
								'type'   => 'repeater',
								'label'  => __( 'Buttons', 'cornerstone' ),
								'fields' => ctc_button_subfields(),
								'max'    => 3,
							),
						)
					),
				),
				'section_content'    => array(
					'title'       => __( 'Front Page Editor Content', 'cornerstone' ),
					'description' => __( 'Shows the block-editor content of the page set as your static homepage.', 'cornerstone' ),
					'fields'      => ctc_section_fields(),
				),
				'section_page_1'     => array(
					'title'  => __( 'Embedded Page #1', 'cornerstone' ),
					'fields' => ctc_section_fields( array( 'page' => array( 'type' => 'page', 'label' => __( 'Page to show', 'cornerstone' ), 'default' => 0 ) ) ),
				),
				'section_page_2'     => array(
					'title'  => __( 'Embedded Page #2', 'cornerstone' ),
					'fields' => ctc_section_fields( array( 'page' => array( 'type' => 'page', 'label' => __( 'Page to show', 'cornerstone' ), 'default' => 0 ) ) ),
				),
				'section_page_3'     => array(
					'title'  => __( 'Embedded Page #3', 'cornerstone' ),
					'fields' => ctc_section_fields( array( 'page' => array( 'type' => 'page', 'label' => __( 'Page to show', 'cornerstone' ), 'default' => 0 ) ) ),
				),
				'section_contact'    => array(
					'title'       => __( 'Contact & Map', 'cornerstone' ),
					'description' => __( 'Address, phone and email come from Brand & Design → Contact Details.', 'cornerstone' ),
					'fields'      => ctc_section_fields(
						array(
							'show_details' => array(
								'type'    => 'checkbox',
								'label'   => __( 'Show contact details', 'cornerstone' ),
								'default' => true,
							),
							'show_map'     => array(
								'type'    => 'checkbox',
								'label'   => __( 'Show map', 'cornerstone' ),
								'default' => true,
							),
							'map_zoom'     => array(
								'type'    => 'number',
								'label'   => __( 'Map zoom', 'cornerstone' ),
								'default' => 15,
								'min'     => 3,
								'max'     => 20,
							),
							'form'         => array(
								'type'        => 'embed',
								'label'       => __( 'Contact form shortcode or embed', 'cornerstone' ),
								'description' => __( 'e.g. a shortcode from your form plugin.', 'cornerstone' ),
							),
						)
					),
				),
			),
		),

		'ctc_content' => array(
			'title'       => __( 'Theme: Content Types', 'cornerstone' ),
			'description' => __( 'Rename, re-slug or disable the built-in content types.', 'cornerstone' ),
			'priority'    => 24,
			'sections'    => array(
				'cpt_sermon'   => array(
					'title'  => __( 'Sermons', 'cornerstone' ),
					'fields' => array_merge(
						ctc_cpt_fields( 'sermons' ),
						array(
							'series_plural'   => array(
								'type'  => 'text',
								'label' => __( 'Series name (plural)', 'cornerstone' ),
							),
							'series_singular' => array(
								'type'  => 'text',
								'label' => __( 'Series name (singular)', 'cornerstone' ),
							),
							'series_slug'     => array(
								'type'    => 'slug',
								'label'   => __( 'Series URL slug', 'cornerstone' ),
								'default' => 'series',
							),
						)
					),
				),
				'cpt_event'    => array(
					'title'  => __( 'Events', 'cornerstone' ),
					'fields' => array_merge(
						ctc_cpt_fields( 'events' ),
						array(
							'date_format' => array(
								'type'        => 'text',
								'label'       => __( 'Event date format', 'cornerstone' ),
								'description' => __( 'PHP date format. Leave empty to use Settings → General.', 'cornerstone' ),
							),
						)
					),
				),
				'cpt_ministry' => array(
					'title'  => __( 'Ministries', 'cornerstone' ),
					'fields' => ctc_cpt_fields( 'ministries' ),
				),
				'cpt_staff'    => array(
					'title'  => __( 'Staff', 'cornerstone' ),
					'fields' => ctc_cpt_fields( 'staff' ),
				),
			),
		),

		'ctc_footer'  => array(
			'title'    => __( 'Theme: Footer', 'cornerstone' ),
			'priority' => 25,
			'sections' => array(
				'footer' => array(
					'title'  => __( 'Footer', 'cornerstone' ),
					'fields' => array(
						'show_branding'    => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show logo / site title', 'cornerstone' ),
							'default' => true,
						),
						'about'            => array(
							'type'  => 'html',
							'label' => __( 'Short description', 'cornerstone' ),
						),
						'show_contact'     => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show contact details', 'cornerstone' ),
							'default' => true,
						),
						'show_social'      => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show social links', 'cornerstone' ),
							'default' => true,
						),
						'widget_columns'   => array(
							'type'        => 'select',
							'label'       => __( 'Widget columns', 'cornerstone' ),
							'description' => __( 'Add content under Appearance → Widgets.', 'cornerstone' ),
							'default'     => '3',
							'choices'     => array(
								'0' => __( 'None', 'cornerstone' ),
								'1' => '1',
								'2' => '2',
								'3' => '3',
								'4' => '4',
							),
						),
						'copyright'        => array(
							'type'        => 'html',
							'label'       => __( 'Bottom line text', 'cornerstone' ),
							'description' => __( 'Placeholders: {year} and {site}.', 'cornerstone' ),
						),
						'show_back_to_top' => array(
							'type'    => 'checkbox',
							'label'   => __( 'Show back-to-top link', 'cornerstone' ),
							'default' => true,
						),
					),
				),
				'social' => array(
					'title'  => __( 'Social Links', 'cornerstone' ),
					'fields' => array(
						'links'       => array(
							'type'   => 'repeater',
							'label'  => __( 'Links', 'cornerstone' ),
							'fields' => array(
								'network' => array(
									'type'    => 'select',
									'label'   => __( 'Icon', 'cornerstone' ),
									'choices' => ctc_social_networks(),
								),
								'url'     => array(
									'type'  => 'url',
									'label' => __( 'URL (or mailto:/tel:)', 'cornerstone' ),
								),
								'label'   => array(
									'type'  => 'text',
									'label' => __( 'Accessible label', 'cornerstone' ),
								),
							),
						),
						'show_header' => array(
							'type'    => 'checkbox',
							'label'   => __( 'Also show in header', 'cornerstone' ),
							'default' => false,
						),
					),
				),
			),
		),

		'ctc_text'    => array(
			'title'       => __( 'Theme: Interface Text', 'cornerstone' ),
			'description' => __( 'Every interface word the theme prints. Placeholders show the generic default; type your own wording to replace it, or a single space to hide it.', 'cornerstone' ),
			'priority'    => 26,
			'sections'    => array(
				'text' => array(
					'title'  => __( 'Labels & Messages', 'cornerstone' ),
					'fields' => $text_fields,
				),
			),
		),
	);

	$schema = apply_filters( 'ctc_schema', $schema );
	return $schema;
}

/**
 * Flattened field map: "section" => [ field => def ].
 *
 * @return array
 */
function ctc_fields_by_section() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	foreach ( ctc_schema() as $panel ) {
		foreach ( $panel['sections'] as $section_id => $section ) {
			$map[ $section_id ] = $section['fields'];
		}
	}
	return $map;
}
