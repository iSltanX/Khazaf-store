<?php
/**
 * Title: Testimonials
 * Slug: mizan-store/testimonials
 * Categories: mizan-store, testimonials
 * Keywords: reviews, testimonials, quotes, customers
 * Description: Three short customer quotes with a rating, a name and a city. Replace them with your own customers' words.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

$mizan_quotes = array(
	array(
		'text' => __( 'The engraving is finer than in the photos, and the handle stays cool. It is the first thing our guests notice.', 'mizan-store' ),
		'name' => __( 'Noura', 'mizan-store' ),
		'city' => __( 'Riyadh', 'mizan-store' ),
	),
	array(
		'text' => __( 'A light roast, just as I like it, and the roast date really is printed on the bag.', 'mizan-store' ),
		'name' => __( 'Fahad', 'mizan-store' ),
		'city' => __( 'Dammam', 'mizan-store' ),
	),
	array(
		'text' => __( 'Packed with care and delivered in two days. The tray holds the dallah and six cups exactly.', 'mizan-store' ),
		'name' => __( 'Reem', 'mizan-store' ),
		'city' => __( 'Jeddah', 'mizan-store' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Testimonials', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
echo mizan_section_head_markup( __( 'In our customers’ words', 'mizan-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper.
?>

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $mizan_quotes as $mizan_quote ) : ?>
<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|line-2","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--line-2);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"mizan-stars"} -->
<p class="mizan-stars"><span class="screen-reader-text"><?php esc_html_e( 'Rated 5 out of 5', 'mizan-store' ); ?></span><span aria-hidden="true">★★★★★</span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">
<?php
/* translators: %s: A customer's quote. The quotation marks follow the language, e.g. «%s» in Arabic. */
printf( esc_html__( '“%s”', 'mizan-store' ), esc_html( $mizan_quote['text'] ) );
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-cairo-font-family has-small-font-size" style="font-weight:700"><?php echo esc_html( $mizan_quote['name'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"small"} -->
<p class="has-ink-3-color has-text-color has-small-font-size"><?php echo esc_html( $mizan_quote['city'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
