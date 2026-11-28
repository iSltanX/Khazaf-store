<?php
/**
 * Title: Checkout header
 * Slug: khazaf-store/checkout-header
 * Categories: header
 * Block Types: core/template-part/header
 * Keywords: checkout, header
 * Description: A quiet header for checkout: the store name and a link back to the cart.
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
<div class="wp-block-group alignwide" style="min-height:80px;padding-top:12px;padding-bottom:12px"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"32px"},"@mobile":{"typography":{"fontSize":"26px"}}}} /-->

<!-- wp:paragraph {"className":"khazaf-back-link","style":{"typography":{"fontWeight":"600"}},"fontSize":"small","fontFamily":"cairo"} -->
<p class="khazaf-back-link has-cairo-font-family has-small-font-size" style="font-weight:600"><a href="<?php echo esc_url( $khazaf_store_cart_url ); ?>"><?php esc_html_e( 'Back to cart', 'khazaf-store' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
