<?php
/**
 * Plugin Name: CTC Starter Content
 * Description: One-time import of the Christ the Cornerstone pages, menus, header, footer, images and events into the Cornerstone theme. Run it once from Tools → Import Starter Content, then deactivate and delete this plugin. Everything it creates is ordinary, editable WordPress content.
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 *
 * @package CTC_Starter_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin page.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page( 'Import Starter Content', 'Import Starter Content', 'manage_options', 'ctc-starter', 'ctc_starter_page' );
	}
);

/**
 * Page markup + handler.
 */
function ctc_starter_page() {
	$done = get_option( 'ctc_starter_imported' );
	echo '<div class="wrap"><h1>Import Starter Content</h1>';

	if ( isset( $_POST['ctc_starter_run'] ) && check_admin_referer( 'ctc_starter' ) && current_user_can( 'manage_options' ) ) {
		$log = ctc_starter_import();
		echo '<div class="notice notice-success"><p><strong>Import finished.</strong></p><ul style="list-style:disc;padding-left:20px">';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul><p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '">View site</a> <a class="button" href="' . esc_url( admin_url( 'plugins.php' ) ) . '">Deactivate this plugin</a></p></div>';
		echo '</div>';
		return;
	}

	if ( 'cornerstone' !== get_template() ) {
		echo '<div class="notice notice-warning"><p>Activate the <strong>Cornerstone</strong> theme first.</p></div>';
	}
	echo '<p>This creates the Home, New Here, Calendar, Donations, Contact and Members pages, the main and footer menus, the customised header and footer, the logo and images, and the upcoming gatherings. Existing pages with the same address are left untouched.</p>';
	if ( $done ) {
		echo '<p><em>Already imported on ' . esc_html( $done ) . '. Running again only adds what is missing.</em></p>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'ctc_starter' );
	submit_button( 'Import starter content', 'primary', 'ctc_starter_run' );
	echo '</form></div>';
}

/**
 * Run the import.
 *
 * @return string[] Log lines.
 */
function ctc_starter_import() {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$dir  = plugin_dir_path( __FILE__ );
	$data = json_decode( (string) file_get_contents( $dir . 'content/site.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$log  = array();
	$map  = array(); // placeholder => real value.

	// 1. Media.
	$media_ids = get_option( 'ctc_starter_media', array() );
	foreach ( $data['media'] as $placeholder => $m ) {
		$id = isset( $media_ids[ $placeholder ] ) ? (int) $media_ids[ $placeholder ] : 0;
		if ( ! $id || ! get_post( $id ) ) {
			$tmp = wp_tempnam( $m['file'] );
			copy( $dir . 'media/' . $m['file'], $tmp );
			$id = media_handle_sideload( array( 'name' => $m['file'], 'tmp_name' => $tmp ), 0 );
			if ( is_wp_error( $id ) ) {
				$log[] = 'Could not add image ' . $m['file'] . ': ' . $id->get_error_message();
				continue;
			}
			if ( $m['alt'] ) {
				update_post_meta( $id, '_wp_attachment_image_alt', $m['alt'] );
			}
			$media_ids[ $placeholder ] = $id;
			$log[]                     = 'Added image ' . $m['file'];
		}
		$map[ 'https://starter.invalid/media/' . $m['file'] ] = wp_get_attachment_url( $id );
		$map[ (string) $placeholder ]                        = (string) $id;
		$map[ $m['file'] . '#id' ]                           = $id;
	}
	update_option( 'ctc_starter_media', $media_ids, false );
	$map['https://starter.invalid/theme/placeholder.svg'] = get_theme_file_uri( 'assets/images/placeholder.svg' );

	// 2. Pages (create shells first so links can resolve).
	$pages = array();
	foreach ( $data['pages'] as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( $existing ) {
			$pages[ $p['slug'] ] = array( (int) $existing->ID, false );
			$log[]               = 'Kept existing page “' . $existing->post_title . '”';
			continue;
		}
		$id                  = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $p['title'],
				'post_name'   => $p['slug'],
			)
		);
		$pages[ $p['slug'] ] = array( (int) $id, true );
	}
	foreach ( $pages as $slug => $info ) {
		$map[ 'https://starter.invalid/page/' . $slug . '/' ] = get_permalink( $info[0] );
	}

	$replace = function ( $markup ) use ( &$map ) {
		// Numeric placeholders only inside block attributes / class names.
		$markup = preg_replace_callback(
			'/(?<=["\-:])(900\d{3})(?=[",}\s])/',
			function ( $m ) use ( &$map ) {
				return isset( $map[ $m[1] ] ) ? $map[ $m[1] ] : $m[1];
			},
			$markup
		);
		return strtr( $markup, array_filter( $map, 'is_string', ARRAY_FILTER_USE_KEY ) );
	};

	// 3. Navigation menus.
	foreach ( $data['navigation'] as $placeholder => $nav ) {
		$items = '';
		foreach ( $nav['items'] as $item ) {
			$pid   = isset( $pages[ $item['page'] ] ) ? $pages[ $item['page'] ][0] : 0;
			$attrs = array(
				'label' => $item['label'],
				'type'  => 'page',
				'id'    => $pid,
				'url'   => get_permalink( $pid ),
				'kind'  => 'post-type',
			);
			if ( ! empty( $item['className'] ) ) {
				$attrs['className'] = $item['className'];
			}
			$items .= '<!-- wp:navigation-link ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->' . "\n";
		}
		$existing = get_posts( array( 'post_type' => 'wp_navigation', 'title' => $nav['title'], 'post_status' => 'publish', 'numberposts' => 1 ) );
		if ( $existing ) {
			$nid = $existing[0]->ID;
		} else {
			$nid   = wp_insert_post( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => $nav['title'], 'post_content' => $items ) );
			$log[] = 'Created menu “' . $nav['title'] . '”';
		}
		$map[ (string) $placeholder ] = (string) $nid;
	}

	// 4. Page content.
	foreach ( $data['pages'] as $p ) {
		list( $pid, $is_new ) = $pages[ $p['slug'] ];
		if ( ! $is_new ) {
			continue;
		}
		$content = $replace( (string) file_get_contents( $dir . 'content/' . $p['file'] ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		wp_update_post( array( 'ID' => $pid, 'post_content' => wp_slash( $content ) ) );
		update_post_meta( $pid, '_wp_page_template', 'page-sections' );
		$log[] = 'Created page “' . $p['title'] . '”';
		if ( ! empty( $p['front'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $pid );
			$log[] = 'Set “' . $p['title'] . '” as the homepage';
		}
	}

	// 5. Header & footer (saved as customised template parts of the active theme).
	$theme = get_stylesheet();
	foreach ( $data['parts'] as $slug => $part ) {
		$content  = $replace( (string) file_get_contents( $dir . 'content/' . $part['file'] ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$existing = get_posts(
			array(
				'post_type'   => 'wp_template_part',
				'name'        => $slug,
				'numberposts' => 1,
				'post_status' => 'any',
				'tax_query'   => array( array( 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => $theme ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $existing ) {
			$log[] = 'Kept your existing customised ' . $slug;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'wp_template_part',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $part['title'],
				'post_content' => wp_slash( $content ),
			)
		);
		wp_set_object_terms( $id, $theme, 'wp_theme' );
		wp_set_object_terms( $id, $slug, 'wp_template_part_area' );
		$log[] = 'Customised the ' . $slug;
	}

	// 6. Site identity.
	update_option( 'blogname', $data['site']['title'] );
	update_option( 'blogdescription', $data['site']['tagline'] );
	if ( ! empty( $map[ $data['site']['logo'] . '#id' ] ) ) {
		update_option( 'site_logo', (int) $map[ $data['site']['logo'] . '#id' ] );
		set_theme_mod( 'custom_logo', (int) $map[ $data['site']['logo'] . '#id' ] );
	}
	if ( ! empty( $map[ $data['site']['icon'] . '#id' ] ) && ! get_option( 'site_icon' ) ) {
		update_option( 'site_icon', (int) $map[ $data['site']['icon'] . '#id' ] );
	}
	$log[] = 'Set the site title, tagline, logo and icon';

	// 7. Events.
	if ( post_type_exists( 'ctc_event' ) ) {
		foreach ( $data['events'] as $ev ) {
			$dupe = get_posts(
				array(
					'post_type'   => 'ctc_event',
					'title'       => $ev['title'],
					'numberposts' => 1,
					'meta_key'    => '_ctc_event_start', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'  => $ev['start'], // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			if ( $dupe ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'ctc_event', 'post_status' => 'publish', 'post_title' => $ev['title'] ) );
			update_post_meta( $id, '_ctc_event_start', $ev['start'] );
			if ( ! empty( $ev['time'] ) ) {
				update_post_meta( $id, '_ctc_event_time', $ev['time'] );
			}
			if ( function_exists( 'ctc_sync_event_sort' ) ) {
				ctc_sync_event_sort( $id );
			}
			$log[] = 'Added event “' . $ev['title'] . '” on ' . $ev['start'];
		}
	}

	update_option( 'ctc_flush_rewrite', 1 );
	update_option( 'ctc_starter_imported', current_time( 'mysql' ) );
	return $log;
}
