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

?>
<!-- wp:group {"align":"wide","className":"mizan-page-head","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide mizan-page-head" style="margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-mizan-nuqta","textColor":"ink-2","fontSize":"x-small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="is-style-mizan-nuqta has-ink-2-color has-text-color has-cairo-font-family has-x-small-font-size" style="font-weight:700"><?php esc_html_e( 'Guides and stories', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Journal', 'mizan-store' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"large"} -->
<p class="has-ink-2-color has-text-color has-large-font-size"><?php esc_html_e( 'How things are made, how to care for them and how to use them well.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
