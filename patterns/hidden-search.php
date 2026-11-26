<?php
/**
 * Title: Search again
 * Slug: mizan-store/hidden-search
 * Inserter: no
 * Description: The search field on the search results page, filled with the current search.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_search = mizan_store_block_attrs(
	array(
		'label'          => __( 'Search the site', 'mizan-store' ),
		'showLabel'      => false,
		'placeholder'    => __( 'Search articles and pages…', 'mizan-store' ),
		'buttonText'     => __( 'Search', 'mizan-store' ),
		'buttonPosition' => 'button-inside',
		'buttonUseIcon'  => true,
		'className'      => 'mizan-measure',
	)
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:search <?php echo $mizan_store_search; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></div>
<!-- /wp:group -->
