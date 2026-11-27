<?php
/**
 * Title: Contact
 * Slug: cornerstone/contact
 * Categories: cornerstone-sections
 * Description: Introduction and contact details beside a framed contact form.
 * Keywords: contact, email, form, address
 *
 * Generated from dev/src/patterns/contact.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(72px, 9vw, 112px)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(56px, 8vw, 96px);padding-bottom:clamp(72px, 9vw, 112px)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"88px","top":"48px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow-rust","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
<p class="is-style-eyebrow-rust" style="margin-bottom:0"><?php echo esc_html__( 'Section label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"40px"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:40px"><?php echo esc_html__( 'Get in touch', 'cornerstone' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lede"} -->
<p class="is-style-lede"><?php echo esc_html__( 'A sentence inviting people to reach out.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"is-style-row-list","style":{"spacing":{"margin":{"top":"56px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-row-list" style="margin-top:56px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"fact","fontFamily":"serif"} -->
<p class="has-serif-font-family has-fact-font-size"><?php echo esc_html__( 'Detail', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"fact","fontFamily":"serif"} -->
<p class="has-serif-font-family has-fact-font-size"><?php echo esc_html__( 'Detail', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Label', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"fact","fontFamily":"serif"} -->
<p class="has-serif-font-family has-fact-font-size"><?php echo esc_html__( 'Detail', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"440px"} -->
<div class="wp-block-column" style="flex-basis:440px"><!-- wp:cornerstone/contact-form {"style":{"border":{"color":"var:preset|color|ink","width":"1px","style":"solid"},"spacing":{"padding":{"top":"32px","right":"32px","bottom":"32px","left":"32px"}}}} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
