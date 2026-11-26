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

$mizan_faq = array(
	array( __( 'How much is shipping?', 'mizan-store' ), __( 'Shipping is free on orders over 300. Below that, one flat fee covers the whole order, and you see it in the cart before you pay.', 'mizan-store' ) ),
	array( __( 'When will my order arrive?', 'mizan-store' ), __( 'Within 1–3 working days in major cities and 3–5 days elsewhere. Pre-order items show their shipping date on the product page.', 'mizan-store' ) ),
	array( __( 'How do I return a product?', 'mizan-store' ), __( 'Returns are free within 14 days of delivery. Ask from your account, we collect the item from your door and refund the same payment method.', 'mizan-store' ) ),
	array( __( 'Which payment methods can I use?', 'mizan-store' ), __( 'Cards, Apple Pay, instalments and cash on delivery, depending on what the store has turned on.', 'mizan-store' ) ),
	array( __( 'Do prices include VAT?', 'mizan-store' ), __( 'Yes. Every price includes VAT, and the amount appears in the cart and on your invoice.', 'mizan-store' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Frequently asked questions', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"className":"is-style-mizan-line"} -->
<h2 class="wp-block-heading is-style-mizan-line"><?php esc_html_e( 'Frequently asked questions', 'mizan-store' ); ?></h2>
<!-- /wp:heading -->
<?php foreach ( $mizan_faq as $mizan_faq_item ) : ?>

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html( $mizan_faq_item[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $mizan_faq_item[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
