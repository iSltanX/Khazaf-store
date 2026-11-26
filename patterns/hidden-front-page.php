<?php
/**
 * Title: Store front page
 * Slug: mizan-store/hidden-front-page
 * Inserter: no
 * Description: The front page. With a static front page: hero, categories, best sellers, craft story, new arrivals and testimonials, the product sections only when WooCommerce is active. The trust strip is already in the footer. With the latest posts on the front page (Settings > Reading): the posts, as on the blog.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( 'posts' === get_option( 'show_on_front' ) ) : ?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"mizan-store/hidden-blog-heading"} /-->

<!-- wp:pattern {"slug":"mizan-store/posts-list"} /--></div>
<!-- /wp:group -->
	<?php
	return;
endif;
?>
<!-- wp:pattern {"slug":"mizan-store/hero"} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:pattern {"slug":"mizan-store/category-grid"} /-->

<!-- wp:pattern {"slug":"mizan-store/best-sellers"} /-->
<?php endif; ?>

<!-- wp:pattern {"slug":"mizan-store/story"} /-->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>

<!-- wp:pattern {"slug":"mizan-store/new-arrivals"} /-->
<?php endif; ?>

<!-- wp:pattern {"slug":"mizan-store/testimonials"} /-->
