<?php
/**
 * Title: Our makers
 * Slug: khazaf-store/brands-row
 * Categories: khazaf-store, woo-commerce
 * Keywords: brands, makers, workshops, logos
 * Description: A section head and a row of the store's brands, each linking to its products.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_brand_taxonomy = taxonomy_exists( 'product_brand' ) ? 'product_brand' : ( taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category' );
$khazaf_store_brand_query    = array(
	'termQuery' => array(
		'perPage'    => 12,
		'taxonomy'   => $khazaf_store_brand_taxonomy,
		'order'      => 'asc',
		'orderBy'    => 'name',
		'include'    => array(),
		'hideEmpty'  => true,
		'showNested' => false,
		'inherit'    => false,
	),
	'align'     => 'wide',
	'className' => 'khazaf-brands',
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Our makers', 'block name', 'khazaf-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
echo khazaf_store_section_head_markup( __( 'Our makers', 'khazaf-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper.
?>

<!-- wp:terms-query <?php echo khazaf_store_block_attrs( $khazaf_store_brand_query ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> -->
<div class="wp-block-terms-query alignwide khazaf-brands"><!-- wp:term-template {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->
