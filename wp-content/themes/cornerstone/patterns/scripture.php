<?php
/**
 * Title: Scripture or quote
 * Slug: cornerstone/scripture
 * Categories: cornerstone-sections, text
 * Description: A large quotation with its reference in a narrow column.
 * Keywords: verse, quote, scripture
 *
 * Generated from dev/src/patterns/scripture.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--ink);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"64px","top":"20px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"190px"} -->
<div class="wp-block-column" style="flex-basis:190px"><!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"padding":{"top":"14px"}}}} -->
<p class="is-style-eyebrow" style="padding-top:14px"><?php echo esc_html__( 'Reference', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"ctc-measure","style":{"typography":{"fontWeight":"300","lineHeight":"1.32","letterSpacing":"-0.02em"}},"fontSize":"verse","fontFamily":"serif"} -->
<p class="ctc-measure has-serif-font-family has-verse-font-size" style="font-weight:300;letter-spacing:-0.02em;line-height:1.32">“<?php echo esc_html__( 'Place a meaningful quotation here,', 'cornerstone' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-rust-color"><?php echo esc_html__( 'highlighting the phrase that matters most', 'cornerstone' ); ?></mark><?php echo esc_html__( ', and let it breathe.', 'cornerstone' ); ?>”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
