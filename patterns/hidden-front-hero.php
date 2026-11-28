<?php
/**
 * Title: Front page hero
 * Slug: khazaf-store/hidden-front-hero
 * Inserter: no
 * Description: The opening of the front page: the store name as the page heading, its tagline, a button to the shop when WooCommerce is active, and the site logo when one is set. It shows only what the site itself says; for your own headline and a drawing, replace it with the Hero pattern.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The text is the same with or without a logo; only the layout around it changes.
ob_start();
?>
<!-- wp:site-title {"level":1,"isLink":false,"fontSize":"display-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.12"}}} /-->

<!-- wp:site-tagline {"textColor":"ink-2","fontSize":"large"} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--20)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( khazaf_store_shop_url() ); ?>"><?php esc_html_e( 'Shop all products', 'khazaf-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
<?php
$khazaf_store_hero_text = ob_get_clean();
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Hero', 'block name', 'khazaf-store' ); ?>"},"align":"full","className":"khazaf-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull khazaf-hero" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php if ( has_custom_logo() ) : ?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><?php echo $khazaf_store_hero_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped above. ?></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:group {"className":"khazaf-hero__media","backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"360px"}} -->
<div class="wp-block-group khazaf-hero__media has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:site-logo {"width":240,"isLink":false,"align":"center"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php else : ?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><?php echo $khazaf_store_hero_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped above. ?></div>
<!-- /wp:group -->
<?php endif; ?>
</div>
<!-- /wp:group -->
