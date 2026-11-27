<?php
/**
 * Title: Dark statement band
 * Slug: cornerstone/cta-dark
 * Categories: cornerstone-sections, call-to-action
 * Description: A dark band with a large statement and buttons.
 * Keywords: cta, statement, dark, banner
 *
 * Generated from dev/src/patterns/cta-dark.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-ink-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"ctc-measure","style":{"typography":{"letterSpacing":"-0.025em","lineHeight":"1.12"}},"fontSize":"verse"} -->
<h2 class="wp-block-heading ctc-measure has-verse-font-size" style="letter-spacing:-0.025em;line-height:1.12"><?php echo esc_html__( 'A short statement with', 'cornerstone' ); ?> <em><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-peach-dark-color"><?php echo esc_html__( 'emphasis', 'cornerstone' ); ?></mark></em></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Button text', 'cornerstone' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
