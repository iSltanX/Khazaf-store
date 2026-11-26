<?php
/**
 * Title: Footer
 * Slug: mizan-store/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Keywords: footer, links, categories, policies
 * Description: The trust strip, the store name and tagline, shop categories, help and policy links, and the legal line.
 * Viewport width: 1440
 *
 * Links come from the site's own pages, so the footer works in any store
 * and never points to a page that does not exist.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

$mizan_link = static function ( $label, $url ) {
	return '<!-- wp:navigation-link ' . wp_json_encode(
		array(
			'label' => $label,
			'url'   => $url,
			'kind'  => 'custom',
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	) . ' /-->';
};

$mizan_page_link = static function ( $page_id ) use ( $mizan_link ) {
	$page_id = (int) $page_id;
	if ( ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return '';
	}
	return $mizan_link( get_the_title( $page_id ), get_permalink( $page_id ) );
};

// Help: the shopper's own pages.
$mizan_help_links = array();
if ( function_exists( 'wc_get_page_id' ) ) {
	$mizan_help_links[] = $mizan_page_link( wc_get_page_id( 'myaccount' ) );
	if ( 'publish' === get_post_status( wc_get_page_id( 'myaccount' ) ) ) {
		$mizan_help_links[] = $mizan_link( __( 'Track your order', 'mizan-store' ), wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) ) );
	}
	$mizan_help_links[] = $mizan_page_link( wc_get_page_id( 'cart' ) );
}
$mizan_help_links[] = $mizan_page_link( get_option( 'page_for_posts' ) );
$mizan_help_links   = array_filter( $mizan_help_links );

// Policies: returns, terms and privacy, when the store has them.
$mizan_policy_links = array_filter(
	array(
		$mizan_page_link( get_option( 'woocommerce_refund_returns_page_id' ) ),
		$mizan_page_link( get_option( 'woocommerce_terms_page_id' ) ),
		$mizan_page_link( get_option( 'wp_page_for_privacy_policy' ) ),
	)
);

// Shop: the top-level product categories in their set order, or blog categories without WooCommerce.
$mizan_shop_taxonomy = taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category';
$mizan_shop_terms    = get_terms(
	array(
		'taxonomy'   => $mizan_shop_taxonomy,
		'parent'     => 0,
		'hide_empty' => false,
		'number'     => 6,
		'exclude'    => array( (int) get_option( 'product_cat' === $mizan_shop_taxonomy ? 'default_product_cat' : 'default_category' ) ),
	)
);
$mizan_shop_links = array();
if ( ! is_wp_error( $mizan_shop_terms ) ) {
	foreach ( $mizan_shop_terms as $mizan_shop_term ) {
		$mizan_shop_links[] = $mizan_link( $mizan_shop_term->name, get_term_link( $mizan_shop_term ) );
	}
}
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'block name', 'mizan-store' ); ?>"},"className":"mizan-footer","backgroundColor":"paper","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-footer has-paper-background-color has-background"><!-- wp:pattern {"slug":"mizan-store/trust-strip"} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"56px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:56px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"34%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"28px"}}} /-->

<!-- wp:site-tagline {"textColor":"ink-2","fontSize":"small"} /-->

<!-- wp:social-links {"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"https://www.instagram.com/","service":"instagram"} /-->

<!-- wp:social-link {"url":"https://x.com/","service":"x"} /-->

<!-- wp:social-link {"url":"https://www.snapchat.com/","service":"snapchat"} /-->

<!-- wp:social-link {"url":"https://www.tiktok.com/","service":"tiktok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<?php if ( $mizan_shop_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Shop', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Shop', 'mizan-store' ); ?>","overlayMenu":"never","className":"mizan-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
<?php echo implode( "\n\n", $mizan_shop_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?>

<?php if ( $mizan_help_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Help', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Help', 'mizan-store' ); ?>","overlayMenu":"never","className":"mizan-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
<?php echo implode( "\n\n", $mizan_help_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?>

<?php if ( $mizan_policy_links ) : ?>
<!-- wp:column {"style":{"spacing":{"blockGap":"14px"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Policies', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Policies', 'mizan-store' ); ?>","overlayMenu":"never","className":"mizan-footer__list","style":{"spacing":{"blockGap":"10px"}},"fontSize":"small","layout":{"type":"flex","orientation":"vertical"}} -->
<?php echo implode( "\n\n", $mizan_policy_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup built with wp_json_encode above. ?>
<!-- /wp:navigation --></div>
<!-- /wp:column -->
<?php endif; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"22px","bottom":"30px"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:22px;padding-bottom:30px"><!-- wp:group {"textColor":"ink-3","style":{"spacing":{"blockGap":"8px 22px"}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-ink-3-color has-text-color has-x-small-font-size"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Commercial registration 1010000000', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'VAT number 300000000000003', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"x-small"} -->
<p class="has-ink-3-color has-text-color has-x-small-font-size">
<?php
printf(
	/* translators: %s: Theme author name, linked to the author's website. */
	esc_html__( 'Designed and developed by %s', 'mizan-store' ),
	'<a href="' . esc_url( 'https://bysltan.com/themes' ) . '">' . esc_html__( 'Sultan', 'mizan-store' ) . '</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
