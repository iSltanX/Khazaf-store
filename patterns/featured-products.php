<?php
/**
 * Title: Featured products
 * Slug: mizan-store/featured-products
 * Categories: mizan-store, woo-commerce
 * Keywords: products, featured, grid, shop
 * Description: A section head and four featured products as Mizan product cards.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Featured products', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped inside the helpers.
echo mizan_store_section_head_markup( __( 'Our picks', 'mizan-store' ), __( 'View all', 'mizan-store' ), mizan_store_shop_url() );
echo "\n\n" . mizan_store_product_collection_markup( 'featured', 101 );
// phpcs:enable
?>
</div>
<!-- /wp:group -->
