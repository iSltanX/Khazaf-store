<?php
/**
 * Title: Frequently asked questions
 * Slug: mizan-store/faq
 * Categories: mizan-store, text
 * Keywords: faq, questions, answers, help, accordion
 * Description: A heading and five questions that open and close, on shipping, returns, payment, tracking and tax.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_faq = array(
	array( __( 'How much is shipping?', 'mizan-store' ), __( 'Write your shipping fee here, and when shipping is free.', 'mizan-store' ) ),
	array( __( 'When will my order arrive?', 'mizan-store' ), __( 'Write how long delivery takes, in your main areas and elsewhere.', 'mizan-store' ) ),
	array( __( 'How do I return a product?', 'mizan-store' ), __( 'Write how long shoppers have to return an item, and the steps.', 'mizan-store' ) ),
	array( __( 'Which payment methods can I use?', 'mizan-store' ), __( 'List the payment methods your store accepts.', 'mizan-store' ) ),
	array( __( 'Do prices include VAT?', 'mizan-store' ), __( 'Say whether your prices include tax.', 'mizan-store' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Frequently asked questions', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"className":"is-style-mizan-line"} -->
<h2 class="wp-block-heading is-style-mizan-line"><?php esc_html_e( 'Frequently asked questions', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->
<?php foreach ( $mizan_store_faq as $mizan_store_faq_item ) : ?>

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html( $mizan_store_faq_item[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $mizan_store_faq_item[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
