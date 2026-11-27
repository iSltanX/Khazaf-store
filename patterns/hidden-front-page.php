<?php
/**
 * Title: Store front page
 * Slug: khazaf-store/hidden-front-page
 * Inserter: no
 * Description: The front page. With a static front page: the store name and tagline, then categories, best sellers and new arrivals when WooCommerce is active. Everything it shows comes from the site itself; add the Hero, Craft story, Testimonials or Trust strip patterns for your own words. With the latest posts on the front page (Settings > Reading): the posts, as on the blog.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'posts' === get_option( 'show_on_front' ) ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"khazaf-store/hidden-blog-heading"} /-->

<!-- wp:pattern {"slug":"khazaf-store/posts-list"} /--></div>
<!-- /wp:group -->
	<?php
	return;
endif;
?>
<!-- wp:pattern {"slug":"khazaf-store/hidden-front-hero"} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:pattern {"slug":"khazaf-store/category-grid"} /-->

<!-- wp:pattern {"slug":"khazaf-store/best-sellers"} /-->

<!-- wp:pattern {"slug":"khazaf-store/new-arrivals"} /-->
<?php endif; ?>
