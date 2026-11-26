<?php
/**
 * Title: Craft story
 * Slug: mizan-store/story
 * Categories: mizan-store, about, featured
 * Keywords: story, craft, makers, about, collection
 * Description: A picture beside a short story about how a collection is made, with three facts and a link to the collection.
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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Craft story', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-mizan-nuqta","textColor":"ink-2","fontSize":"x-small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-mizan-nuqta has-ink-2-color has-text-color has-cairo-font-family has-x-small-font-size" style="font-weight:700"><?php esc_html_e( 'From the loom', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xxx-large"} -->
<h2 class="wp-block-heading has-xxx-large-font-size"><?php esc_html_e( 'Sadu: patterns that keep the desert’s memory', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Each piece is woven by hand on a ground loom, with natural wool and plant dyes. A single rug takes about three weeks, so no two are exactly alike.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-mizan-nuqta"} -->
<ul class="wp-block-list is-style-mizan-nuqta"><!-- wp:list-item -->
<li><?php esc_html_e( 'Natural, hand-spun wool', 'mizan-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Colours from plant dyes', 'mizan-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'About three weeks for each rug', 'mizan-store' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( mizan_store_shop_url() ); ?>"><?php esc_html_e( 'Explore the collection', 'mizan-store' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|sm"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/sadu.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A hand-woven Sadu rug with geometric patterns', 'mizan-store' ); ?>" style="border-radius:var(--wp--preset--border-radius--sm);aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
