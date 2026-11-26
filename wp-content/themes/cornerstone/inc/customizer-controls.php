<?php
/**
 * Custom Customizer controls.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Repeater: stores a JSON array of rows. UI is built in customizer-controls.js.
 */
class CTC_Repeater_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'ctc_repeater';

	/**
	 * Sub-field definitions.
	 *
	 * @var array
	 */
	public $fields = array();

	/**
	 * Maximum rows (0 = unlimited).
	 *
	 * @var int
	 */
	public $max = 0;

	/**
	 * Pass definitions to JS.
	 */
	public function to_json() {
		parent::to_json();
		$fields = array();
		foreach ( $this->fields as $key => $def ) {
			$fields[] = array(
				'key'     => $key,
				'type'    => $def['type'],
				'label'   => $def['label'],
				'choices' => isset( $def['choices'] ) ? $def['choices'] : null,
			);
		}
		$this->json['fields'] = $fields;
		$this->json['max']    = $this->max;
	}

	/**
	 * Markup shell.
	 */
	public function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<div class="ctc-repeater" data-control="<?php echo esc_attr( $this->id ); ?>">
			<ul class="ctc-repeater__rows"></ul>
			<button type="button" class="button ctc-repeater__add"></button>
		</div>
		<?php
	}
}

/**
 * Sortable list of front-page sections. Stores a comma-separated string.
 */
class CTC_Sortable_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'ctc_sortable';

	/**
	 * Markup.
	 */
	public function render_content() {
		$order = array_filter( explode( ',', (string) $this->value() ) );
		foreach ( array_keys( $this->choices ) as $key ) {
			if ( ! in_array( $key, $order, true ) ) {
				$order[] = $key;
			}
		}
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<ul class="ctc-sortable">
			<?php
			foreach ( $order as $key ) :
				if ( ! isset( $this->choices[ $key ] ) ) {
					continue;
				}
				?>
				<li data-key="<?php echo esc_attr( $key ); ?>">
					<span class="dashicons dashicons-menu" aria-hidden="true"></span>
					<span class="ctc-sortable__label"><?php echo esc_html( $this->choices[ $key ] ); ?></span>
					<button type="button" class="button-link ctc-sortable__edit" data-section="<?php echo esc_attr( 'ctc_section_' . $key ); ?>">
						<span class="dashicons dashicons-edit" aria-hidden="true"></span>
						<span class="screen-reader-text"><?php esc_html_e( 'Edit section', 'cornerstone' ); ?></span>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<input type="hidden" class="ctc-sortable__value" <?php $this->link(); ?> value="<?php echo esc_attr( implode( ',', $order ) ); ?>" />
		<?php
	}
}
