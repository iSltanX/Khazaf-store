<?php
/**
 * Title: Header
 * Slug: mizan-store/header
 * Categories: header
 * Block Types: core/template-part/header
 * Keywords: header, menu, search, cart
 * Description: Announcement bar, logo, product search, account and cart, with the store sections below.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

?>
<!-- wp:pattern {"slug":"mizan-store/announcement-bar"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header', 'block name', 'mizan-store' ); ?>"},"className":"mizan-header","backgroundColor":"paper","style":{"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group mizan-header has-paper-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px"><!-- wp:group {"align":"wide","className":"mizan-header__main","style":{"dimensions":{"minHeight":"84px"},"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"18px","bottom":"18px"}},"@tablet":{"dimensions":{"minHeight":"56px"},"spacing":{"padding":{"top":"6px","bottom":"6px"}}},"@mobile":{"dimensions":{"minHeight":"56px"},"spacing":{"padding":{"top":"6px","bottom":"6px"}}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide mizan-header__main" style="min-height:84px;padding-top:18px;padding-bottom:18px"><!-- wp:group {"className":"mizan-header__brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group mizan-header__brand"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Mobile menu', 'mizan-store' ); ?>","overlayMenu":"always","overlayBackgroundColor":"paper","overlayTextColor":"ink","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"],"blockVisibility":{"viewport":{"desktop":false}}},"layout":{"type":"flex","orientation":"vertical"}} /-->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"32px"},"@tablet":{"typography":{"fontSize":"26px"}},"@mobile":{"typography":{"fontSize":"clamp(20px, 6.2vw, 26px)"}}}} /--></div>
<!-- /wp:group -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'mizan-store' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'mizan-store' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'mizan-store' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"},"namespace":"woocommerce/product-search","className":"mizan-header__search","metadata":{"blockVisibility":{"viewport":{"mobile":false,"tablet":false}}}} /-->

<!-- wp:group {"className":"mizan-header__actions","style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group mizan-header__actions"><!-- wp:woocommerce/customer-account {"displayStyle":"icon_and_text","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","metadata":{"blockVisibility":{"viewport":{"desktop":false,"tablet":false}}}} /-->

<!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag","hasHiddenPrice":true,"productCountColor":{"color":"var(--wp--preset--color--accent)"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"mizan-header__nav","metadata":{"blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"6px","bottom":"6px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide mizan-header__nav" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:6px;padding-bottom:6px"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Store sections', 'mizan-store' ); ?>","overlayMenu":"never","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"mizan-header__search-row","metadata":{"blockVisibility":{"viewport":{"desktop":false}}},"style":{"spacing":{"padding":{"bottom":"14px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide mizan-header__search-row" style="padding-bottom:14px"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'mizan-store' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'mizan-store' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'mizan-store' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"},"namespace":"woocommerce/product-search","className":"mizan-header__search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
