/**
 * Walks a site that runs the theme and checks every page it finds for the
 * things the theme promises on all of them.
 *
 * On each page, at a phone width (320px) and a desktop width (1280px):
 *
 *   - the server answered 200 (or 404 for the not-found test);
 *   - exactly one h1;
 *   - no PHP error printed into the page, and no JavaScript error;
 *   - the page is not wider than the screen;
 *   - nothing was requested from another site.
 *
 * It works with or without WooCommerce: it follows the links of the home
 * page's header and footer, and adds a search, a missing page and, when the
 * store has them, the shop, a product, the cart, the checkout and the account.
 *
 * Usage, from a folder where Playwright is installed (npm install playwright):
 *
 *   node /path/to/khazaf-store/tools/check-pages.mjs <site-url> [more paths…]
 *
 * Exit code 0 when every page passed; 1 otherwise.
 */

import { createRequire } from 'node:module';
import { join } from 'node:path';

const requireFromCwd = createRequire( join( process.cwd(), 'index.js' ) );
const { chromium } = requireFromCwd( 'playwright' );

const args = process.argv.slice( 2 );
const base = ( args[ 0 ] || '' ).replace( /\/$/, '' );

if ( ! base ) {
	console.error( 'Usage: node check-pages.mjs <site-url> [more paths…]' );
	process.exit( 1 );
}

const origin = new URL( base ).origin;
const browser = await chromium.launch( { headless: true } );

// Pages to visit: what the home page links to, plus the fixed set.
const discover = await browser.newPage( { viewport: { width: 1280, height: 900 } } );
await discover.goto( base + '/', { waitUntil: 'networkidle' } );
const linked = await discover.evaluate( ( siteOrigin ) => {
	const links = [ ...document.querySelectorAll( 'header a[href], footer a[href], main a[href]' ) ]
		.map( ( link ) => link.href.split( '#' )[ 0 ] )
		.filter( ( href ) => href.startsWith( siteOrigin ) && ! /wp-admin|wp-login|add-to-cart=|\/feed\/|\?filter|\?rating|\?orderby/.test( href ) );
	return [ ...new Set( links ) ].slice( 0, 30 );
}, origin );
await discover.close();

const pages = new Map();
pages.set( base + '/', 200 );
linked.forEach( ( href ) => pages.set( href, 200 ) );
pages.set( base + '/?s=a', 200 );
pages.set( base + '/this-page-does-not-exist-' + Date.now() + '/', 404 );
args.slice( 1 ).forEach( ( path ) => pages.set( path.startsWith( 'http' ) ? path : base + path, 200 ) );

let failed = 0;

for ( const width of [ 320, 1280 ] ) {
	const context = await browser.newContext( { viewport: { width, height: 900 } } );

	for ( const [ url, expected ] of pages ) {
		const page = await context.newPage();
		const errors = [];
		const outside = new Set();

		page.on( 'pageerror', ( error ) => errors.push( String( error ).slice( 0, 120 ) ) );
		page.on( 'console', ( message ) => {
			// A missing page logs its own 404; that is the test, not an error.
			if ( 'error' === message.type() && ! ( 404 === expected && /404/.test( message.text() ) ) ) {
				errors.push( message.text().slice( 0, 120 ) );
			}
		} );
		page.on( 'request', ( request ) => {
			const requested = request.url();
			if ( /^https?:/.test( requested ) && ! requested.startsWith( origin ) ) {
				outside.add( new URL( requested ).host );
			}
		} );

		let status = 0;
		let found = { h1: -1, php: false, overflow: 0 };

		try {
			const response = await page.goto( url, { waitUntil: 'networkidle', timeout: 45000 } );
			status = response ? response.status() : 0;
			await page.waitForTimeout( 500 );
			found = await page.evaluate( () => ( {
				h1: document.querySelectorAll( 'h1' ).length,
				php: /<b>(Fatal error|Parse error|Warning|Notice|Deprecated)<\/b>:/.test( document.body.innerHTML ),
				overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
			} ) );
		} catch ( error ) {
			errors.push( String( error.message ).slice( 0, 120 ) );
		}

		const problems = [];
		if ( status !== expected ) {
			problems.push( `status ${ status }, expected ${ expected }` );
		}
		if ( 1 !== found.h1 ) {
			problems.push( `${ found.h1 } h1` );
		}
		if ( found.php ) {
			problems.push( 'a PHP error is printed in the page' );
		}
		if ( found.overflow > 0 ) {
			problems.push( `${ found.overflow }px wider than the screen` );
		}
		if ( errors.length ) {
			problems.push( 'JavaScript: ' + errors[ 0 ] );
		}
		if ( outside.size ) {
			problems.push( 'requests to ' + [ ...outside ].join( ', ' ) );
		}

		if ( problems.length ) {
			failed++;
		}

		console.log( `${ problems.length ? 'FAIL' : 'PASS' }  ${ String( width ).padStart( 4 ) }  ${ decodeURI( url.slice( origin.length ) ) || '/' }${ problems.length ? '   [' + problems.join( '; ' ) + ']' : '' }` );
		await page.close();
	}

	await context.close();
}

await browser.close();

console.log( `\n${ pages.size } pages at two widths, ${ failed } failed.` );
process.exit( failed ? 1 : 0 );
