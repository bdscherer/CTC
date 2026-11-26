<?php
/**
 * Search form.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;

$ctc_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $ctc_id ); ?>" class="screen-reader-text"><?php echo esc_html( ctc_text( 'search_label' ) ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ctc_id ); ?>" class="search-form__input" placeholder="<?php echo esc_attr( ctc_text( 'search_placeholder' ) ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="search-form__button">
		<?php echo ctc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="<?php echo ctc_text( 'search_button' ) ? 'search-form__label' : 'screen-reader-text'; ?>"><?php echo esc_html( ctc_text( 'search_button' ) ? ctc_text( 'search_button' ) : ctc_text( 'search_label' ) ); ?></span>
	</button>
</form>
