<?php
/**
 * Appearance → Theme Options: switches and names for the built-in
 * content types. Everything else is edited in the block editor.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option defaults (design/behaviour only — no site wording).
 *
 * @return array
 */
function ctc_option_defaults() {
	return array(
		'events_enabled'  => 1,
		'events_plural'   => '',
		'events_singular' => '',
		'events_slug'     => 'events',
		'events_per_page' => 20,
	);
}

/**
 * Read an option.
 *
 * @param string $key Key.
 * @return mixed
 */
function ctc_option( $key ) {
	$opts     = get_option( 'ctc_options', array() );
	$defaults = ctc_option_defaults();
	$opts     = is_array( $opts ) ? array_merge( $defaults, $opts ) : $defaults;
	return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
}

/**
 * Register setting + menu.
 */
function ctc_options_init() {
	register_setting(
		'ctc_options',
		'ctc_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ctc_sanitize_options',
			'default'           => ctc_option_defaults(),
		)
	);
}
add_action( 'admin_init', 'ctc_options_init' );

/**
 * Sanitize options and flag a permalink refresh.
 *
 * @param array $in Raw input.
 * @return array
 */
function ctc_sanitize_options( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array(
		'events_enabled'  => empty( $in['events_enabled'] ) ? 0 : 1,
		'events_plural'   => sanitize_text_field( isset( $in['events_plural'] ) ? $in['events_plural'] : '' ),
		'events_singular' => sanitize_text_field( isset( $in['events_singular'] ) ? $in['events_singular'] : '' ),
		'events_slug'     => sanitize_title( isset( $in['events_slug'] ) && '' !== $in['events_slug'] ? $in['events_slug'] : 'events' ),
		'events_per_page' => max( 1, min( 200, absint( isset( $in['events_per_page'] ) ? $in['events_per_page'] : 20 ) ) ),
	);
	update_option( 'ctc_flush_rewrite', 1 );
	return $out;
}

/**
 * Menu entry.
 */
function ctc_options_menu() {
	add_theme_page(
		__( 'Theme Options', 'cornerstone' ),
		__( 'Theme Options', 'cornerstone' ),
		'edit_theme_options',
		'ctc-options',
		'ctc_options_page'
	);
}
add_action( 'admin_menu', 'ctc_options_menu' );

/**
 * Options page.
 */
function ctc_options_page() {
	$o = wp_parse_args( get_option( 'ctc_options', array() ), ctc_option_defaults() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Options', 'cornerstone' ); ?></h1>
		<p>
			<?php esc_html_e( 'Pages, sections, header and footer are all edited in the block editor:', 'cornerstone' ); ?>
			<a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e( 'Appearance → Editor', 'cornerstone' ); ?></a>.
			<?php esc_html_e( 'This page only controls the built-in content types.', 'cornerstone' ); ?>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ctc_options' ); ?>
			<h2><?php esc_html_e( 'Events', 'cornerstone' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable events', 'cornerstone' ); ?></th>
					<td><label><input type="checkbox" name="ctc_options[events_enabled]" value="1" <?php checked( $o['events_enabled'] ); ?> /> <?php esc_html_e( 'Adds an Events section to the admin, event pages, and the Upcoming Events block.', 'cornerstone' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="ctc-ev-plural"><?php esc_html_e( 'Name (plural)', 'cornerstone' ); ?></label></th>
					<td><input id="ctc-ev-plural" class="regular-text" name="ctc_options[events_plural]" value="<?php echo esc_attr( $o['events_plural'] ); ?>" placeholder="<?php esc_attr_e( 'Events', 'cornerstone' ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ctc-ev-singular"><?php esc_html_e( 'Name (singular)', 'cornerstone' ); ?></label></th>
					<td><input id="ctc-ev-singular" class="regular-text" name="ctc_options[events_singular]" value="<?php echo esc_attr( $o['events_singular'] ); ?>" placeholder="<?php esc_attr_e( 'Event', 'cornerstone' ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ctc-ev-slug"><?php esc_html_e( 'URL slug', 'cornerstone' ); ?></label></th>
					<td><code><?php echo esc_html( home_url( '/' ) ); ?></code><input id="ctc-ev-slug" name="ctc_options[events_slug]" value="<?php echo esc_attr( $o['events_slug'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ctc-ev-pp"><?php esc_html_e( 'Events per listing page', 'cornerstone' ); ?></label></th>
					<td><input id="ctc-ev-pp" type="number" min="1" max="200" name="ctc_options[events_per_page]" value="<?php echo esc_attr( $o['events_per_page'] ); ?>" /></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
