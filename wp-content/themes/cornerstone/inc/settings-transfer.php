<?php
/**
 * Export / import all theme settings as JSON (Appearance → Theme Settings).
 *
 * Useful for moving a configured site between staging and live, or keeping
 * a backup before big changes.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin page.
 */
function ctc_transfer_menu() {
	add_theme_page(
		__( 'Theme Settings Export / Import', 'cornerstone' ),
		__( 'Theme Settings', 'cornerstone' ),
		'edit_theme_options',
		'ctc-settings',
		'ctc_transfer_page'
	);
}
add_action( 'admin_menu', 'ctc_transfer_menu' );

/**
 * Collect exportable settings.
 *
 * @return array
 */
function ctc_export_data() {
	$out = array();
	foreach ( ctc_fields_by_section() as $section => $fields ) {
		foreach ( $fields as $field => $def ) {
			$id  = ctc_setting_id( $section, $field );
			$val = get_theme_mod( $id, null );
			if ( null !== $val ) {
				$out[ $id ] = $val;
			}
		}
	}
	return array(
		'theme'    => 'cornerstone',
		'version'  => CTC_VERSION,
		'settings' => $out,
	);
}

/**
 * Handle download/upload.
 */
function ctc_transfer_handle() {
	if ( ! isset( $_POST['ctc_transfer_action'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'ctc_transfer' );

	$action = sanitize_key( wp_unslash( $_POST['ctc_transfer_action'] ) );

	if ( 'export' === $action ) {
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=cornerstone-settings-' . gmdate( 'Y-m-d' ) . '.json' );
		echo wp_json_encode( ctc_export_data(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		exit;
	}

	if ( 'import' === $action ) {
		$count = 0;
		if ( ! empty( $_FILES['ctc_file']['tmp_name'] ) && is_uploaded_file( $_FILES['ctc_file']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$data = json_decode( (string) file_get_contents( $_FILES['ctc_file']['tmp_name'] ), true ); // phpcs:ignore
			if ( is_array( $data ) && isset( $data['settings'] ) && is_array( $data['settings'] ) ) {
				foreach ( ctc_fields_by_section() as $section => $fields ) {
					foreach ( $fields as $field => $def ) {
						$id = ctc_setting_id( $section, $field );
						if ( array_key_exists( $id, $data['settings'] ) ) {
							set_theme_mod( $id, ctc_sanitize_value( $data['settings'][ $id ], $def ) );
							++$count;
						}
					}
				}
				update_option( 'ctc_flush_rewrite', 1 );
			}
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'ctc-settings', 'imported' => $count ), admin_url( 'themes.php' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'ctc_transfer_handle' );

/**
 * Page markup.
 */
function ctc_transfer_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Settings Export / Import', 'cornerstone' ); ?></h1>
		<?php if ( isset( $_GET['imported'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success"><p>
				<?php
				/* translators: %d: number of settings. */
				printf( esc_html__( 'Imported %d settings.', 'cornerstone' ), absint( $_GET['imported'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
				?>
			</p></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'All theme content and design is edited in Appearance → Customize. Use this page to back up those settings or copy them to another site. Images are referenced by media ID, so copy your media library too when moving sites.', 'cornerstone' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open the Customizer', 'cornerstone' ); ?></a></p>

		<h2><?php esc_html_e( 'Export', 'cornerstone' ); ?></h2>
		<form method="post">
			<?php wp_nonce_field( 'ctc_transfer' ); ?>
			<input type="hidden" name="ctc_transfer_action" value="export" />
			<?php submit_button( __( 'Download settings file', 'cornerstone' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Import', 'cornerstone' ); ?></h2>
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'ctc_transfer' ); ?>
			<input type="hidden" name="ctc_transfer_action" value="import" />
			<input type="file" name="ctc_file" accept="application/json,.json" required />
			<?php submit_button( __( 'Import settings', 'cornerstone' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}
