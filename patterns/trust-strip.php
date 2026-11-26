<?php
/**
 * Title: Trust strip
 * Slug: mizan-store/trust-strip
 * Categories: mizan-store, featured
 * Keywords: trust, shipping, returns, payment, support
 * Description: Four short promises with line icons: delivery, returns, payment and support.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

$mizan_trust_items = array(
	array(
		'icon'  => 'M2.5 6.5h11v9h-11zM13.5 9.5h4l3 3.2v2.8h-7M6.5 18.5a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6ZM17 18.5a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6Z',
		'title' => __( 'Delivery in 1–3 days', 'mizan-store' ),
		'text'  => __( 'To major cities, 3–5 days elsewhere. Free over 300.', 'mizan-store' ),
	),
	array(
		'icon'  => 'M4 9h11a5 5 0 0 1 0 10H8M4 9l4-4M4 9l4 4',
		'title' => __( 'Free returns within 14 days', 'mizan-store' ),
		'text'  => __( 'We collect from your door and refund the same payment method.', 'mizan-store' ),
	),
	array(
		'icon'  => 'M3 6h18v12H3zM3 10h18M7 15h3',
		'title' => __( 'Pay the way you prefer', 'mizan-store' ),
		'text'  => __( 'Cards, Apple Pay, instalments or cash on delivery.', 'mizan-store' ),
	),
	array(
		'icon'  => 'M20 12a8 8 0 0 1-11.6 7.1L4 20l1-4A8 8 0 1 1 20 12Z',
		'title' => __( 'We reply 9 am – 11 pm', 'mizan-store' ),
		'text'  => __( 'Message us on WhatsApp: +966 50 000 0000', 'mizan-store' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Trust strip', 'block name', 'mizan-store' ); ?>"},"align":"full","className":"mizan-trust","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"},"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull mizan-trust" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px"><!-- wp:group {"align":"wide","className":"mizan-trust__grid","style":{"spacing":{"blockGap":"1px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"200px"}} -->
<div class="wp-block-group alignwide mizan-trust__grid">
<?php foreach ( $mizan_trust_items as $mizan_trust_item ) : ?>
<!-- wp:group {"className":"mizan-trust__item","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group mizan-trust__item" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:html -->
<svg class="mizan-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $mizan_trust_item['icon'] ); ?>"></path></svg>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"medium"} -->
<h2 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $mizan_trust_item['title'] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"small"} -->
<p class="has-ink-2-color has-text-color has-small-font-size"><?php echo esc_html( $mizan_trust_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
