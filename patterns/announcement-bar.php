<?php
/**
 * Title: Announcement bar
 * Slug: mizan-store/announcement-bar
 * Categories: mizan-store, banner
 * Keywords: announcement, notice, shipping, top bar
 * Description: A thin bar with one store message, such as free shipping and returns.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Announcement bar', 'block name', 'mizan-store' ); ?>"},"align":"full","className":"mizan-announcement","backgroundColor":"ink","textColor":"paper","style":{"spacing":{"padding":{"top":"8px","bottom":"8px","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignfull mizan-announcement has-paper-color has-ink-background-color has-text-color has-background" style="padding-top:8px;padding-right:var(--wp--preset--spacing--30);padding-bottom:8px;padding-left:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-mizan-nuqta","style":{"typography":{"fontWeight":"600","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"cairo"} -->
<p class="is-style-mizan-nuqta has-cairo-font-family has-x-small-font-size" style="font-weight:600;line-height:1.6"><?php esc_html_e( 'Free shipping on orders over 300 · Free returns within 14 days', 'mizan-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
