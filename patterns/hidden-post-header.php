<?php
/**
 * Title: Post header
 * Slug: khazaf-store/hidden-post-header
 * Inserter: no
 * Description: The top of a single post: its categories, the title, the date and the author.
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
		'className' => 'khazaf-entry__terms',
	)
);
?>
<!-- wp:group {"className":"khazaf-entry__head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group khazaf-entry__head"><!-- wp:post-terms <?php echo $khazaf_store_categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:group {"className":"khazaf-entry__meta","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group khazaf-entry__meta"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-author-name {"isLink":true,"textColor":"ink-3","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
