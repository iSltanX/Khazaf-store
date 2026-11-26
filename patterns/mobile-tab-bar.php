<?php
/**
 * Title: Mobile tab bar
 * Slug: mizan-store/mobile-tab-bar
 * Categories: mizan-store, footer
 * Keywords: mobile, tab bar, bottom navigation, app
 * Description: A bar fixed to the bottom of phone and tablet screens with Home, Shop, Search, Cart and Account. Add it to the footer template part; it is hidden on desktops.
 * Viewport width: 390
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_tab = static function ( $slug, $label, $url ) {
	return '<!-- wp:navigation-link ' . mizan_store_block_attrs(
		array(
			'label'     => $label,
			'url'       => $url,
			'kind'      => 'custom',
			'className' => 'mizan-tab mizan-tab--' . $slug,
		)
	) . ' /-->';
};

$mizan_store_tabs   = array();
$mizan_store_tabs[] = $mizan_store_tab( 'home', __( 'Home', 'mizan-store' ), home_url( '/' ) );
if ( function_exists( 'wc_get_page_permalink' ) ) {
	$mizan_store_tabs[] = $mizan_store_tab( 'shop', __( 'Shop', 'mizan-store' ), wc_get_page_permalink( 'shop' ) );
	$mizan_store_tabs[] = $mizan_store_tab(
		'search',
		__( 'Search', 'mizan-store' ),
		add_query_arg(
			array(
				's'         => '',
				'post_type' => 'product',
			),
			home_url( '/' )
		)
	);
	$mizan_store_tabs[] = $mizan_store_tab( 'cart', __( 'Cart', 'mizan-store' ), wc_get_cart_url() );
	$mizan_store_tabs[] = $mizan_store_tab( 'account', __( 'Account', 'mizan-store' ), wc_get_page_permalink( 'myaccount' ) );
} else {
	$mizan_store_tabs[] = $mizan_store_tab( 'search', __( 'Search', 'mizan-store' ), add_query_arg( 's', '', home_url( '/' ) ) );
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Mobile tab bar', 'block name', 'mizan-store' ); ?>","blockVisibility":{"viewport":{"desktop":false}}},"className":"mizan-tabbar","backgroundColor":"surface","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group mizan-tabbar has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px"><!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Quick links', 'mizan-store' ); ?>","overlayMenu":"never","className":"mizan-tabbar__nav","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account"]},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<?php echo implode( "\n\n", $mizan_store_tabs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with mizan_store_block_attrs(). ?>
<!-- /wp:navigation --></div>
<!-- /wp:group -->
