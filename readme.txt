=== Khazaf Store ===
Contributors: bysltanx
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A block theme for WooCommerce, designed Arabic-first with full RTL support and visible focus. Every number a shopper sees comes from your store.

== Description ==

Khazaf Store is a block theme for online stores. It was designed in Arabic first and works just as well in left-to-right languages.

The design follows one idea: the dot (nuqta) balances the letter, and the line balances the page. Thin lines organize the content instead of boxes and shadows, and a single saffron accent marks what matters: discounts, ratings, the cart count.

* Cairo for headings, prices and buttons, Almarai for reading, and Khazaf Digits, a small font made from Almarai's digits, for number fields. All three are bundled; no font is loaded from another site.
* Prices are set in the text color, sale prices included; a regular price beside a sale price is struck through in a quieter tone. On the theme's product cards and on the product page, a discount badge shows beside that struck-through price, and is hidden where there is none.
* Text links are underlined. Links, buttons and menus in the theme's templates and patterns work with the keyboard and show a visible focus indicator; known limits in blocks from WooCommerce and WordPress are listed under Accessibility.
* A Dark style and two more variations, Nili and Hajar.
* Block styles: Line headings, Panel and Ruled groups, Nuqta lists, paragraphs and separators.
* 33 patterns: 23 you insert from the editor, and 10 that build the templates.

The header, footer and front page are built from what your site holds: its title, tagline, logo, menus, categories and products. Shipping terms, return periods, registration numbers and customer quotes go in patterns you insert and fill with your own words.

The theme works with or without WooCommerce. It adds no settings page, no tracking and no demo import.

