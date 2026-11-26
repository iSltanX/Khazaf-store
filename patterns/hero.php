<?php
/**
 * Title: Hero
 * Slug: mizan-store/hero
 * Categories: mizan-store, banner, featured
 * Keywords: hero, banner, cover, intro
 * Description: A still hero with a short eyebrow, the main heading, one line of promise, two buttons and a product drawing. No slider.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Hero', 'block name', 'mizan-store' ); ?>"},"align":"full","className":"mizan-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull mizan-hero" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"className":"is-style-mizan-nuqta","textColor":"ink-2","fontSize":"x-small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-mizan-nuqta has-ink-2-color has-text-color has-cairo-font-family has-x-small-font-size" style="font-weight:700"><?php esc_html_e( 'Made by hand, in small batches', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.12"}}} -->
<h1 class="wp-block-heading has-display-large-font-size" style="font-weight:800;line-height:1.12"><?php esc_html_e( 'Your coffee deserves a majlis worthy of it', 'mizan-store' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"large"} -->
<p class="has-ink-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Hospitality and home pieces made by local craftspeople, priced clearly with tax included and delivered in 1–3 days.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--20)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mizan_shop_url() ); ?>"><?php esc_html_e( 'Shop the collection', 'mizan-store' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mizan_shop_url() ); ?>"><?php esc_html_e( 'See what is new', 'mizan-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"small"} -->
<p class="has-ink-3-color has-text-color has-small-font-size"><?php esc_html_e( 'Free returns within 14 days · Prices include VAT', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:group {"className":"mizan-hero__media","backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"360px"}} -->
<div class="wp-block-group mizan-hero__media has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"4/5","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/dallah.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A hand-hammered copper dallah', 'mizan-store' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
