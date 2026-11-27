<?php
/**
 * Title: Checkout footer
 * Slug: khazaf-store/checkout-footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A quiet footer for the checkout: the copyright line and the store policies, nothing that leads away from paying.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_policy_links = array();
foreach ( array( get_option( 'woocommerce_refund_returns_page_id' ), get_option( 'woocommerce_terms_page_id' ), get_option( 'wp_page_for_privacy_policy' ) ) as $khazaf_store_page_id ) {
	$khazaf_store_page_id = (int) $khazaf_store_page_id;
	if ( $khazaf_store_page_id && 'publish' === get_post_status( $khazaf_store_page_id ) ) {
		$khazaf_store_policy_links[] = '<!-- wp:navigation-link ' . khazaf_store_block_attrs(
			array(
				'label' => get_the_title( $khazaf_store_page_id ),
				'url'   => get_permalink( $khazaf_store_page_id ),
				'kind'  => 'custom',
			)
		) . ' /-->';
	}
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Checkout footer', 'block name', 'khazaf-store' ); ?>"},"className":"khazaf-checkout-footer","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group khazaf-checkout-footer" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;margin-top:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"22px","bottom":"30px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:22px;padding-bottom:30px"><!-- wp:group {"textColor":"ink-3","style":{"spacing":{"blockGap":"8px 22px"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-ink-3-color has-text-color has-x-small-font-size"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"khazaf-store/copyright"}}}} -->
<p><?php echo esc_html( khazaf_store_copyright_line() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php if ( $khazaf_store_policy_links ) : ?>

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Policies', 'khazaf-store' ); ?>","overlayMenu":"never","className":"khazaf-footer__list","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
	<?php echo implode( "\n\n", $khazaf_store_policy_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built with wp_json_encode above. ?>
<!-- /wp:navigation -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
