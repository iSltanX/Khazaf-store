<?php
/**
 * Title: Best sellers
 * Slug: khazaf-store/best-sellers
 * Categories: khazaf-store, woo-commerce
 * Keywords: products, best sellers, popular
 * Description: A section head and the four best-selling products as Khazaf product cards.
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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Best sellers', 'block name', 'khazaf-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped inside the helpers.
echo khazaf_store_section_head_markup( __( 'Most loved', 'khazaf-store' ), __( 'View all', 'khazaf-store' ), khazaf_store_shop_url() );
echo "\n\n" . khazaf_store_product_collection_markup( 'best-sellers', 103 );
// phpcs:enable
?>
</div>
<!-- /wp:group -->
