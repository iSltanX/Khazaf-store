<?php
/**
 * Title: Mobile tab bar
 * Slug: khazaf-store/mobile-tab-bar
 * Categories: khazaf-store, footer
 * Keywords: mobile, tab bar, bottom navigation, app
 * Description: A bar fixed to the bottom of phone and tablet screens with Home, Shop, Search, Cart and Account. Add it to the footer template part; it is hidden on desktops.
 * Viewport width: 390
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_tab = static function ( $slug, $label, $url ) {
	return '<!-- wp:navigation-link ' . khazaf_store_block_attrs(
		array(
			'label'     => $label,
			'url'       => $url,
			'kind'      => 'custom',
			'className' => 'khazaf-tab khazaf-tab--' . $slug,
		)
	) . ' /-->';
};

$khazaf_store_tabs   = array();
$khazaf_store_tabs[] = $khazaf_store_tab( 'home', __( 'Home', 'khazaf-store' ), home_url( '/' ) );
if ( function_exists( 'wc_get_page_permalink' ) ) {
	$khazaf_store_tabs[] = $khazaf_store_tab( 'shop', __( 'Shop', 'khazaf-store' ), wc_get_page_permalink( 'shop' ) );
	$khazaf_store_tabs[] = $khazaf_store_tab(
		'search',
		__( 'Search', 'khazaf-store' ),
		add_query_arg(
			array(
				's'         => '',
				'post_type' => 'product',
			),
			home_url( '/' )
		)
	);
	$khazaf_store_tabs[] = $khazaf_store_tab( 'cart', __( 'Cart', 'khazaf-store' ), wc_get_cart_url() );
	$khazaf_store_tabs[] = $khazaf_store_tab( 'account', __( 'Account', 'khazaf-store' ), wc_get_page_permalink( 'myaccount' ) );
} else {
	$khazaf_store_tabs[] = $khazaf_store_tab( 'search', __( 'Search', 'khazaf-store' ), add_query_arg( 's', '', home_url( '/' ) ) );
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Mobile tab bar', 'block name', 'khazaf-store' ); ?>","blockVisibility":{"viewport":{"desktop":false}}},"className":"khazaf-tabbar","backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group khazaf-tabbar has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Quick links', 'khazaf-store' ); ?>","overlayMenu":"never","className":"khazaf-tabbar__nav","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<?php echo implode( "\n\n", $khazaf_store_tabs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with khazaf_store_block_attrs(). ?>
<!-- /wp:navigation --></div>
<!-- /wp:group -->
