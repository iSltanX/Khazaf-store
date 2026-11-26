<?php
/**
 * Title: New arrivals
 * Slug: mizan-store/new-arrivals
 * Categories: mizan-store, woo-commerce
 * Keywords: products, new, latest, arrivals
 * Description: A section head and the four newest products as Mizan product cards.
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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'New arrivals', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped inside the helpers.
echo mizan_store_section_head_markup( __( 'Just arrived', 'mizan-store' ), __( 'View all', 'mizan-store' ), mizan_store_shop_url() );
echo "\n\n" . mizan_store_product_collection_markup( 'new-arrivals', 102 );
// phpcs:enable
?>
</div>
<!-- /wp:group -->
