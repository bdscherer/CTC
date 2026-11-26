<?php
/**
 * Template helpers. All output comes from settings or post data.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render buttons from repeater rows.
 *
 * @param array  $rows  Rows with label/url/style/new_tab.
 * @param string $class Wrapper class.
 */
function ctc_buttons( $rows, $class = '' ) {
	$rows = array_filter(
		(array) $rows,
		function ( $row ) {
			return ! empty( $row['label'] ) && ! empty( $row['url'] );
		}
	);
	if ( ! $rows ) {
		return;
	}
	echo '<div class="ctc-buttons ' . esc_attr( $class ) . '">';
	foreach ( $rows as $row ) {
		ctc_button( $row['label'], $row['url'], isset( $row['style'] ) ? $row['style'] : 'primary', ! empty( $row['new_tab'] ) );
	}
	echo '</div>';
}

/**
 * Single button.
 *
 * @param string $label   Text.
 * @param string $url     URL.
 * @param string $style   Style.
 * @param bool   $new_tab New tab.
 */
function ctc_button( $label, $url, $style = 'primary', $new_tab = false ) {
	if ( '' === trim( (string) $label ) || '' === trim( (string) $url ) ) {
		return;
	}
	printf(
		'<a class="ctc-btn ctc-btn--%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $style ? $style : 'primary' ),
		esc_url( ctc_link( $url ) ),
		$new_tab ? ' target="_blank" rel="noopener"' : '',
		esc_html( $label )
	);
}

/**
 * Open a front-page section wrapper.
 *
 * @param string $key   Section key (without prefix).
 * @param string $class Extra classes.
 */
