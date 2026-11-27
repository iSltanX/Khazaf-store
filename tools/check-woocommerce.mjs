/**
 * Checks the theme's WooCommerce styles against a running store.
 *
 * The theme styles WooCommerce blocks through three kinds of class:
 *
 *   wp-block-woocommerce-*   block wrappers, named after the block;
 *   wc-block-components-*    WooCommerce's shared components;
 *   wc-block-*               elements inside a block, which WooCommerce may
 *                            rename in any release.
 *
 * After a WooCommerce update, a renamed class makes its rule dead without any
 * error. This script visits the store's pages, looks for every WooCommerce
 * class the theme's CSS names, and lists the ones it never met. It also loads
 * the cart at 320px and 390px with a product in it and fails if the page is
 * wider than the screen, because the cart row needs a rule of its own there
 * (see assets/css/blocks/woocommerce-cart.css).
 *
 * Usage, from a folder where Playwright is installed (npm install playwright):
 *
 *   node /path/to/khazaf-store/tools/check-woocommerce.mjs <store-url> [--order-url=<url>]
 *
 * The store needs at least one simple product in stock. Nothing is bought: a
 * product is added to the cart of a throwaway browser session, and the
 * checkout button is pressed only on an empty form, to see its errors. Order
 * confirmation classes are checked only with --order-url, the address of an
 * "order received" page the session may see (a guest order placed minutes ago).
 *
 * Exit code 0 when every class was found and the cart fits; 1 otherwise.
 *
 * Last run clean against WooCommerce 11.3.1 on WordPress 7.1.
 */

