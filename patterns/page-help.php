<?php
/**
 * Title: Help page
 * Slug: khazaf-store/page-help
 * Categories: khazaf-store, text
 * Keywords: help, support, contact, faq, page
 * Block Types: core/post-content
 * Post Types: page
 * Description: A full Help page: how to reach you, then answers to the common questions.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_contacts = array(
	array( __( 'WhatsApp', 'khazaf-store' ), __( 'Your WhatsApp number', 'khazaf-store' ) ),
	array( __( 'Phone', 'khazaf-store' ), __( 'Your phone number', 'khazaf-store' ) ),
	array( __( 'Email', 'khazaf-store' ), __( 'Your email address', 'khazaf-store' ) ),
);
?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Short answers to what customers ask us most. Cannot find yours? Write to us.', 'khazaf-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $khazaf_store_contacts as $khazaf_store_contact ) : ?>
<!-- wp:column {"className":"is-style-khazaf-panel","style":{"spacing":{"blockGap":"4px"}}} -->
<div class="wp-block-column is-style-khazaf-panel"><!-- wp:paragraph {"textColor":"ink-3","fontSize":"small","fontFamily":"cairo","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-ink-3-color has-text-color has-cairo-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html( $khazaf_store_contact[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-cairo-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html( $khazaf_store_contact[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->

<!-- wp:pattern {"slug":"khazaf-store/faq"} /-->
