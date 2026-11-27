<?php
/**
 * Title: Search again
 * Slug: khazaf-store/hidden-search
 * Inserter: no
 * Description: The search field on the search results page, filled with the current search.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_search = khazaf_store_block_attrs(
	array(
		'label'          => __( 'Search the site', 'khazaf-store' ),
		'showLabel'      => false,
		'placeholder'    => __( 'Search articles and pages…', 'khazaf-store' ),
		'buttonText'     => __( 'Search', 'khazaf-store' ),
		'buttonPosition' => 'button-inside',
		'buttonUseIcon'  => true,
		'className'      => 'khazaf-measure',
	)
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:search <?php echo $khazaf_store_search; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group -->