function ctc_section_open( $key, $class = '' ) {
	$sid    = 'section_' . $key;
	$bg     = ctc_mod( $sid, 'background' );
	$anchor = ctc_mod( $sid, 'anchor' );
	$image  = absint( ctc_mod( $sid, 'bg_image' ) );
	$style  = '';

	if ( 'image' === $bg && $image ) {
		$url   = wp_get_attachment_image_url( $image, 'ctc-hero' );
		$style = $url ? ' style="--ctc-section-image:url(' . esc_url( $url ) . ')"' : '';
	} elseif ( 'image' === $bg ) {
		$bg = 'dark';
	}

	$classes = array(
		'ctc-section',
		'ctc-section--' . $key,
		'ctc-bg--' . ( $bg ? $bg : 'default' ),
		'ctc-space--' . ctc_mod( $sid, 'spacing' ),
		$class,
	);

	printf(
		'<section %1$sclass="%2$s"%3$s><div class="ctc-container">',
		$anchor ? 'id="' . esc_attr( $anchor ) . '" ' : '',
		esc_attr( implode( ' ', array_filter( $classes ) ) ),
		$style // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	);
}

/**
 * Close a section wrapper.
 */
function ctc_section_close() {
	echo '</div></section>';
}

/**
 * Section eyebrow / heading / intro.
 *
 * @param string $key Section key.
 */
function ctc_section_header( $key ) {
	$sid     = 'section_' . $key;
	$eyebrow = ctc_mod( $sid, 'eyebrow' );
	$title   = ctc_mod( $sid, 'title' );
	$intro   = ctc_mod( $sid, 'intro' );
	if ( ! $eyebrow && ! $title && ! $intro ) {
		return;
	}
	echo '<header class="ctc-section__header ctc-align--' . esc_attr( ctc_mod( $sid, 'align' ) ) . '">';
	if ( $eyebrow ) {
		echo '<p class="ctc-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	if ( $title ) {
		echo '<h2 class="ctc-section__title">' . esc_html( $title ) . '</h2>';
	}
	if ( $intro ) {
		echo '<div class="ctc-section__intro">' . wp_kses_post( wpautop( $intro ) ) . '</div>';
	}
	echo '</header>';
}

/**
 * "View all" style button at the end of a section.
 *
 * @param string $key         Section key.
 * @param string $default_url Fallback URL.
 */
function ctc_section_footer_button( $key, $default_url = '' ) {
	$sid   = 'section_' . $key;
	$label = ctc_mod( $sid, 'button_label' );
	$url   = ctc_mod( $sid, 'button_url' );
	$url   = $url ? $url : $default_url;
	if ( $label && $url ) {
		echo '<div class="ctc-section__footer ctc-align--' . esc_attr( ctc_mod( $sid, 'align' ) ) . '">';
		ctc_button( $label, $url, 'outline' );
		echo '</div>';
	}
}

/**
 * Render the ordered, enabled front-page sections.
 */
function ctc_render_front_sections() {
	$order = array_filter( explode( ',', (string) ctc_mod( 'front_order', 'order' ) ) );
	foreach ( array_keys( ctc_front_sections() ) as $key ) {
		if ( ! in_array( $key, $order, true ) ) {
			$order[] = $key;
		}
	}
	foreach ( $order as $key ) {
		if ( ! ctc_mod( 'section_' . $key, 'enabled' ) ) {
			continue;
		}
		$template = 0 === strpos( $key, 'page_' ) ? 'page' : $key;
		if ( locate_template( 'template-parts/sections/' . $template . '.php' ) ) {
			get_template_part( 'template-parts/sections/' . $template, null, array( 'key' => $key ) );
		}
		do_action( 'ctc_after_front_section', $key );
	}
}

/**
 * Social links list.
 *
 * @param string $class Wrapper class.
 */
function ctc_social_links( $class = '' ) {
	$links = array_filter(
		ctc_rows( 'social', 'links' ),
		function ( $row ) {
			return ! empty( $row['url'] );
		}
	);
	if ( ! $links ) {
		return;
	}
	$networks = ctc_social_networks();
	echo '<ul class="ctc-social ' . esc_attr( $class ) . '">';
	foreach ( $links as $row ) {
		$network = isset( $row['network'] ) ? $row['network'] : 'link';
		$label   = ! empty( $row['label'] ) ? $row['label'] : ( isset( $networks[ $network ] ) ? $networks[ $network ] : '' );
		$url     = $row['url'];
		$external = 0 === strpos( $url, 'http' );
		printf(
			'<li><a href="%1$s"%2$s>%3$s<span class="screen-reader-text">%4$s</span></a></li>',
			esc_url( ctc_link( $url ) ),
			$external ? ' target="_blank" rel="noopener me"' : '',
			ctc_icon( $network ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Contact details list.
 *
 * @param bool $labels Show labels.
 */
function ctc_contact_details( $labels = true ) {
	$address = ctc_address_html();
	$phone   = trim( (string) ctc_mod( 'contact', 'phone' ) );
	$email   = trim( (string) ctc_mod( 'contact', 'email' ) );
	$extra   = ctc_mod( 'contact', 'extra' );
	if ( ! $address && ! $phone && ! $email && ! $extra ) {
		return;
	}
	echo '<ul class="ctc-contact">';
	if ( $address ) {
		$q = ctc_map_query();
		echo '<li>' . ctc_icon( 'pin' ) . '<div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $labels && ctc_text( 'address_label' ) ) {
			echo '<strong class="ctc-contact__label">' . esc_html( ctc_text( 'address_label' ) ) . '</strong>';
		}
		echo '<address>' . $address . '</address>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
		if ( $q && ctc_text( 'directions_label' ) ) {
			echo '<a class="ctc-contact__directions" href="' . esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $q ) ) . '" target="_blank" rel="noopener">' . esc_html( ctc_text( 'directions_label' ) ) . '</a>';
		}
		echo '</div></li>';
	}
	if ( $phone ) {
		echo '<li>' . ctc_icon( 'phone' ) . '<div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $labels && ctc_text( 'phone_label' ) ) {
			echo '<strong class="ctc-contact__label">' . esc_html( ctc_text( 'phone_label' ) ) . '</strong>';
		}
		echo '<a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></div></li>';
	}
	if ( $email ) {
		echo '<li>' . ctc_icon( 'email' ) . '<div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $labels && ctc_text( 'email_label' ) ) {
			echo '<strong class="ctc-contact__label">' . esc_html( ctc_text( 'email_label' ) ) . '</strong>';
		}
		echo '<a href="' . esc_url( 'mailto:' . antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></div></li>';
	}
	if ( $extra ) {
		echo '<li class="ctc-contact__extra">' . wp_kses_post( wpautop( $extra ) ) . '</li>';
	}
	echo '</ul>';
}

/**
 * Google Maps iframe (no API key needed).
 *
 * @param int $zoom Zoom.
 */
function ctc_map_embed( $zoom = 15 ) {
	$q = ctc_map_query();
	if ( ! $q ) {
		return;
	}
	$src = 'https://maps.google.com/maps?q=' . rawurlencode( $q ) . '&z=' . absint( $zoom ) . '&output=embed';
	echo '<div class="ctc-map"><iframe src="' . esc_url( $src ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="' . esc_attr( $q ) . '"></iframe></div>';
}

/**
 * Human-readable event date string.
 *
 * @param int|null $post_id Post.
 * @return string
 */
function ctc_event_date_string( $post_id = null ) {
	$start = ctc_meta( 'event_start', $post_id );
	$end   = ctc_meta( 'event_end', $post_id );
	if ( ! $start ) {
		return '';
	}
	$format = trim( (string) ctc_mod( 'cpt_event', 'date_format' ) );
	$format = $format ? $format : get_option( 'date_format' );
	$tz     = wp_timezone();
	$s      = date_create_immutable( $start, $tz );
	$out    = $s ? wp_date( $format, $s->getTimestamp(), $tz ) : $start;
	if ( $end && $end !== $start ) {
		$e = date_create_immutable( $end, $tz );
		if ( $e ) {
			$out .= ' – ' . wp_date( $format, $e->getTimestamp(), $tz );
		}
	}
	return $out;
}

/**
 * Month/day badge parts for an event.
 *
 * @param int|null $post_id Post.
 * @return array|null [ month, day ]
 */
function ctc_event_badge( $post_id = null ) {
	$start = ctc_meta( 'event_start', $post_id );
	$d     = $start ? date_create_immutable( $start, wp_timezone() ) : false;
	if ( ! $d ) {
		return null;
	}
	return array( wp_date( 'M', $d->getTimestamp(), wp_timezone() ), wp_date( 'j', $d->getTimestamp(), wp_timezone() ) );
}

/**
 * Post meta line (date, author).
 */
function ctc_post_meta() {
	$parts = array();
	if ( ctc_mod( 'layout', 'show_date' ) ) {
		$parts[] = '<time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time>';
	}
	if ( ctc_mod( 'layout', 'show_author' ) && 'post' === get_post_type() ) {
		$by      = ctc_text( 'by_label' );
		$parts[] = '<span class="ctc-meta__author">' . ( $by ? esc_html( $by ) . ' ' : '' ) . esc_html( get_the_author() ) . '</span>';
	}
	if ( $parts ) {
		echo '<p class="ctc-meta">' . implode( '<span class="ctc-meta__sep" aria-hidden="true">·</span>', $parts ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Sermon meta (speaker, scripture, series).
 *
 * @param int|null $post_id Post.
 */
function ctc_sermon_meta( $post_id = null ) {
	$post_id   = $post_id ? $post_id : get_the_ID();
	$speaker   = ctc_meta( 'sermon_speaker', $post_id );
	$scripture = ctc_meta( 'sermon_scripture', $post_id );
	$series    = get_the_term_list( $post_id, 'ctc_series', '', ', ' );
	$items     = array();
	if ( $speaker ) {
		$items[] = array( 'user', ctc_text( 'speaker_label' ), esc_html( $speaker ) );
	}
	if ( $scripture ) {
		$items[] = array( 'book', ctc_text( 'scripture_label' ), esc_html( $scripture ) );
	}
	if ( $series && ! is_wp_error( $series ) ) {
		$items[] = array( 'layers', ctc_text( 'series_label' ), $series );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="ctc-detail-list">';
	foreach ( $items as $item ) {
		echo '<li>' . ctc_icon( $item[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $item[1] ) {
			echo '<span class="screen-reader-text">' . esc_html( $item[1] ) . ': </span>';
		}
		echo '<span>' . wp_kses_post( $item[2] ) . '</span></li>';
	}
	echo '</ul>';
}

/**
 * Event meta (date, time, location).
 *
 * @param int|null $post_id Post.
 * @param bool     $full    Include address.
 */
function ctc_event_meta( $post_id = null, $full = false ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$date     = ctc_event_date_string( $post_id );
	$time     = ctc_meta( 'event_time', $post_id );
	$recur    = ctc_meta( 'event_recurrence', $post_id );
	$location = ctc_meta( 'event_location', $post_id );
	$address  = ctc_meta( 'event_address', $post_id );
	$items    = array();
	if ( $date ) {
		$items[] = array( 'calendar', ctc_text( 'date_label' ), esc_html( $date . ( $recur ? ' · ' . $recur : '' ) ) );
	} elseif ( $recur ) {
		$items[] = array( 'calendar', ctc_text( 'date_label' ), esc_html( $recur ) );
	}
	if ( $time ) {
		$items[] = array( 'clock', ctc_text( 'time_label' ), esc_html( $time ) );
	}
	if ( $location || ( $full && $address ) ) {
		$loc = esc_html( $location );
		if ( $full && $address ) {
			$loc .= ( $loc ? '<br />' : '' ) . nl2br( esc_html( $address ) );
			$loc .= '<br /><a href="' . esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( preg_replace( '/\s+/', ' ', $address ) ) ) . '" target="_blank" rel="noopener">' . esc_html( ctc_text( 'directions_label' ) ) . '</a>';
		}
		$items[] = array( 'pin', ctc_text( 'location_label' ), $loc );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="ctc-detail-list">';
	foreach ( $items as $item ) {
		echo '<li>' . ctc_icon( $item[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $item[1] ) {
			echo '<span class="screen-reader-text">' . esc_html( $item[1] ) . ': </span>';
		}
		echo '<span>' . wp_kses_post( $item[2] ) . '</span></li>';
	}
	echo '</ul>';
}

/**
 * Page/archive banner header.
 *
 * @param string $title    Title.
 * @param string $intro    Intro HTML.
 * @param int    $image_id Background image.
 * @param string $eyebrow  Small label.
 */
function ctc_page_header( $title, $intro = '', $image_id = 0, $eyebrow = '' ) {
	$style = ctc_mod( 'layout', 'page_header' );
	if ( 'none' === $style ) {
		echo '<h1 class="screen-reader-text">' . wp_kses_post( $title ) . '</h1>';
		return;
	}
	$bg = '';
	if ( 'banner' === $style && $image_id ) {
		$url = wp_get_attachment_image_url( $image_id, 'ctc-hero' );
		$bg  = $url ? ' style="--ctc-section-image:url(' . esc_url( $url ) . ')"' : '';
	}
	echo '<header class="ctc-page-header ctc-page-header--' . esc_attr( $style ) . ( $bg ? ' has-image' : '' ) . '"' . $bg . '><div class="ctc-container">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $eyebrow ) {
		echo '<p class="ctc-eyebrow">' . wp_kses_post( $eyebrow ) . '</p>';
	}
	echo '<h1 class="ctc-page-header__title">' . wp_kses_post( $title ) . '</h1>';
	if ( $intro ) {
		echo '<div class="ctc-page-header__intro">' . wp_kses_post( wpautop( $intro ) ) . '</div>';
	}
	echo '</div></header>';
}

/**
 * Archive pagination.
 */
function ctc_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => ctc_icon( 'arrow-left' ) . '<span>' . esc_html( ctc_text( 'posts_next' ) ) . '</span>',
			'next_text' => '<span>' . esc_html( ctc_text( 'posts_prev' ) ) . '</span>' . ctc_icon( 'arrow-right' ),
		)
	);
}

/**
 * Header for a content-type archive, using Customizer text.
 *
 * @param string $type Type key.
 */
function ctc_cpt_archive_header( $type ) {
	$title = trim( (string) ctc_mod( 'cpt_' . $type, 'archive_title' ) );
	ctc_page_header(
		$title ? $title : ctc_cpt_name( $type ),
		ctc_mod( 'cpt_' . $type, 'archive_intro' ),
		absint( ctc_mod( 'cpt_' . $type, 'archive_image' ) )
	);
}

/**
 * Archive URL for a theme content type.
 *
 * @param string $type Type key.
 * @return string
 */
function ctc_cpt_archive_url( $type ) {
	if ( ! ctc_cpt_enabled( $type ) ) {
		return '';
	}
	$url = get_post_type_archive_link( ctc_post_type( $type ) );
	return $url ? $url : '';
}

/**
 * Card link for a ministry (external link wins).
 *
 * @param int|null $post_id Post.
 * @return string
 */
function ctc_ministry_url( $post_id = null ) {
	$ext = ctc_meta( 'ministry_link', $post_id );
	return $ext ? $ext : get_permalink( $post_id );
}

/**
 * Inline media (video/audio) for a sermon.
 *
 * @param int|null $post_id Post.
 */
function ctc_sermon_media( $post_id = null ) {
	$video = ctc_meta( 'sermon_video', $post_id );
	$audio = ctc_meta( 'sermon_audio', $post_id );
	if ( $video ) {
		$embed = wp_oembed_get( $video );
		if ( $embed ) {
			echo '<div class="ctc-embed">' . $embed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed providers are whitelisted.
		} elseif ( preg_match( '/\.(mp4|webm|ogv)(\?.*)?$/i', $video ) ) {
			echo '<div class="ctc-embed">' . wp_video_shortcode( array( 'src' => $video ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
	if ( $audio ) {
		echo '<div class="ctc-audio">' . wp_audio_shortcode( array( 'src' => $audio ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Sermon action buttons (watch/listen/notes).
 *
 * @param int|null $post_id Post.
 * @param bool     $link_to_post Link watch/listen to the sermon page rather than files.
 */
function ctc_sermon_actions( $post_id = null, $link_to_post = true ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$video   = ctc_meta( 'sermon_video', $post_id );
	$audio   = ctc_meta( 'sermon_audio', $post_id );
	$notes   = ctc_meta( 'sermon_notes', $post_id );
	$out     = '';
	if ( $video && ctc_text( 'watch_label' ) ) {
		$out .= '<a class="ctc-chip" href="' . esc_url( $link_to_post ? get_permalink( $post_id ) : $video ) . '">' . ctc_icon( 'play' ) . esc_html( ctc_text( 'watch_label' ) ) . '</a>';
	}
	if ( $audio && ctc_text( 'listen_label' ) ) {
		$out .= '<a class="ctc-chip" href="' . esc_url( $link_to_post ? get_permalink( $post_id ) . '#listen' : $audio ) . '">' . ctc_icon( 'headphones' ) . esc_html( ctc_text( 'listen_label' ) ) . '</a>';
	}
	if ( $notes && ctc_text( 'notes_label' ) ) {
		$out .= '<a class="ctc-chip" href="' . esc_url( $notes ) . '" target="_blank" rel="noopener">' . ctc_icon( 'file' ) . esc_html( ctc_text( 'notes_label' ) ) . '</a>';
	}
	if ( $out ) {
		echo '<div class="ctc-chips">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Basic schema.org Organization data from settings.
 */
function ctc_schema_markup() {
	if ( ! is_front_page() ) {
		return;
	}
	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => apply_filters( 'ctc_schema_type', 'Church' ),
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	);
	if ( get_bloginfo( 'description' ) ) {
		$data['description'] = get_bloginfo( 'description' );
	}
	if ( has_custom_logo() ) {
		$data['logo'] = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}
	if ( ctc_mod( 'contact', 'address' ) ) {
		$data['address'] = preg_replace( '/\s+/', ' ', ctc_mod( 'contact', 'address' ) );
	}
	if ( ctc_mod( 'contact', 'phone' ) ) {
		$data['telephone'] = ctc_mod( 'contact', 'phone' );
	}
	if ( ctc_mod( 'contact', 'email' ) ) {
		$data['email'] = ctc_mod( 'contact', 'email' );
	}
	$same = array();
	foreach ( ctc_rows( 'social', 'links' ) as $row ) {
		if ( ! empty( $row['url'] ) && 0 === strpos( $row['url'], 'http' ) ) {
			$same[] = $row['url'];
		}
	}
	if ( $same ) {
		$data['sameAs'] = $same;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ctc_schema_markup' );
