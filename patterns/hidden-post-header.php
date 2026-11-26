<?php
/**
 * Title: Post header
 * Slug: mizan-store/hidden-post-header
 * Inserter: no
 * Description: The top of a single post: its categories, the title, the date and the author.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_categories = mizan_store_block_attrs(
	array(
		'term'      => 'category',
		'separator' => wp_get_list_item_separator(),
		'className' => 'mizan-entry__terms',
	)
);
?>
<!-- wp:group {"className":"mizan-entry__head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-entry__head"><!-- wp:post-terms <?php echo $mizan_store_categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:group {"className":"mizan-entry__meta","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group mizan-entry__meta"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-author-name {"isLink":true,"textColor":"ink-3","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
