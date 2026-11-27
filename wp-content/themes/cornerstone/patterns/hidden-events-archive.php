<?php
/**
 * Title: Events listing layout
 * Slug: cornerstone/hidden-events-archive
 * Inserter: no
 *
 * Generated from dev/src/patterns/hidden-events-archive.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(72px, 9vw, 112px)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(56px, 8vw, 96px);padding-bottom:clamp(72px, 9vw, 112px)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:query-title {"type":"archive","showPrefix":false,"style":{"spacing":{"margin":{"bottom":"clamp(40px, 6vw, 72px)"}}}} /-->

<!-- wp:cornerstone/upcoming-events {"count":50,"emptyText":"<?php echo esc_attr__( 'There are no upcoming events right now.', 'cornerstone' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
