<?php
/**
 * Title: Front page hero
 * Slug: khazaf-store/hidden-front-hero
 * Inserter: no
 * Description: The opening of the front page: the store name as the page heading, its tagline, a button to the shop when WooCommerce is active, and a drawing. It shows only what the site itself says; for your own headline, replace it with the Hero pattern.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Hero', 'block name', 'khazaf-store' ); ?>"},"align":"full","className":"khazaf-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull khazaf-hero" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:site-title {"level":1,"isLink":false,"fontSize":"display-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.12"}}} /-->

<!-- wp:site-tagline {"textColor":"ink-2","fontSize":"large"} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--20)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( khazaf_store_shop_url() ); ?>"><?php esc_html_e( 'Shop all products', 'khazaf-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:group {"className":"khazaf-hero__media","backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"360px"}} -->
<div class="wp-block-group khazaf-hero__media has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"4/5","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/dallah.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A drawing of a dallah', 'khazaf-store' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
