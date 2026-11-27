<?php
/**
 * Title: Announcement bar
 * Slug: khazaf-store/announcement-bar
 * Categories: khazaf-store, banner
 * Keywords: announcement, notice, shipping, top bar
 * Description: A thin bar for one short store message, such as your shipping or returns terms. Write your own.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Announcement bar', 'block name', 'khazaf-store' ); ?>"},"align":"full","className":"khazaf-announcement","backgroundColor":"ink","textColor":"paper","style":{"spacing":{"padding":{"top":"8px","bottom":"8px","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignfull khazaf-announcement has-paper-color has-ink-background-color has-text-color has-background" style="padding-top:8px;padding-right:var(--wp--preset--spacing--30);padding-bottom:8px;padding-left:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-khazaf-nuqta","style":{"typography":{"fontWeight":"600","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"cairo"} -->
<p class="is-style-khazaf-nuqta has-cairo-font-family has-x-small-font-size" style="font-weight:600;line-height:1.6"><?php esc_html_e( 'One short message for your shoppers', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
