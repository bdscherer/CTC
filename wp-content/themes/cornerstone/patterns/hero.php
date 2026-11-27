<?php
/**
 * Title: Hero with dates
 * Slug: cornerstone/hero
 * Categories: cornerstone-sections, banner
 * Description: Dark image banner with a large headline, intro text, upcoming dates and two buttons.
 * Keywords: hero, banner, cover
 *
 * Generated from dev/src/patterns/hero.html — edit the source and run dev/build.sh.
 *
 * @package Cornerstone
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>","minHeight":0,"gradient":"hero-scrim","contentPosition":"bottom left","align":"full","className":"ctc-hero","style":{"spacing":{"padding":{"top":"clamp(64px, 10vw, 140px)","bottom":"clamp(56px, 8vw, 116px)"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left ctc-hero" style="border-bottom-color:var(--wp--preset--color--ink);border-bottom-width:1px;padding-top:clamp(64px, 10vw, 140px);padding-bottom:clamp(56px, 8vw, 116px)"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-hero-scrim-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"className":"is-style-display","textColor":"base"} -->
<h1 class="wp-block-heading is-style-display has-base-color has-text-color"><?php echo esc_html__( 'A headline that says who you are', 'cornerstone' ); ?> <em><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-peach-color"><?php echo esc_html__( 'with emphasis', 'cornerstone' ); ?></mark></em></h1>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"clamp(40px, 6vw, 72px)"},"blockGap":{"left":"64px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:clamp(40px, 6vw, 72px)"><!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"is-style-lede"} -->
<p class="is-style-lede"><?php echo esc_html__( 'Write one or two welcoming sentences that introduce your community.', 'cornerstone' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","textColor":"base"} -->
<div class="wp-block-column is-vertically-aligned-bottom has-base-color has-text-color"><!-- wp:cornerstone/upcoming-events {"count":2,"layout":"facts"} /-->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"22px"},"blockGap":{"left":"10px"}}}} -->
<div class="wp-block-buttons" style="margin-top:22px"><!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'First button', 'cornerstone' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline-light"} -->
<div class="wp-block-button is-style-outline-light"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Second button', 'cornerstone' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
