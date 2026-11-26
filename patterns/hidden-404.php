<?php
/**
 * Title: Page not found
 * Slug: mizan-store/hidden-404
 * Inserter: no
 * Description: The content of the 404 template: a short explanation, product search and ways back.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_search = mizan_store_block_attrs(
	array(
		'label'          => __( 'Search the store', 'mizan-store' ),
		'showLabel'      => false,
		'placeholder'    => __( 'Search products…', 'mizan-store' ),
		'buttonText'     => __( 'Search', 'mizan-store' ),
		'buttonPosition' => 'button-inside',
		'buttonUseIcon'  => true,
		'query'          => class_exists( 'WooCommerce' ) ? array( 'post_type' => 'product' ) : array(),
		'namespace'      => class_exists( 'WooCommerce' ) ? 'woocommerce/product-search' : '',
	)
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:paragraph {"className":"is-style-mizan-nuqta","textColor":"ink-3","fontFamily":"cairo","style":{"typography":{"fontWeight":"800","fontSize":"64px","lineHeight":"1"}}} -->
<p class="is-style-mizan-nuqta has-ink-3-color has-text-color has-cairo-font-family" style="font-size:64px;font-weight:800;line-height:1">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-xxx-large-font-size"><?php esc_html_e( 'This page stepped off the line', 'mizan-store' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"large"} -->
<p class="has-ink-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Its link may have changed, or it was removed. Try a search, or start again from one of these:', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search <?php echo $mizan_store_search; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mizan_store_shop_url() ); ?>"><?php esc_html_e( 'Visit the shop', 'mizan-store' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'mizan-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:pattern {"slug":"mizan-store/best-sellers"} /-->
<?php endif; ?>
