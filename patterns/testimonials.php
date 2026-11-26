<?php
/**
 * Title: Testimonials
 * Slug: mizan-store/testimonials
 * Categories: mizan-store, testimonials
 * Keywords: reviews, testimonials, quotes, customers
 * Description: Three places for customer quotes, each with a name and a city. The pattern ships with no quotes: write your own customers' words.
 * Viewport width: 1440
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mizan_store_quotes = array_fill(
	0,
	3,
	array(
		'text' => __( 'Write here what a customer told you, in their own words.', 'mizan-store' ),
		'name' => __( 'Customer name', 'mizan-store' ),
		'city' => __( 'City', 'mizan-store' ),
	)
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Testimonials', 'block name', 'mizan-store' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<?php
echo mizan_store_section_head_markup( __( 'In our customers’ words', 'mizan-store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper.
?>

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $mizan_store_quotes as $mizan_store_quote ) : ?>
<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|line-2","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--line-2);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size">
	<?php
	/* translators: %s: A customer's quote. The quotation marks follow the language, e.g. «%s» in Arabic. */
	printf( esc_html__( '“%s”', 'mizan-store' ), esc_html( $mizan_store_quote['text'] ) );
	?>
</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-cairo-font-family has-small-font-size" style="font-weight:700"><?php echo esc_html( $mizan_store_quote['name'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-3","fontSize":"small"} -->
<p class="has-ink-3-color has-text-color has-small-font-size"><?php echo esc_html( $mizan_store_quote['city'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