import { createRequire } from 'node:module';
import { readFileSync, readdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const requireFromCwd = createRequire( join( process.cwd(), 'index.js' ) );
const { chromium } = requireFromCwd( 'playwright' );

const themeDir = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const args = process.argv.slice( 2 );
const base = ( args.find( ( arg ) => ! arg.startsWith( '--' ) ) || '' ).replace( /\/$/, '' );
const orderUrl = ( args.find( ( arg ) => arg.startsWith( '--order-url=' ) ) || '' ).slice( 12 );

if ( ! base ) {
	console.error( 'Usage: node check-woocommerce.mjs <store-url> [--order-url=<url>]' );
	process.exit( 1 );
}

// Classes that exist only in a state this script does not produce.
const STATE_ONLY = [
	// The sticky "Proceed to checkout" container appears while the cart is taller than the screen.
	'wc-block-cart__submit-container--sticky',
	// Shown after a filter is applied.
	'wc-block-product-filter-clear-button',
];

function themeClasses() {
	const files = [ join( themeDir, 'style.css' ) ];
	const blocksDir = join( themeDir, 'assets/css/blocks' );
	readdirSync( blocksDir )
		.filter( ( name ) => name.endsWith( '.css' ) )
		.forEach( ( name ) => files.push( join( blocksDir, name ) ) );

	const found = new Map();
	files.forEach( ( file ) => {
		const css = readFileSync( file, 'utf8' ).replace( /\/\*[\s\S]*?\*\//g, '' );
		const matches = css.match( /\.(?:wc-block-|wp-block-woocommerce-)[A-Za-z0-9_-]*[A-Za-z0-9]/g ) || [];
		matches.forEach( ( match ) => {
			const name = match.slice( 1 );
			if ( ! found.has( name ) ) {
				found.set( name, file.slice( themeDir.length + 1 ) );
			}
		} );
	} );
	return found;
}

const wanted = themeClasses();
const seen = new Set();
const problems = [];

const browser = await chromium.launch( { headless: true } );
const context = await browser.newContext( { viewport: { width: 1280, height: 900 } } );
const page = await context.newPage();

async function scan() {
	const names = [ ...wanted.keys() ].filter( ( name ) => ! seen.has( name ) );
	const present = await page.evaluate(
		( list ) => list.filter( ( name ) => document.getElementsByClassName( name ).length > 0 ),
		names
	);
	present.forEach( ( name ) => seen.add( name ) );
}

async function visit( path ) {
	await page.goto( path.startsWith( 'http' ) ? path : base + path, { waitUntil: 'networkidle' } );
	await page.waitForTimeout( 800 );
	await scan();
}

await visit( '/' );
await visit( '/?post_type=product' );

// A simple product in stock, and a product with options, from the shop page.
const products = await page.evaluate( () => {
	const simple = document.querySelector( '[data-product_id].add_to_cart_button, button[data-product_id], a[href*="add-to-cart="]' );
	const links = [ ...document.querySelectorAll( '.wc-block-product a[href], li.product a[href]' ) ].map( ( link ) => link.href );
	let id = simple ? simple.getAttribute( 'data-product_id' ) : null;
	if ( ! id && simple && simple.href ) {
		id = new URL( simple.href ).searchParams.get( 'add-to-cart' );
	}
	return { id, links: [ ...new Set( links ) ].filter( ( href ) => /\/product\/|[?&]product=/.test( href ) ).slice( 0, 6 ) };
} );

for ( const link of products.links ) {
	await visit( link );
}

if ( products.id ) {
	await visit( '/?add-to-cart=' + products.id );
	const miniCart = page.locator( '.wc-block-mini-cart__button' ).first();
	if ( await miniCart.count() ) {
		await miniCart.click().catch( () => {} );
		await page.waitForTimeout( 2000 );
		await scan();
	}

	await visit( '/?pagename=cart' );
	if ( ! /cart/.test( page.url() ) ) {
		await visit( '/cart/' );
	}

	// The cart with a product in it must fit phones, down to 320px.
	for ( const width of [ 320, 390 ] ) {
		await page.setViewportSize( { width, height: 800 } );
		await page.reload( { waitUntil: 'networkidle' } );
		await page.waitForTimeout( 800 );
		await scan();
		const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
		if ( overflow > 0 ) {
			problems.push( `The cart is ${ overflow }px wider than a ${ width }px screen.` );
		}
	}
	await page.setViewportSize( { width: 1280, height: 900 } );

	await visit( '/checkout/' );
	await page.waitForSelector( '.wc-block-components-checkout-place-order-button', { timeout: 20000 } ).catch( () => {} );
	await page.waitForTimeout( 1500 );
	await scan();

	// The order note field, and the field errors of an empty form. An empty
	// form cannot place an order, so pressing the button only shows the errors.
	const note = page.locator( '.wc-block-checkout__add-note input[type="checkbox"]' ).first();
	if ( await note.count() ) {
		await note.check().catch( () => {} );
	}
	const email = page.locator( '#email' ).first();
	if ( ( await email.count() ) && '' === ( await email.inputValue() ) ) {
		await page.locator( '.wc-block-components-checkout-place-order-button' ).first().click().catch( () => {} );
		await page.waitForTimeout( 2000 );
	}
	await scan();
} else {
	problems.push( 'No simple product in stock was found on the shop page, so the cart and checkout were not checked.' );
}

if ( orderUrl ) {
	await visit( orderUrl );
}

await browser.close();

const missing = [];
const skipped = [];
wanted.forEach( ( file, name ) => {
	if ( seen.has( name ) ) {
		return;
	}
	if ( STATE_ONLY.includes( name ) || ( ! orderUrl && name.includes( 'order-confirmation' ) ) ) {
		skipped.push( name );
		return;
	}
	// A prefix written for an attribute selector, as in [class*="wc-block-cart-"].
	if ( name.endsWith( '-' ) ) {
		return;
	}
	missing.push( `${ name }  (${ file })` );
} );

console.log( `WooCommerce classes named in the theme's CSS: ${ wanted.size }` );
console.log( `Found on the store's pages: ${ seen.size }` );
if ( skipped.length ) {
	console.log( `Not checked (they need a state or page this run did not reach): ${ skipped.length }` );
	skipped.forEach( ( name ) => console.log( '  - ' + name ) );
}
if ( missing.length ) {
	console.log( `Not found, so their rules no longer apply: ${ missing.length }` );
	missing.forEach( ( line ) => console.log( '  ✗ ' + line ) );
}
problems.forEach( ( line ) => console.log( '  ✗ ' + line ) );

if ( missing.length || problems.length ) {
	process.exit( 1 );
}
console.log( 'All good.' );
