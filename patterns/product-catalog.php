<?php
/**
 * Title: Product catalog with filters
 * Slug: mizan-store/product-catalog
 * Categories: mizan-store, woo-commerce
 * Keywords: shop, catalog, products, filters, sorting, grid
 * Block Types: woocommerce/product-collection
 * Post Types: wp_template
 * Description: The shop grid with a filter column (price, category, an attribute, brand, rating and availability), the result count and sorting above the products, and pagination. On phones the filters open in a panel.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * The attribute filter shows one product attribute: Color when the store has
 * one, otherwise the first attribute. Its heading is that attribute's own label.
 */
$mizan_store_attribute = null;
if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
	foreach ( wc_get_attribute_taxonomies() as $mizan_store_taxonomy ) {
		if ( null === $mizan_store_attribute || 'color' === $mizan_store_taxonomy->attribute_name ) {
			$mizan_store_attribute = $mizan_store_taxonomy;
		}
		if ( 'color' === $mizan_store_taxonomy->attribute_name ) {
			break;
		}
	}
}

$mizan_store_attribute_filter = '';
if ( $mizan_store_attribute ) {
	$mizan_store_attribute_filter = mizan_store_block_attrs(
		array(
			'attributeId' => (int) $mizan_store_attribute->attribute_id,
			'showCounts'  => true,
		)
	);
}

$mizan_store_collection = mizan_store_block_attrs(
	array(
		'queryId'              => 0,
		'query'                => array(
			'woocommerceAttributes'    => array(),
			'woocommerceStockStatus'   => array( 'instock', 'outofstock', 'onbackorder' ),
			'taxQuery'                 => array(),
			'isProductCollectionBlock' => true,
			'perPage'                  => 12,
			'pages'                    => 0,
			'offset'                   => 0,
			'postType'                 => 'product',
			'order'                    => 'asc',
			'orderBy'                  => 'title',
			'author'                   => '',
			'search'                   => '',
			'exclude'                  => array(),
			'sticky'                   => '',
			'inherit'                  => true,
		),
		'tagName'              => 'div',
		'displayLayout'        => array(
			'type'          => 'flex',
			'columns'       => 3,
			'shrinkColumns' => true,
		),
		'dimensions'           => array( 'widthType' => 'fill' ),
		'queryContextIncludes' => array( 'collection' ),
		'className'            => 'mizan-products',
	)
);
?>
<!-- wp:columns {"align":"wide","className":"mizan-catalog","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide mizan-catalog"><!-- wp:column {"width":"280px","className":"mizan-catalog__filters"} -->
<div class="wp-block-column mizan-catalog__filters" style="flex-basis:280px"><!-- wp:woocommerce/product-filters {"className":"mizan-filters"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters mizan-filters"><!-- wp:heading {"className":"mizan-filters__title","fontSize":"x-large"} -->
<h2 class="wp-block-heading mizan-filters__title has-x-large-font-size"><?php esc_html_e( 'Filter', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-outline"} -->
<div class="wp-block-button wc-block-product-filter-clear-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear all', 'mizan-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active -->

<!-- wp:woocommerce/product-filter-price -->
<div class="wp-block-woocommerce-product-filter-price"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php esc_html_e( 'Price', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price -->

<!-- wp:woocommerce/product-filter-taxonomy {"showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php esc_html_e( 'Category', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->
<?php if ( $mizan_store_attribute ) : ?>

<!-- wp:woocommerce/product-filter-attribute <?php echo $mizan_store_attribute_filter; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php echo esc_html( $mizan_store_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->
<?php endif; ?>
<?php if ( taxonomy_exists( 'product_brand' ) ) : ?>

<!-- wp:woocommerce/product-filter-taxonomy {"taxonomy":"product_brand","showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php esc_html_e( 'Brand', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->
<?php endif; ?>

<!-- wp:woocommerce/product-filter-rating -->
<div class="wp-block-woocommerce-product-filter-rating"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php esc_html_e( 'Rating', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-rating -->

<!-- wp:woocommerce/product-filter-status -->
<div class="wp-block-woocommerce-product-filter-status"><!-- wp:heading {"level":3,"className":"mizan-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading mizan-filter__title has-medium-font-size"><?php esc_html_e( 'Availability', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-status --></div>
<!-- /wp:woocommerce/product-filters --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"mizan-catalog__results"} -->
<div class="wp-block-column mizan-catalog__results"><!-- wp:group {"className":"mizan-catalog__toolbar","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group mizan-catalog__toolbar" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting {"useLabel":true} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection <?php echo $mizan_store_collection; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-woocommerce-product-collection mizan-products"><!-- wp:woocommerce/product-template -->
<?php echo mizan_store_product_card_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts. ?>

<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","className":"mizan-pagination","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:pattern {"slug":"mizan-store/hidden-no-results"} /-->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
