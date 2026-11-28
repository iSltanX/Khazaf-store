<?php
/**
 * Title: Footer
 * Slug: khazaf-store/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Keywords: footer, links, categories, policies
 * Description: The store name and tagline, social links, shop categories, help and policy links, and the copyright line. Social icons appear on the site once you give them a link.
 * Viewport width: 1440
 *
 * Links come from the site's own pages, so the footer works in any store
 * and never points to a page that does not exist.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_link = static function ( $label, $url ) {
	return '<!-- wp:navigation-link ' . wp_json_encode(
		array(
			'label' => $label,
			'url'   => $url,
			'kind'  => 'custom',
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	) . ' /-->';
};

$khazaf_store_page_link = static function ( $page_id ) use ( $khazaf_store_link ) {
	$page_id = (int) $page_id;
	if ( ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return '';
	}
	return $khazaf_store_link( get_the_title( $page_id ), get_permalink( $page_id ) );
};

// Help: the shopper's own pages.
$khazaf_store_help_links = array();
if ( function_exists( 'wc_get_page_id' ) ) {
	$khazaf_store_help_links[] = $khazaf_store_page_link( wc_get_page_id( 'myaccount' ) );
	if ( 'publish' === get_post_status( wc_get_page_id( 'myaccount' ) ) ) {
		$khazaf_store_help_links[] = $khazaf_store_link( __( 'Track your order', 'khazaf-store' ), wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) ) );
	}
	$khazaf_store_help_links[] = $khazaf_store_page_link( wc_get_page_id( 'cart' ) );
}
$khazaf_store_help_links[] = $khazaf_store_page_link( get_option( 'page_for_posts' ) );
$khazaf_store_help_links   = array_filter( $khazaf_store_help_links );

// Policies: returns, terms and privacy, when the store has them.
$khazaf_store_policy_links = array_filter(
	array(
		$khazaf_store_page_link( get_option( 'woocommerce_refund_returns_page_id' ) ),
		$khazaf_store_page_link( get_option( 'woocommerce_terms_page_id' ) ),
		$khazaf_store_page_link( get_option( 'wp_page_for_privacy_policy' ) ),
	)
);

// Shop: the top-level product categories in their set order, or blog categories without WooCommerce.
$khazaf_store_shop_taxonomy = taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category';
$khazaf_store_shop_terms    = get_terms(
	array(
		'taxonomy'   => $khazaf_store_shop_taxonomy,
		'parent'     => 0,
		'hide_empty' => false,
		'number'     => 6,
		'exclude'    => array( (int) get_option( 'product_cat' === $khazaf_store_shop_taxonomy ? 'default_product_cat' : 'default_category' ) ),
	)
);
$khazaf_store_shop_links    = array();
if ( ! is_wp_error( $khazaf_store_shop_terms ) ) {
	foreach ( $khazaf_store_shop_terms as $khazaf_store_shop_term ) {
		$khazaf_store_shop_links[] = $khazaf_store_link( $khazaf_store_shop_term->name, get_term_link( $khazaf_store_shop_term ) );
	}
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'block name', 'khazaf-store' ); ?>"},"className":"khazaf-footer","backgroundColor":"paper","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group khazaf-footer has-paper-background-color has-background"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"56px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:56px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"34%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"28px"}}} /-->

<!-- wp:site-tagline {"textColor":"ink-2","fontSize":"small"} /-->

<!-- wp:social-links {"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"service":"instagram"} /-->

<!-- wp:social-link {"service":"x"} /-->

<!-- wp:social-link {"service":"snapchat"} /-->

<!-- wp:social-link {"service":"tiktok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<?php if ( $khazaf_store_shop_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Shop', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Shop', 'khazaf-store' ); ?>","overlayMenu":"never","className":"khazaf-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
	<?php echo implode( "\n\n", $khazaf_store_shop_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?>

<?php if ( $khazaf_store_help_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Help', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Help', 'khazaf-store' ); ?>","overlayMenu":"never","className":"khazaf-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
	<?php echo implode( "\n\n", $khazaf_store_help_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?>

<?php if ( $khazaf_store_policy_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Policies', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Policies', 'khazaf-store' ); ?>","overlayMenu":"never","className":"khazaf-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
	<?php echo implode( "\n\n", $khazaf_store_policy_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"22px","bottom":"30px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:22px;padding-bottom:30px"><!-- wp:group {"textColor":"ink-3","style":{"spacing":{"blockGap":"8px 22px"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-ink-3-color has-text-color has-x-small-font-size"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"khazaf-store/copyright"}}}} -->
<p><?php echo esc_html( khazaf_store_copyright_line() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"x-small"} -->
<p class="has-ink-3-color has-text-color has-x-small-font-size">
<?php
printf(
	/* translators: %s: Theme author name, linked to the author's website. The line credits the theme the store runs on, not the design of the store itself. */
	esc_html__( 'Khazaf Store theme by %s', 'khazaf-store' ),
	'<a href="' . esc_url( 'https://bysltan.com/themes' ) . '">' . esc_html__( 'Sultan', 'khazaf-store' ) . '</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
