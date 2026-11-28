<?php
/**
 * Title: Product spotlight
 * Slug: khazaf-store/featured-product
 * Categories: khazaf-store, woo-commerce, featured
 * Keywords: product, featured, spotlight, single
 * Description: One featured product, large: its picture beside the brand, name, rating, price, summary and button.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_spotlight = array(
	'queryId'              => 104,
	'query'                => array(
		'perPage'                       => 1,
		'pages'                         => 1,
		'offset'                        => 0,
		'postType'                      => 'product',
		'order'                         => 'desc',
		'orderBy'                       => 'date',
		'search'                        => '',
		'exclude'                       => array(),
		'inherit'                       => false,
		'taxQuery'                      => array(),
		'isProductCollectionBlock'      => true,
		'featured'                      => true,
		'woocommerceOnSale'             => false,
		'woocommerceStockStatus'        => array( 'instock', 'onbackorder' ),
		'woocommerceAttributes'         => array(),
		'woocommerceHandPickedProducts' => array(),
		'filterable'                    => false,
		'relatedBy'                     => array(
			'categories' => true,
			'tags'       => true,
		),
	),
	'tagName'              => 'div',
	'displayLayout'        => array(
		'type'    => 'list',
		'columns' => 1,
	),
	'dimensions'           => array( 'widthType' => 'fill' ),
	'collection'           => 'woocommerce/product-collection/featured',
	'hideControls'         => array( 'inherit', 'featured', 'filterable' ),
	'queryContextIncludes' => array( 'collection' ),
	'align'                => 'wide',
	'className'            => 'khazaf-spotlight',
);
$khazaf_store_badge     = array(
	'badgeContent' => 'percentage',
	/* translators: Prefix before the discount percentage, e.g. "Save 13%". Keep the trailing space. */
	'prefix'       => __( 'Save ', 'khazaf-store' ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Product spotlight', 'block name', 'khazaf-store' ); ?>"},"align":"full","backgroundColor":"sunken","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sunken-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:woocommerce/product-collection <?php echo khazaf_store_block_attrs( $khazaf_store_spotlight ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-woocommerce-product-collection alignwide khazaf-spotlight"><!-- wp:woocommerce/product-template -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"aspectRatio":"1","scale":"contain","className":"khazaf-card__media"} -->
<!-- wp:woocommerce/product-sale-badge <?php echo khazaf_store_block_attrs( $khazaf_store_badge ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->
<!-- /wp:woocommerce/product-image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-khazaf-nuqta","textColor":"ink-2","fontSize":"x-small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-khazaf-nuqta has-ink-2-color has-text-color has-cairo-font-family has-x-small-font-size" style="font-weight:700"><?php esc_html_e( 'Our pick', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"product_brand","className":"khazaf-card__brand"} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"xxx-large","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-rating {"isDescendentOfQueryLoop":true} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"fontSize":"xx-large","className":"khazaf-card__price"} /-->

<!-- wp:post-excerpt {"excerptLength":30,"__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
