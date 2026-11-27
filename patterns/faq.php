<?php
/**
 * Title: Frequently asked questions
 * Slug: khazaf-store/faq
 * Categories: khazaf-store, text
 * Keywords: faq, questions, answers, help, accordion
 * Description: A heading and five questions that open and close, on shipping, returns, payment, tracking and tax.
 * Viewport width: 1440
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$khazaf_store_faq = array(
	array( __( 'How much is shipping?', 'khazaf-store' ), __( 'Write your shipping fee here, and when shipping is free.', 'khazaf-store' ) ),
	array( __( 'When will my order arrive?', 'khazaf-store' ), __( 'Write how long delivery takes, in your main areas and elsewhere.', 'khazaf-store' ) ),
	array( __( 'How do I return a product?', 'khazaf-store' ), __( 'Write how long shoppers have to return an item, and the steps.', 'khazaf-store' ) ),
	array( __( 'Which payment methods can I use?', 'khazaf-store' ), __( 'List the payment methods your store accepts.', 'khazaf-store' ) ),
	array( __( 'Do prices include VAT?', 'khazaf-store' ), __( 'Say whether your prices include tax.', 'khazaf-store' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Frequently asked questions', 'block name', 'khazaf-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"className":"is-style-khazaf-line"} -->
<h2 class="wp-block-heading is-style-khazaf-line"><?php esc_html_e( 'Frequently asked questions', 'khazaf-store' ); ?></h2>
<!-- /wp:heading -->
<?php foreach ( $khazaf_store_faq as $khazaf_store_faq_item ) : ?>

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html( $khazaf_store_faq_item[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $khazaf_store_faq_item[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
