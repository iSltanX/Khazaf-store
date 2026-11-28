<?php
/**
 * Title: Shop by category
 * Slug: khazaf-store/category-grid
 * Categories: khazaf-store, woo-commerce
 * Keywords: categories, departments, grid, shop
 * Description: A section head and a grid of the store's main categories with their pictures and product counts.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Shop by category', 'block name', 'khazaf-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
// Without WooCommerce the grid lists the blog's categories, with no link to a shop.
if ( class_exists( 'WooCommerce' ) ) {
	echo khazaf_store_section_head_markup( __( 'Shop by category', 'khazaf-store' ), __( 'All products', 'khazaf-store' ), khazaf_store_shop_url() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper.
} else {
	echo khazaf_store_section_head_markup( __( 'Categories', 'khazaf-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper.
}
?>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- wp:woocommerce/product-categories {"hasCount":true,"hasImage":true,"hasEmpty":false,"isHierarchical":true,"align":"wide","className":"khazaf-category-grid"} /-->
<?php else : ?>
<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"asc","orderBy":"name","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"wide","className":"khazaf-category-grid"} -->
<div class="wp-block-terms-query alignwide khazaf-category-grid"><!-- wp:term-template {"layout":{"type":"grid","minimumColumnWidth":"160px"}} -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query -->
<?php endif; ?>
</div>
<!-- /wp:group -->
