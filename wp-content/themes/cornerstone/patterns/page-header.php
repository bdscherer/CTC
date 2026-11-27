<?php
/**
 * Title: Page header
 * Slug: cornerstone/page-header
 * Categories: cornerstone-sections, header
 * Description: Small label, large page title with an emphasised word, and an introduction.
 * Keywords: title, intro, heading
 *
 * Generated from dev/src/patterns/page-header.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(48px, 7vw, 88px)"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--ink);border-bottom-width:1px;padding-top:clamp(56px, 8vw, 96px);padding-bottom:clamp(48px, 7vw, 88px)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-eyebrow-rust","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
<p class="is-style-eyebrow-rust" style="margin-bottom:0"><?php echo esc_html__( 'Section label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ctc-measure-title","style":{"spacing":{"margin":{"top":"0"}}}} -->
<h1 class="wp-block-heading ctc-measure-title" style="margin-top:0"><?php echo esc_html__( 'Page title with an', 'cornerstone' ); ?> <em><?php echo esc_html__( 'emphasised', 'cornerstone' ); ?></em> <?php echo esc_html__( 'word', 'cornerstone' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lede","style":{"spacing":{"margin":{"top":"44px"}}}} -->
<p class="is-style-lede" style="margin-top:44px"><?php echo esc_html__( 'Introduce the page in a few sentences. Keep it warm and simple.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
