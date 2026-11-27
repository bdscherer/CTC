<?php
/**
 * Title: Text section
 * Slug: cornerstone/text-section
 * Categories: cornerstone-sections, text
 * Description: A heading and paragraphs in a comfortable reading width.
 * Keywords: text, content, paragraph
 *
 * Generated from dev/src/patterns/text-section.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Heading', 'cornerstone' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"body","fontSize":"lede"} -->
<p class="has-body-color has-text-color has-lede-font-size"><?php echo esc_html__( 'Write your text here. Add more paragraphs, lists, images or any other block.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
