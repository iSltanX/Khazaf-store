<?php
/**
 * Title: Posts grid
 * Slug: khazaf-store/posts-list
 * Categories: khazaf-store, query
 * Keywords: posts, blog, journal, query, grid
 * Block Types: core/query
 * Description: Posts in a three-column grid: image, category, title, excerpt and date, with numbered pagination.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_categories = khazaf_store_block_attrs(
	array(
		'term'      => 'category',
		'separator' => wp_get_list_item_separator(),
		'className' => 'khazaf-post-card__terms',
	)
);
?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[]},"align":"wide","className":"khazaf-posts","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide khazaf-posts"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"khazaf-post-card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group khazaf-post-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"khazaf-post-card__media","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} /-->

<!-- wp:post-terms <?php echo $khazaf_store_categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"x-large","className":"khazaf-post-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"khazaf-post-card__excerpt"} /-->

<!-- wp:post-date {"fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"textColor":"ink-2","fontSize":"large"} -->
<p class="has-ink-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Nothing to show here. Try a search with different words.', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"paginationArrow":"arrow","className":"khazaf-pagination","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
