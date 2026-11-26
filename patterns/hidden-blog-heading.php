<?php
/**
 * Title: Blog heading
 * Slug: mizan-store/hidden-blog-heading
 * Inserter: no
 * Description: The heading of the posts page: an eyebrow, the page title and one line about what is published here.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"wide","className":"mizan-page-head","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide mizan-page-head" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Blog', 'mizan-store' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