Designed and developed by Sultan (https://bysltan.com/themes).

== Frequently Asked Questions ==

= Does the theme require WooCommerce? =

No. Without WooCommerce it is a complete blog and pages theme. With WooCommerce it styles the shop, product, cart and checkout blocks. The percentage sale badge needs WooCommerce 11.3 or later.

= How do I switch to the dark style? =

Go to Appearance > Editor > Styles and choose Dark.

= What does the front page show? =

With a static front page (Settings > Reading), the front page opens with your site title, its tagline and, once you set one, your site logo, then shows your categories, your best sellers once a product has sold, and new arrivals. The product sections and the button to the shop appear only when WooCommerce is active. If the front page is set to show your latest posts, it shows them as on the blog.

To change the front page's sections, open the Front Page template in Appearance > Editor > Templates. The template does not show the text of the page you chose as your front page; to show it, add the Content block to the template.

To add your own headline, shipping terms, a story or customer quotes, open the same template and insert the Hero, Trust strip, Craft story or Testimonials patterns. Each holds short instructions written as its text, such as "Write your main heading here", which show on the site as they are until you write over them. The button of the Newsletter invitation pattern has no link until you add one to your signup page.

= Where do I write my shipping terms and my registration numbers? =

In patterns you insert. The Announcement bar holds one short message for the top of the header. The Trust strip holds four lines: delivery, returns, payment and support. A commercial registration and VAT number can go in a paragraph you add to the footer in the Site Editor.

= How do I show "VAT included" under the price? =

That text comes from WooCommerce: WooCommerce > Settings > Tax > Price display suffix. The theme styles it, small and quiet, under the product price. The theme does not write it for you, because not every store's prices include tax.

= Which page templates are included? =

Besides the default page, there is "Page (no title)" for pages that start with their own heading, and "Full width" for pages whose content should use the wide layout. Choose them in the page settings, under Template.

= Does the theme support threaded comments? =

Yes. Replies are nested under their comment, up to the depth set in Settings > Discussion. The comments pattern shows no avatars, so no visitor's browser is sent to Gravatar by the theme.

= Is the theme translated? =

The theme is written in English and ships with a complete Arabic translation in the languages folder, together with a POT file for other languages. When your site language is Arabic and no language pack for the theme is installed, every text the theme adds appears in Arabic and the layout reads right to left. A translation from translate.wordpress.org, once one exists for your language, replaces the bundled file.

= Which plugins were tried with the theme? =

The theme needs none. Two were tried with its templates in November 2026: TI WooCommerce Wishlist, whose button appears by itself under Add to cart, and FiboSearch, whose block you insert in the header in place of the search block. Their look comes from their own settings.

The product page already shows options as buttons, so a swatches plugin is not needed. Plugins that add their buttons through the classic WooCommerce templates, such as compare buttons, do not appear by themselves in block templates.

= Are there payment and shipping plugins for Saudi Arabia? =

These are in the WordPress.org directory as of November 2026. They were not tried with the theme, because each needs a merchant account with its provider; check that the one you choose supports the block-based checkout. Payments: Moyasar, Tabby Checkout, Tamara Checkout. Shipping: Torod, OTO Shipping Gateway, SMSA Shipping (official), Aramex eCommCore.

= Does the theme add SEO tags or a cookie notice? =

No. Titles and descriptions for search engines, social sharing tags and cookie notices are the work of plugins, and the theme leaves them to the one you choose.

= Does my store set cookies? =

The theme sets none and stores nothing in the browser. WooCommerce does: cookies for the cart and the session, and, from the first visit, cookies named sbjs_* for its Order Attribution feature, which tells you where your orders come from and sends nothing outside your site. You can turn that feature off in WooCommerce > Settings > Advanced > Features.

= Sold-out options are not marked on the product page. Why? =

WooCommerce disables an option only when no variation exists for it, not when the variation is sold out; the theme strikes through the options WooCommerce disables. If you turn on WooCommerce > Settings > Products > Inventory > "Hide out of stock items from the catalog", sold-out options are removed from the product page.

= Why does the quantity field show Western digits on a device that writes Arabic-Indic digits? =

A browser draws number fields with the digits of the visitor's device, so a quantity would read "٤" beside a price written "140.00". The theme draws number fields with a small bundled font, Khazaf Digits, that gives those digits the shape of the digits in your prices. To keep the device's digits, add this in Appearance > Editor > Styles > Additional CSS: `body input[type="number"] { font-family: inherit; }`

== Accessibility ==

The theme was built against WCAG 2.2 level AA and checked with axe-core and by keyboard in Chromium, Firefox and WebKit, in Arabic and in English. It does not carry the accessibility-ready tag yet: that tag is requested after testing with screen readers on real devices.

What the theme does:

* Links inside text are underlined, and focused controls show a visible indicator, in the default style and its three variations.
* Text and controls meet the AA contrast ratios in the default style and its three variations.
* Pages reflow at 320 pixels, and nothing is lost when text spacing is increased.
* Touch targets are at least 24 by 24 pixels. The menu, search, cart, add to cart and checkout buttons, and the tab bar on phones, are at least 44.
* The templates give the page's title the h1, and the sections inside it h2 and below. "Page (no title)" prints no title, for pages whose content starts with their own heading. Landmarks for the header, main content and footer, and a skip link from WordPress.
* Motion stops when the visitor asks for reduced motion.

Known limits, which come from blocks the theme styles but does not write:

* Navigation: a submenu that opened on hover closes when the pointer leaves, not with Escape. Its arrow button opens and closes it by keyboard and touch.
* Mini-cart: while closed, the drawer is hidden from assistive technology but still holds focusable controls (axe: aria-hidden-focus).
* Product options: the option buttons are not exposed with the roles their group expects (axe: aria-required-children), and sold-out options are not marked.
* Rating filter, and the placeholders the cart and checkout show while they load: a label on an element that should not have one (axe: aria-prohibited-attr).
* Cart: after an item is removed, focus returns to the top of the page.
* Filters on phones: the panel does not take focus when it opens and has no dialog role.
* Checkout: with text-only zoom at 200% (an option in Firefox) the country field cuts off its value. Zooming the whole page works.
* In Arabic, the "Add to cart" and "Select options" buttons have accessible names that differ from their visible text; this comes from the WooCommerce translation.

These belong to WooCommerce and WordPress and are fixed there. The theme does not hide them with code of its own.

== Changelog ==

= 1.1.0 =
28 November 2026.

* The theme description is rewritten.
* The checkout header shows the store name and the link back to the cart. The lock and the "Secure checkout" note are gone.
* The default front page shows the site logo beside the store name when one is set, and the name, tagline and shop button alone otherwise. The dallah drawing stays in the Hero pattern.
* "Most loved" is now "Best sellers". It lists only products that have sold, and the whole section stays hidden until one has.
* On the product page, "You may also like" is hidden when no product is related.
* On the product page, the sale badge shows only beside a struck-through regular price, as on the theme's product cards. The Product spotlight pattern now shows its sale badge beside a struck-through price.
* The product description panel is titled "Description".
* The 404 page is headed "Page not found".
* An empty product section reads "No products here right now."
* The footer credit reads "Khazaf Store theme by Sultan".
* Without WooCommerce, the search fields search the site, the 404 page has one button back to the home page, and Shop by category is headed Categories, with no link to a shop.
* Readme: the keyboard, sale badge and front page passages are rewritten; the percentage sale badge needs WooCommerce 11.3 or later; the Front Page template and its Content block are explained; the companion plugin is no longer recommended here until it is in the directory.

= 1.0.0 =
First release.

* Design tokens in theme.json, bundled Cairo and Almarai fonts, a Dark style, the Nili and Hajar variations, and block styles for headings, groups, lists, paragraphs and separators.
* Header, footer, checkout header, checkout footer and mini-cart template parts.
* 33 patterns: 23 to insert (hero, announcement bar, trust strip, categories, product collections, product spotlight, craft story, makers, testimonials, FAQ, newsletter invitation, About and Help pages, posts grid, comments, product catalog with filters, mobile tab bar, header, footer, checkout header and checkout footer) and 10 that build the templates.
* WordPress templates: front page, blog, index, single post, page, Page (no title), Full width, archive, search and 404.
* WooCommerce templates: shop and product archives with filters, product search results, single product, cart, checkout with its own header and footer, order confirmation and coming soon.
* Styles for the cart, checkout, order confirmation, notices, option buttons, product gallery, reviews and the account pages, in every style variation.
* Defaults that speak for no store: the front page opens with the site title and tagline, and store terms live in patterns with placeholder text.
* The footer's copyright year is read on every page view, so it stays current after the footer is edited.
* Number fields read like the prices around them: where a visitor's device writes Arabic-Indic digits, a quantity still shows Western digits, through a small bundled font and no JavaScript.
* A complete Arabic translation (ar.po and ar.mo) and a POT file.

== Copyright ==

Khazaf Store WordPress Theme, Copyright 2026 Sultan (https://bysltan.com/themes)
Khazaf Store is distributed under the terms of the GNU GPL v2 or later.

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License along
with this program; if not, see <https://www.gnu.org/licenses/>.

== Resources ==

Cairo
Copyright 2009 The Cairo Project Authors
License: SIL Open Font License, Version 1.1
License URI: https://openfontlicense.org/
Source: https://fonts.google.com/specimen/Cairo
Files: assets/fonts/cairo/ (Arabic and Latin subsets, variable weight)

Almarai
Copyright 2018 Boutros International
Copyright 2019 The Almarai Project Authors
License: SIL Open Font License, Version 1.1
License URI: https://openfontlicense.org/
Source: https://fonts.google.com/specimen/Almarai
Files: assets/fonts/almarai/ (Arabic and Latin subsets, weights 400 and 700)

Khazaf Digits
A modified subset of Almarai: its ten digits, period and comma, placed on the Arabic-Indic digits and the Arabic decimal and thousands separators, and distributed under a name of its own. Used for number fields.
Copyright 2018 Boutros International
Copyright 2019 The Almarai Project Authors
Modified by Sultan, 2026
License: SIL Open Font License, Version 1.1
License URI: https://openfontlicense.org/
Files: assets/fonts/khazaf-digits/ (weights 400 and 700)

Product drawings (dallah, mabkhara, sadu)
Copyright 2026 Sultan, created for Khazaf Store
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Files: assets/images/*.svg

Line icons in patterns and CSS (truck, return, card, chat, chevrons, arrows, tab bar)
Copyright 2026 Sultan, drawn for Khazaf Store
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Screenshot
Screenshot of a demo store's front page, built with the theme's patterns and its own product drawings, Copyright 2026 Sultan, GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Files: screenshot.png
