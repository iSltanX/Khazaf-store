<?php
/**
 * Title: Checkout footer
 * Slug: mizan-store/checkout-footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A quiet footer for the checkout: the legal line and the store policies, nothing that leads away from paying.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

$mizan_policy_links = array();
foreach ( array( get_option( 'woocommerce_refund_returns_page_id' ), get_option( 'woocommerce_terms_page_id' ), get_option( 'wp_page_for_privacy_policy' ) ) as $mizan_page_id ) {
	$mizan_page_id = (int) $mizan_page_id;
	if ( $mizan_page_id && 'publish' === get_post_status( $mizan_page_id ) ) {
		$mizan_policy_links[] = '<!-- wp:navigation-link ' . mizan_block_attrs(
			array(
				'label' => get_the_title( $mizan_page_id ),
				'url'   => get_permalink( $mizan_page_id ),
				'kind'  => 'custom',
			)
		) . ' /-->';
	}
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Checkout footer', 'block name', 'mizan-store' ); ?>"},"className":"mizan-checkout-footer","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group mizan-checkout-footer" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;margin-top:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"22px","bottom":"30px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:22px;padding-bottom:30px"><!-- wp:group {"textColor":"ink-3","style":{"spacing":{"blockGap":"8px 22px"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-ink-3-color has-text-color has-x-small-font-size"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Commercial registration 1010000000', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'VAT number 300000000000003', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php if ( $mizan_policy_links ) : ?>

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Policies', 'mizan-store' ); ?>","overlayMenu":"never","className":"mizan-footer__list","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<?php echo implode( "\n\n", $mizan_policy_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built with wp_json_encode above. ?>
<!-- /wp:navigation -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
