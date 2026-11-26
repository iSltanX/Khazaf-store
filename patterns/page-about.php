<?php
/**
 * Title: About page
 * Slug: mizan-store/page-about
 * Categories: mizan-store, about
 * Keywords: about, story, page, promise
 * Block Types: core/post-content
 * Post Types: page
 * Description: A full About page: who you are, what you promise, the craft story and how to visit.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We are a small store for hospitality and home pieces. We started with copper coffee pots ordered from craftspeople we know by name, then added cups, incense and woven rugs.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-2"} -->
<p class="has-ink-2-color has-text-color"><?php esc_html_e( 'We choose every piece ourselves, price it clearly and tell you how it was made. If something is not right, we make it right.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"280px"}} -->
<div class="wp-block-group has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:image {"aspectRatio":"4/5","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mabkhara.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A walnut incense burner with a copper lid', 'mizan-store' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"className":"is-style-mizan-line"} -->
<h2 class="wp-block-heading is-style-mizan-line"><?php esc_html_e( 'What we promise', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-mizan-nuqta"} -->
<ul class="wp-block-list is-style-mizan-nuqta"><!-- wp:list-item -->
<li><?php esc_html_e( 'The price you see includes VAT, and shipping shows before you pay.', 'mizan-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No fake countdowns. When stock is low, it really is low.', 'mizan-store' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Free returns within 14 days, collected from your door.', 'mizan-store' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:pattern {"slug":"mizan-store/story"} /-->

<!-- wp:group {"className":"is-style-mizan-panel","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-mizan-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Visit us', 'mizan-store' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our showroom is open every day from 9 am to 11 pm. You can also collect your orders there for free, ready within two hours.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"small"} -->
<p class="has-ink-3-color has-text-color has-small-font-size"><?php esc_html_e( 'Commercial registration 1010000000 · VAT number 300000000000003', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
