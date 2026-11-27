<?php
/**
 * Custom blocks (server-rendered, no build step) and the contact form handler.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register blocks found in /blocks.
 */
function ctc_register_blocks() {
	foreach ( glob( CTC_DIR . '/blocks/*/block.json' ) as $file ) {
		register_block_type( dirname( $file ) );
	}
}
add_action( 'init', 'ctc_register_blocks' );

/**
 * Generic fallback label (used only when a block attribute is left empty).
 *
 * @param string $value   Attribute value.
 * @param string $default Fallback.
 * @return string
 */
function ctc_label( $value, $default ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	return '' !== $value ? $value : $default;
}

/**
 * Handle contact form submissions.
 */
function ctc_handle_contact() {
	if ( empty( $_POST['ctc_contact'] ) || ! isset( $_POST['_ctc_contact_nonce'] ) ) {
		return;
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'ctc_sent', 'ctc_error' ), $back );
	$form = sanitize_key( wp_unslash( $_POST['ctc_contact'] ) );

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_ctc_contact_nonce'] ) ), 'ctc_contact_' . $form ) ) {
		wp_safe_redirect( add_query_arg( 'ctc_error', $form, $back ) . '#' . $form );
		exit;
	}

	// Honeypot: bots fill every field.
	if ( ! empty( $_POST['ctc_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'ctc_sent', $form, $back ) . '#' . $form );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( isset( $_POST['ctc_name'] ) ? $_POST['ctc_name'] : '' ) );
	$email   = sanitize_email( wp_unslash( isset( $_POST['ctc_email'] ) ? $_POST['ctc_email'] : '' ) );
	$phone   = sanitize_text_field( wp_unslash( isset( $_POST['ctc_phone'] ) ? $_POST['ctc_phone'] : '' ) );
	$message = sanitize_textarea_field( wp_unslash( isset( $_POST['ctc_message'] ) ? $_POST['ctc_message'] : '' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'ctc_error', $form, $back ) . '#' . $form );
		exit;
	}

	// Light rate limit per IP.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ctc_contact_' . md5( $ip );
	if ( get_transient( $key ) ) {
		wp_safe_redirect( add_query_arg( 'ctc_sent', $form, $back ) . '#' . $form );
		exit;
	}
	set_transient( $key, 1, MINUTE_IN_SECONDS );

	// Recipient is stored server-side per form (never trusted from the request).
	$recipients = get_option( 'ctc_contact_recipients', array() );
	$to         = isset( $recipients[ $form ] ) && is_email( $recipients[ $form ] ) ? $recipients[ $form ] : get_option( 'admin_email' );

	$body = $message . "\n\n—\n" . $name . "\n" . $email . ( $phone ? "\n" . $phone : '' ) . "\n" . $back;
	/* translators: 1: site name, 2: sender name. */
	$subject = sprintf( __( '[%1$s] Message from %2$s', 'cornerstone' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
	wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	do_action( 'ctc_contact_submitted', compact( 'name', 'email', 'phone', 'message', 'form' ) );

	wp_safe_redirect( add_query_arg( 'ctc_sent', $form, $back ) . '#' . $form );
	exit;
}
add_action( 'init', 'ctc_handle_contact', 20 );
