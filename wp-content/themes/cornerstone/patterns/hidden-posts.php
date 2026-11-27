<?php
/**
 * Title: Post list
 * Slug: cornerstone/hidden-posts
 * Inserter: no
 *
 * Generated from dev/src/patterns/hidden-posts.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:query {"queryId":1,"query":{"inherit":true,"perPage":10},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:26px;padding-bottom:26px"><!-- wp:post-date /-->

<!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"top":"6px","bottom":"10px"}}},"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"textColor":"body"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"is-style-lede"} -->
<p class="is-style-lede"><?php echo esc_html__( 'Nothing found.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
