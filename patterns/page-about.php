<?php
/**
 * Title: About page
 * Slug: khazaf-store/page-about
 * Categories: khazaf-store, about
 * Keywords: about, story, page, promise
 * Block Types: core/post-content
 * Post Types: page
 * Description: A full About page: who you are, what you promise, the craft story and how to visit.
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
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Tell your story here: who you are, what you sell and why you started.', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'Say what shoppers can expect from you, in plain words.', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"280px"}} -->
<div class="wp-block-group has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:image {"aspectRatio":"4/5","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mabkhara.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A drawing of an incense burner', 'khazaf-store' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"className":"is-style-khazaf-line"} -->
<h2 class="wp-block-heading is-style-khazaf-line"><?php esc_html_e( 'What we promise', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-khazaf-nuqta"} -->
<ul class="wp-block-list is-style-khazaf-nuqta"><!-- wp:list-item -->
<li><?php esc_html_e( 'A promise about your prices.', 'khazaf-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A promise about how you sell.', 'khazaf-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A promise about returns.', 'khazaf-store' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:pattern {"slug":"khazaf-store/story"} /-->

<!-- wp:group {"className":"is-style-khazaf-panel","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-khazaf-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Visit us', 'khazaf-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Your address and opening hours, and whether shoppers can collect their orders.', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
