<?php
/**
 * Title: Header
 * Slug: khazaf-store/header
 * Categories: header
 * Block Types: core/template-part/header
 * Keywords: header, menu, search, cart
 * Description: Logo, product search, account and cart, with the store sections below.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Without WooCommerce there are no products to search: the field searches the site.
$khazaf_store_search = array(
	'label'          => class_exists( 'WooCommerce' ) ? __( 'Search products', 'khazaf-store' ) : __( 'Search this site', 'khazaf-store' ),
	'showLabel'      => false,
	'placeholder'    => class_exists( 'WooCommerce' ) ? __( 'Search products…', 'khazaf-store' ) : __( 'Search this site…', 'khazaf-store' ),
	'buttonText'     => __( 'Search', 'khazaf-store' ),
	'buttonPosition' => 'button-inside',
	'buttonUseIcon'  => true,
	'className'      => 'khazaf-header__search',
);
if ( class_exists( 'WooCommerce' ) ) {
	$khazaf_store_search['query']     = array( 'post_type' => 'product' );
	$khazaf_store_search['namespace'] = 'woocommerce/product-search';
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header', 'block name', 'khazaf-store' ); ?>"},"className":"khazaf-header","backgroundColor":"paper","style":{"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group khazaf-header has-paper-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px"><!-- wp:group {"align":"wide","className":"khazaf-header__main","style":{"dimensions":{"minHeight":"84px"},"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"18px","bottom":"18px"}},"@tablet":{"dimensions":{"minHeight":"56px"},"spacing":{"padding":{"top":"6px","bottom":"6px"}}},"@mobile":{"dimensions":{"minHeight":"56px"},"spacing":{"padding":{"top":"6px","bottom":"6px"}}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide khazaf-header__main" style="min-height:84px;padding-top:18px;padding-bottom:18px"><!-- wp:group {"className":"khazaf-header__brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group khazaf-header__brand"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Mobile menu', 'khazaf-store' ); ?>","overlayMenu":"always","overlayBackgroundColor":"paper","overlayTextColor":"ink","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"],"blockVisibility":{"viewport":{"desktop":false}}},"layout":{"type":"flex","orientation":"vertical"}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"32px"},"@tablet":{"typography":{"fontSize":"26px"}},"@mobile":{"typography":{"fontSize":"clamp(20px, 6.2vw, 26px)"}}}} /--></div>
<!-- /wp:group -->

<!-- wp:search <?php echo khazaf_store_block_attrs( $khazaf_store_search + array( 'metadata' => array( 'blockVisibility' => array( 'viewport' => array( 'mobile' => false, 'tablet' => false ) ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:group {"className":"khazaf-header__actions","style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group khazaf-header__actions"><!-- wp:woocommerce/customer-account {"displayStyle":"icon_and_text","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","metadata":{"blockVisibility":{"viewport":{"desktop":false,"tablet":false}}}} /-->

<!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag","hasHiddenPrice":true,"productCountColor":{"color":"var(--wp--preset--color--accent)"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"khazaf-header__nav","metadata":{"blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"6px","bottom":"6px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide khazaf-header__nav" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:6px;padding-bottom:6px"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Store sections', 'khazaf-store' ); ?>","overlayMenu":"never","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"khazaf-header__search-row","metadata":{"blockVisibility":{"viewport":{"desktop":false}}},"style":{"spacing":{"padding":{"bottom":"14px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide khazaf-header__search-row" style="padding-bottom:14px"><!-- wp:search <?php echo khazaf_store_block_attrs( $khazaf_store_search ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
