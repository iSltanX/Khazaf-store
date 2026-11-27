<?php
/**
 * Title: Checkout header
 * Slug: khazaf-store/checkout-header
 * Categories: header
 * Block Types: core/template-part/header
 * Keywords: checkout, header, secure
 * Description: A quiet header for checkout: the logo, a secure checkout note and a link back to the cart.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Checkout header', 'block name', 'khazaf-store' ); ?>"},"className":"khazaf-checkout-header","backgroundColor":"paper","style":{"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group khazaf-checkout-header has-paper-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px"><!-- wp:group {"align":"wide","style":{"dimensions":{"minHeight":"80px"},"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"12px","bottom":"12px"}},"@mobile":{"dimensions":{"minHeight":"60px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="min-height:80px;padding-top:12px;padding-bottom:12px"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"32px"},"@mobile":{"typography":{"fontSize":"26px"}}}} /-->

<!-- wp:group {"className":"khazaf-secure-note","backgroundColor":"sunken","textColor":"ink-2","style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"12px","right":"12px"},"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group khazaf-secure-note has-ink-2-color has-sunken-background-color has-text-color has-background" style="border-radius:999px;padding-top:6px;padding-right:12px;padding-bottom:6px;padding-left:12px"><!-- wp:html -->
<svg class="khazaf-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 10.5h12v9.5H6zM8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5"></path></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"small","fontFamily":"cairo"} -->
<p class="has-cairo-font-family has-small-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Secure checkout', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"khazaf-back-link","style":{"typography":{"fontWeight":"600"}},"fontSize":"small","fontFamily":"cairo"} -->
<p class="khazaf-back-link has-cairo-font-family has-small-font-size" style="font-weight:600"><a href="<?php echo esc_url( $khazaf_store_cart_url ); ?>"><?php esc_html_e( 'Back to cart', 'khazaf-store' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
