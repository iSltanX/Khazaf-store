<?php
/**
 * Title: Post footer
 * Slug: khazaf-store/hidden-post-footer
 * Inserter: no
 * Description: The end of a single post: its tags, then links to the previous and next posts.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_tags = khazaf_store_block_attrs(
	array(
		'term'      => 'post_tag',
		/* translators: Label before the list of a post's tags. Keep the trailing space. */
		'prefix'    => __( 'Tags: ', 'khazaf-store' ),
		'separator' => ' ',
		'className' => 'khazaf-post-tags',
	)
);

$khazaf_store_previous = khazaf_store_block_attrs(
	array(
		'type'      => 'previous',
		'showTitle' => true,
		'linkLabel' => true,
		'label'     => __( 'Previous post', 'khazaf-store' ),
		'className' => 'khazaf-post-nav__link',
	)
);

$khazaf_store_next = khazaf_store_block_attrs(
	array(
		'type'      => 'next',
		'showTitle' => true,
		'linkLabel' => true,
		'label'     => __( 'Next post', 'khazaf-store' ),
		'className' => 'khazaf-post-nav__link',
	)
);
?>
<!-- wp:group {"className":"khazaf-post-footer","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group khazaf-post-footer" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-terms <?php echo $khazaf_store_tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:group {"tagName":"nav","className":"khazaf-post-nav","ariaLabel":"<?php echo esc_attr__( 'More posts', 'khazaf-store' ); ?>","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"16rem"}} -->
<nav class="wp-block-group khazaf-post-nav" aria-label="<?php echo esc_attr__( 'More posts', 'khazaf-store' ); ?>"><!-- wp:post-navigation-link <?php echo $khazaf_store_previous; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-navigation-link <?php echo $khazaf_store_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->
