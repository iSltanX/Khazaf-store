<?php
/**
 * Title: Comments
 * Slug: khazaf-store/comments
 * Categories: khazaf-store, text
 * Keywords: comments, replies, discussion
 * Block Types: core/comments
 * Description: The comments area: a count, threaded comments on a hairline, comment pages and the reply form.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:comments {"className":"khazaf-comments","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-comments khazaf-comments" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:comments-title {"showPostTitle":false,"level":2,"className":"is-style-khazaf-line","fontSize":"xx-large"} /-->

<!-- wp:comment-template {"className":"khazaf-comment-list"} -->
<!-- wp:group {"className":"khazaf-comment","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group khazaf-comment"><!-- wp:group {"className":"khazaf-comment__body","style":{"spacing":{"blockGap":"var:preset|spacing|10"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-group khazaf-comment__body"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:comment-author-name {"fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} /-->

<!-- wp:comment-date {"textColor":"ink-3","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:comment-content /-->

<!-- wp:group {"className":"khazaf-comment__actions","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group khazaf-comment__actions"><!-- wp:comment-reply-link {"fontSize":"small"} /-->

<!-- wp:comment-edit-link {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:comment-template -->

<!-- wp:comments-pagination {"paginationArrow":"arrow","className":"khazaf-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-numbers /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form {"className":"khazaf-comment-form"} /--></div>
<!-- /wp:comments -->
