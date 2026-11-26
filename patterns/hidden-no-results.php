<?php
/**
 * Title: No results
 * Slug: mizan-store/hidden-no-results
 * Inserter: no
 * Description: What shows when a search or a section has nothing to show: a short note that fits both, and a search field.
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
		'label'          => __( 'Search again', 'mizan-store' ),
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
<!-- wp:group {"className":"mizan-measure","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-measure" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Nothing found', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'If you searched, check the spelling or try fewer words. You can also browse the sections from the menu.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search <?php echo $mizan_store_search; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group -->
