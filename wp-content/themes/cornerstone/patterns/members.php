<?php
/**
 * Title: Members area
 * Slug: cornerstone/members
 * Categories: cornerstone-sections
 * Description: A list of member resources beside a sign-in box.
 * Keywords: members, login, resources
 *
 * Generated from dev/src/patterns/members.html — edit the source and run dev/build.sh.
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
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:clamp(40px, 6vw, 72px)"><?php echo esc_html__( 'Members', 'cornerstone' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"80px","top":"48px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-row-list","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-row-list"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300"}},"fontSize":"large","fontFamily":"serif"} -->
<p class="has-serif-font-family has-large-font-size" style="font-weight:300"><a href="#"><?php echo esc_html__( 'Resource title', 'cornerstone' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Tag', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300"}},"fontSize":"large","fontFamily":"serif"} -->
<p class="has-serif-font-family has-large-font-size" style="font-weight:300"><a href="#"><?php echo esc_html__( 'Resource title', 'cornerstone' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Tag', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300"}},"fontSize":"large","fontFamily":"serif"} -->
<p class="has-serif-font-family has-large-font-size" style="font-weight:300"><a href="#"><?php echo esc_html__( 'Resource title', 'cornerstone' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Tag', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"380px"} -->
<div class="wp-block-column" style="flex-basis:380px"><!-- wp:group {"className":"is-style-boxed","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-boxed"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Sign in', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:loginout {"displayLoginAsForm":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
