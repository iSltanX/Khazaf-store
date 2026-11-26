<?php
/**
 * Title: Post footer
 * Slug: mizan-store/hidden-post-footer
 * Inserter: no
 * Description: The end of a single post: its tags, then links to the previous and next posts.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_tags = mizan_store_block_attrs(
	array(
		'term'      => 'post_tag',
		/* translators: Label before the list of a post's tags. Keep the trailing space. */
		'prefix'    => __( 'Tags: ', 'mizan-store' ),
		'separator' => ' ',
		'className' => 'mizan-post-tags',
	)
);

$mizan_store_previous = mizan_store_block_attrs(
	array(
		'type'      => 'previous',
		'showTitle' => true,
		'linkLabel' => true,
		'label'     => __( 'Previous post', 'mizan-store' ),
		'className' => 'mizan-post-nav__link',
	)
);

$mizan_store_next = mizan_store_block_attrs(
	array(
		'type'      => 'next',
		'showTitle' => true,
		'linkLabel' => true,
		'label'     => __( 'Next post', 'mizan-store' ),
		'className' => 'mizan-post-nav__link',
	)
);
?>
<!-- wp:group {"className":"mizan-post-footer","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group mizan-post-footer" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-terms <?php echo $mizan_store_tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:group {"tagName":"nav","className":"mizan-post-nav","ariaLabel":"<?php echo esc_attr__( 'More posts', 'mizan-store' ); ?>","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"16rem"}} -->
<nav class="wp-block-group mizan-post-nav" aria-label="<?php echo esc_attr__( 'More posts', 'mizan-store' ); ?>"><!-- wp:post-navigation-link <?php echo $mizan_store_previous; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /-->

<!-- wp:post-navigation-link <?php echo $mizan_store_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block delimiter. ?> /--></nav>
<!-- /wp:group --></div>
<!-- /wp:group -->
