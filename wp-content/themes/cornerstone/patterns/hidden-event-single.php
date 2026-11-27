<?php
/**
 * Title: Event page layout
 * Slug: cornerstone/hidden-event-single
 * Inserter: no
 *
 * Generated from dev/src/patterns/hidden-event-single.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(48px, 7vw, 88px)"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--ink);border-bottom-width:1px;padding-top:clamp(56px, 8vw, 96px);padding-bottom:clamp(48px, 7vw, 88px)"><!-- wp:post-title {"level":1,"align":"wide"} /-->

<!-- wp:post-excerpt {"className":"is-style-lede alignwide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"88px","top":"40px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:post-featured-image {"style":{"spacing":{"margin":{"bottom":"32px"}}}} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"400px"} -->
<div class="wp-block-column" style="flex-basis:400px"><!-- wp:cornerstone/event-details {"dateLabel":"<?php echo esc_attr__( 'Date', 'cornerstone' ); ?>","timeLabel":"<?php echo esc_attr__( 'Time', 'cornerstone' ); ?>","locationLabel":"<?php echo esc_attr__( 'Where', 'cornerstone' ); ?>","directionsLabel":"<?php echo esc_attr__( 'Get directions', 'cornerstone' ); ?>"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
