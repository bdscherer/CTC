<?php
/**
 * Contact Form block render.
 *
 * @package Cornerstone
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$ctc_post_id   = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_queried_object_id();
$ctc_recipient = is_email( $attributes['recipient'] ) ? $attributes['recipient'] : '';
$ctc_form_id   = 'ctc-form-' . substr( md5( $ctc_post_id . '|' . $ctc_recipient ), 0, 8 );

// Remember the recipient server-side so it is never taken from the request.
$ctc_map = get_option( 'ctc_contact_recipients', array() );
$ctc_map = is_array( $ctc_map ) ? $ctc_map : array();
$ctc_key = sanitize_key( $ctc_form_id );
if ( ( $ctc_map[ $ctc_key ] ?? null ) !== $ctc_recipient ) {
	$ctc_map[ $ctc_key ] = $ctc_recipient;
	update_option( 'ctc_contact_recipients', $ctc_map, false );
}

$ctc_l = array(
	'name'    => ctc_label( $attributes['nameLabel'], __( 'Name', 'cornerstone' ) ),
	'email'   => ctc_label( $attributes['emailLabel'], __( 'Email', 'cornerstone' ) ),
	'phone'   => ctc_label( $attributes['phoneLabel'], __( 'Phone', 'cornerstone' ) ),
	'message' => ctc_label( $attributes['messageLabel'], __( 'Message', 'cornerstone' ) ),
	'button'  => ctc_label( $attributes['buttonLabel'], __( 'Send', 'cornerstone' ) ),
	'success' => ctc_label( $attributes['successText'], __( 'Thank you — your message has been sent.', 'cornerstone' ) ),
	'error'   => ctc_label( $attributes['errorText'], __( 'Please fill in your name, a valid email and a message.', 'cornerstone' ) ),
);

// phpcs:disable WordPress.Security.NonceVerification.Recommended
$ctc_sent  = isset( $_GET['ctc_sent'] ) && sanitize_key( wp_unslash( $_GET['ctc_sent'] ) ) === $ctc_key;
$ctc_error = isset( $_GET['ctc_error'] ) && sanitize_key( wp_unslash( $_GET['ctc_error'] ) ) === $ctc_key;
// phpcs:enable

$ctc_wrapper = get_block_wrapper_attributes( array( 'class' => 'ctc-form', 'id' => $ctc_key ) );
?>
<div <?php echo $ctc_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $ctc_sent ) : ?>
		<p class="ctc-form__notice ctc-form__notice--ok" role="status"><?php echo esc_html( $ctc_l['success'] ); ?></p>
	<?php else : ?>
		<?php if ( $ctc_error ) : ?>
			<p class="ctc-form__notice ctc-form__notice--error" role="alert"><?php echo esc_html( $ctc_l['error'] ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( get_permalink( $ctc_post_id ) ? get_permalink( $ctc_post_id ) : home_url( '/' ) ); ?>">
			<input type="hidden" name="ctc_contact" value="<?php echo esc_attr( $ctc_key ); ?>" />
			<?php wp_nonce_field( 'ctc_contact_' . $ctc_key, '_ctc_contact_nonce', true ); ?>
			<label class="ctc-form__field"><span><?php echo esc_html( $ctc_l['name'] ); ?></span>
				<input type="text" name="ctc_name" required autocomplete="name" />
			</label>
			<label class="ctc-form__field"><span><?php echo esc_html( $ctc_l['email'] ); ?></span>
				<input type="email" name="ctc_email" required autocomplete="email" />
			</label>
			<?php if ( ! empty( $attributes['showPhone'] ) ) : ?>
				<label class="ctc-form__field"><span><?php echo esc_html( $ctc_l['phone'] ); ?></span>
					<input type="tel" name="ctc_phone" autocomplete="tel" />
				</label>
			<?php endif; ?>
			<label class="ctc-form__field"><span><?php echo esc_html( $ctc_l['message'] ); ?></span>
				<textarea name="ctc_message" rows="5" required></textarea>
			</label>
			<label class="ctc-form__hp" aria-hidden="true">Website <input type="text" name="ctc_website" tabindex="-1" autocomplete="off" /></label>
			<button type="submit" class="ctc-form__submit wp-element-button"><?php echo esc_html( $ctc_l['button'] ); ?></button>
			<?php if ( '' !== trim( (string) $attributes['note'] ) ) : ?>
				<p class="ctc-form__note"><?php echo esc_html( $attributes['note'] ); ?></p>
			<?php endif; ?>
		</form>
	<?php endif; ?>
</div>
