<?php
/**
 * Title: Calendar
 * Slug: cornerstone/calendar
 * Categories: cornerstone-sections
 * Description: Page title, a side note about regular gatherings, and the list of upcoming events.
 * Keywords: events, calendar, schedule, what's on
 *
 * Generated from dev/src/patterns/calendar.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(72px, 9vw, 112px)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(56px, 8vw, 96px);padding-bottom:clamp(72px, 9vw, 112px)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-eyebrow-rust","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
<p class="is-style-eyebrow-rust" style="margin-bottom:0"><?php echo esc_html__( 'Section label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"clamp(40px, 6vw, 72px)"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:clamp(40px, 6vw, 72px)"><?php echo esc_html__( 'Calendar title', 'cornerstone' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"40px"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"260px"} -->
<div class="wp-block-column" style="flex-basis:260px"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|ink","width":"2px"}},"spacing":{"padding":{"top":"22px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--ink);border-top-width:2px;padding-top:22px"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Every week', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"300","lineHeight":"1.5"}},"fontSize":"fact","fontFamily":"serif"} -->
<p class="has-serif-font-family has-fact-font-size" style="font-weight:300;line-height:1.5"><?php echo esc_html__( 'Day and time', 'cornerstone' ); ?><br><?php echo esc_html__( 'Place', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'A short note about regular gatherings.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cornerstone/upcoming-events {"count":20} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
