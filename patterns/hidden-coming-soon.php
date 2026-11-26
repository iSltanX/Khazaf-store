<?php
/**
 * Title: Coming soon
 * Slug: mizan-store/hidden-coming-soon
 * Inserter: no
 * Description: The store's coming-soon page: the store name, an opening line, one sentence of promise, the social links and a product drawing. Shown by WooCommerce while the store is in coming-soon mode.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

?>
<!-- wp:group {"align":"full","className":"mizan-coming-soon","style":{"dimensions":{"minHeight":"100vh"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull mizan-coming-soon" style="min-height:100vh;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"36px"}}} /-->

<!-- wp:site-tagline {"textColor":"ink-2","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-mizan-nuqta","textColor":"ink-2","fontSize":"x-small","fontFamily":"cairo","style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<p class="is-style-mizan-nuqta has-ink-2-color has-text-color has-cairo-font-family has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--70);font-weight:700"><?php esc_html_e( 'Coming soon', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display-large","style":{"typography":{"fontWeight":"800","lineHeight":"1.12"}}} -->
<h1 class="wp-block-heading has-display-large-font-size" style="font-weight:800;line-height:1.12"><?php esc_html_e( 'We are opening our doors soon', 'mizan-store' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-2","fontSize":"large"} -->
<p class="has-ink-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Hospitality pieces made by craftspeople, with clear prices. Follow us to hear the day we open.', 'mizan-store' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"ink","iconColorValue":"#18191C","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"snapchat"} /-->

<!-- wp:social-link {"url":"#","service":"tiktok"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"backgroundColor":"media","style":{"border":{"radius":"var:preset|border-radius|sm"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"320px"}} -->
<div class="wp-block-group has-media-background-color has-background" style="border-radius:var(--wp--preset--border-radius--sm);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"4/5","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/mabkhara.svg' ) ); ?>" alt="<?php echo esc_attr__( 'A walnut incense burner with a copper lid', 'mizan-store' ); ?>" style="aspect-ratio:4/5;object-fit:contain"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
