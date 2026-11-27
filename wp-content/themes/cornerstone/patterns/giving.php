<?php
/**
 * Title: Giving
 * Slug: cornerstone/giving
 * Categories: cornerstone-sections, call-to-action
 * Description: Heading and explanation beside a framed box with amount buttons and give-once / give-monthly links.
 * Keywords: give, donate, donations, tithe
 *
 * Generated from dev/src/patterns/giving.html — edit the source and run dev/build.sh.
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

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0"}},"typography":{"fontSize":"clamp(42px, 5.4vw, 82px)"}}} -->
<h1 class="wp-block-heading" style="margin-top:0;font-size:clamp(42px, 5.4vw, 82px)"><?php echo esc_html__( 'A heading about', 'cornerstone' ); ?> <em><?php echo esc_html__( 'generosity', 'cornerstone' ); ?></em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lede","style":{"spacing":{"margin":{"top":"40px"}}}} -->
<p class="is-style-lede" style="margin-top:40px"><?php echo esc_html__( 'Explain why and how people can give.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-size:14px"><?php echo esc_html__( 'A smaller note — for example about receipts or other ways to give.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"400px"} -->
<div class="wp-block-column" style="flex-basis:400px"><!-- wp:group {"className":"is-style-boxed","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-boxed"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Choose an amount', 'cornerstone' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"8px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-amount"} -->
<div class="wp-block-button is-style-amount"><a class="wp-block-button__link wp-element-button">25</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-amount"} -->
<div class="wp-block-button is-style-amount"><a class="wp-block-button__link wp-element-button">50</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-amount"} -->
<div class="wp-block-button is-style-amount"><a class="wp-block-button__link wp-element-button">100</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-amount"} -->
<div class="wp-block-button is-style-amount"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Other', 'cornerstone' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"10px","margin":{"top":"20px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons" style="margin-top:20px"><!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Give once', 'cornerstone' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Give monthly', 'cornerstone' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"12.5px"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-size:12.5px"><?php echo esc_html__( 'Link these buttons to your online giving provider.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
