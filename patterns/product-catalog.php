<?php
/**
 * Title: Product catalog with filters
 * Slug: khazaf-store/product-catalog
 * Categories: khazaf-store, woo-commerce
 * Keywords: shop, catalog, products, filters, sorting, grid
 * Block Types: woocommerce/product-collection
 * Post Types: wp_template
 * Description: The shop grid with a filter column (price, category, an attribute, brand, rating and availability), the result count and sorting above the products, and pagination. On phones the filters open in a panel.
 * Viewport width: 1440
 *
 * @package khazaf-store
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
$khazaf_store_attribute = null;
if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
	foreach ( wc_get_attribute_taxonomies() as $khazaf_store_taxonomy ) {
		if ( null === $khazaf_store_attribute || 'color' === $khazaf_store_taxonomy->attribute_name ) {
			$khazaf_store_attribute = $khazaf_store_taxonomy;
		}
		if ( 'color' === $khazaf_store_taxonomy->attribute_name ) {
			break;
		}
	}
}

$khazaf_store_attribute_filter = '';
if ( $khazaf_store_attribute ) {
	$khazaf_store_attribute_filter = khazaf_store_block_attrs(
		array(
			'attributeId' => (int) $khazaf_store_attribute->attribute_id,
			'showCounts'  => true,
		)
	);
}

$khazaf_store_collection = khazaf_store_block_attrs(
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
		'className'            => 'khazaf-products',
	)
);
?>
<!-- wp:columns {"align":"wide","className":"khazaf-catalog","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide khazaf-catalog"><!-- wp:column {"width":"280px","className":"khazaf-catalog__filters"} -->
<div class="wp-block-column khazaf-catalog__filters" style="flex-basis:280px"><!-- wp:woocommerce/product-filters {"className":"khazaf-filters"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters khazaf-filters"><!-- wp:heading {"className":"khazaf-filters__title","fontSize":"x-large"} -->
<h2 class="wp-block-heading khazaf-filters__title has-x-large-font-size"><?php esc_html_e( 'Filter', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-outline"} -->
<div class="wp-block-button wc-block-product-filter-clear-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear all', 'khazaf-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active -->

<!-- wp:woocommerce/product-filter-price -->
<div class="wp-block-woocommerce-product-filter-price"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php esc_html_e( 'Price', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price -->

<!-- wp:woocommerce/product-filter-taxonomy {"showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php esc_html_e( 'Category', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->
<?php if ( $khazaf_store_attribute ) : ?>

<!-- wp:woocommerce/product-filter-attribute <?php echo $khazaf_store_attribute_filter; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php echo esc_html( $khazaf_store_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->
<?php endif; ?>
<?php if ( taxonomy_exists( 'product_brand' ) ) : ?>

<!-- wp:woocommerce/product-filter-taxonomy {"taxonomy":"product_brand","showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php esc_html_e( 'Brand', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->
<?php endif; ?>

<!-- wp:woocommerce/product-filter-rating -->
<div class="wp-block-woocommerce-product-filter-rating"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php esc_html_e( 'Rating', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-rating -->

<!-- wp:woocommerce/product-filter-status -->
<div class="wp-block-woocommerce-product-filter-status"><!-- wp:heading {"level":3,"className":"khazaf-filter__title","fontSize":"medium"} -->
<h3 class="wp-block-heading khazaf-filter__title has-medium-font-size"><?php esc_html_e( 'Availability', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-status --></div>
<!-- /wp:woocommerce/product-filters --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"khazaf-catalog__results"} -->
<div class="wp-block-column khazaf-catalog__results"><!-- wp:group {"className":"khazaf-catalog__toolbar","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group khazaf-catalog__toolbar" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting {"useLabel":true} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection <?php echo $khazaf_store_collection; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-woocommerce-product-collection khazaf-products"><!-- wp:woocommerce/product-template -->
<?php echo khazaf_store_product_card_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts. ?>

<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","className":"khazaf-pagination","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:pattern {"slug":"khazaf-store/hidden-no-results"} /-->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
