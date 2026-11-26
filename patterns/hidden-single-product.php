<?php
/**
 * Title: Single product
 * Slug: mizan-store/hidden-single-product
 * Inserter: no
 * Description: The product page: gallery and buying column, the product details, reviews and related products.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_brand = mizan_store_block_attrs(
	array(
		'term'      => 'product_brand',
		'separator' => wp_get_list_item_separator(),
		'className' => 'mizan-product__brand',
	)
);

$mizan_store_sale_badge = mizan_store_block_attrs(
	array(
		'badgeContent' => 'percentage',
		'prefix'       => __( 'Save ', 'mizan-store' ),
	)
);

// WooCommerce's block.json sets "SKU:" as the default prefix, so its own
// translated prefix never shows. The theme passes a translatable one.
$mizan_store_meta_sku = mizan_store_block_attrs(
	array(
		/* translators: Label before a product's SKU (stock code). */
		'prefix' => __( 'SKU:', 'mizan-store' ),
	)
);

$mizan_store_meta_categories = mizan_store_block_attrs(
	array(
		'term'      => 'product_cat',
		/* translators: Label before a product's categories. Keep the trailing space. */
		'prefix'    => __( 'Category: ', 'mizan-store' ),
		'separator' => wp_get_list_item_separator(),
	)
);
?>
<!-- wp:group {"align":"wide","className":"mizan-product","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide mizan-product"><!-- wp:woocommerce/store-notices /-->

<!-- wp:woocommerce/breadcrumbs /-->

<!-- wp:columns {"className":"mizan-product__main","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns mizan-product__main" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:column {"width":"54%","className":"mizan-product__media"} -->
<div class="wp-block-column mizan-product__media" style="flex-basis:54%"><!-- wp:woocommerce/product-gallery {"hoverZoom":false} -->
<div class="wp-block-woocommerce-product-gallery wc-block-product-gallery"><!-- wp:woocommerce/product-gallery-thumbnails {"thumbnailSize":"16%","aspectRatio":"3/4","activeThumbnailStyle":"outline"} /-->

<!-- wp:woocommerce/product-gallery-large-image -->
<div class="wp-block-woocommerce-product-gallery-large-image wc-block-product-gallery-large-image__inner-blocks"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"scale":"contain","style":{"dimensions":{"aspectRatio":"3/4"}}} /-->

<!-- wp:woocommerce/product-gallery-large-image-next-previous {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-woocommerce-product-gallery-large-image-next-previous"></div>
<!-- /wp:woocommerce/product-gallery-large-image-next-previous --></div>
<!-- /wp:woocommerce/product-gallery-large-image --></div>
<!-- /wp:woocommerce/product-gallery --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"mizan-product__summary","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column mizan-product__summary"><!-- wp:post-terms <?php echo $mizan_store_brand; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-title {"level":1,"className":"mizan-product__title","__woocommerceNamespace":"woocommerce/product-query/product-title"} /-->

<!-- wp:woocommerce/product-rating /-->

<!-- wp:group {"className":"mizan-product__price","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group mizan-product__price"><!-- wp:woocommerce/product-price {"fontSize":"xx-large"} /-->

<!-- wp:woocommerce/product-sale-badge <?php echo $mizan_store_sale_badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":100,"className":"mizan-product__excerpt","__woocommerceNamespace":"woocommerce/product-query/product-summary"} /-->

<!-- wp:woocommerce/add-to-cart-with-options /-->

<!-- wp:woocommerce/product-meta -->
<div class="wp-block-woocommerce-product-meta"><!-- wp:group {"className":"mizan-product__meta","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-product__meta"><!-- wp:woocommerce/product-sku <?php echo $mizan_store_meta_sku; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-terms <?php echo $mizan_store_meta_categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/product-meta --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:woocommerce/product-details {"className":"mizan-product__details","style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}}} -->
<div class="wp-block-woocommerce-product-details alignwide mizan-product__details" style="margin-top:var(--wp--preset--spacing--80)"><!-- wp:accordion -->
<div role="group" class="wp-block-accordion"><!-- wp:accordion-item {"openByDefault":true} -->
<div class="wp-block-accordion-item is-open"><!-- wp:accordion-heading {"level":2} -->
<h2 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'About this piece', 'mizan-store' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h2>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:woocommerce/product-description /--></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item {"openByDefault":true} -->
<div class="wp-block-accordion-item is-open"><!-- wp:accordion-heading {"level":2} -->
<h2 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php esc_html_e( 'Specifications', 'mizan-store' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h2>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:woocommerce/product-specifications /--></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion --></div>
<!-- /wp:woocommerce/product-details -->

<!-- wp:woocommerce/product-reviews {"className":"mizan-reviews","style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}}} -->
<div class="wp-block-woocommerce-product-reviews mizan-reviews" style="margin-top:var(--wp--preset--spacing--80)"><!-- wp:woocommerce/product-reviews-title {"showProductTitle":false,"level":2,"className":"is-style-mizan-line","fontSize":"xx-large"} /-->

<!-- wp:woocommerce/product-review-template -->
<!-- wp:group {"className":"mizan-review","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-review"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-review-author-name {"isLink":false,"fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} /-->

<!-- wp:woocommerce/product-review-date {"isLink":false,"textColor":"ink-3","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-review-rating /-->

<!-- wp:woocommerce/product-review-content /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-review-template -->

<!-- wp:woocommerce/product-reviews-pagination {"paginationArrow":"arrow","className":"mizan-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:woocommerce/product-reviews-pagination-previous /-->

<!-- wp:woocommerce/product-reviews-pagination-next /-->
<!-- /wp:woocommerce/product-reviews-pagination -->

<!-- wp:woocommerce/product-review-form {"className":"mizan-review-form"} /--></div>
<!-- /wp:woocommerce/product-reviews --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"mizan-related","style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide mizan-related" style="margin-top:var(--wp--preset--spacing--80)"><?php echo mizan_store_section_head_markup( __( 'You may also like', 'mizan-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts. ?>

<?php echo mizan_store_product_collection_markup( 'related', 21, 4 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts. ?></div>
<!-- /wp:group -->
