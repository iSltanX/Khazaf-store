<?php
/**
 * Checks that the theme's version number is the same everywhere it is
 * written, before a release is packaged:
 *
 *   style.css                    Version
 *   readme.txt                   Stable tag, and the newest changelog entry
 *   languages/khazaf-store.pot    Project-Id-Version
 *   languages/ar.po              Project-Id-Version
 *   README.md                    the version line of each language
 *
 * Usage (plain PHP, no WordPress needed): php tools/check-versions.php
 * Exit code 0 when every place agrees, 1 when one differs or is missing.
 * Development tool only: it is left out of the theme zip.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$khazaf_store_theme_dir = dirname( __DIR__ );

/**
 * Reads the first match of a pattern in a file.
 *
 * @param string $file    Path to the file, relative to the theme.
 * @param string $pattern Regular expression with the version in its first group.
 * @return string The version, or an empty string when the file or the match is missing.
 */
function khazaf_store_read_version( $file, $pattern ) {
	$path = dirname( __DIR__ ) . '/' . $file;

	if ( ! is_readable( $path ) ) {
		return '';
	}

	return preg_match( $pattern, (string) file_get_contents( $path ), $match ) ? trim( $match[1] ) : '';
}

$khazaf_store_places = array(
	'style.css Version'                 => khazaf_store_read_version( 'style.css', '/^[ \t\/*#@]*Version:(.*)$/mi' ),
	'readme.txt Stable tag'             => khazaf_store_read_version( 'readme.txt', '/^Stable tag:(.*)$/mi' ),
	'readme.txt newest changelog entry' => khazaf_store_read_version( 'readme.txt', '/^== Changelog ==\s+= ([0-9][^ =]*) =/m' ),
	'languages/khazaf-store.pot'         => khazaf_store_read_version( 'languages/khazaf-store.pot', '/^"Project-Id-Version: Khazaf Store ([^\\\\"]+)/m' ),
	'languages/ar.po'                   => khazaf_store_read_version( 'languages/ar.po', '/^"Project-Id-Version: Khazaf Store ([^\\\\"]+)/m' ),
	'README.md (Arabic)'                => khazaf_store_read_version( 'README.md', '/الإصدار ([0-9][0-9.]*[0-9])\s*$/mu' ),
	'README.md (English)'               => khazaf_store_read_version( 'README.md', '/^\s*Version ([0-9][0-9.]*[0-9])\s*$/m' ),
);

$khazaf_store_expected = $khazaf_store_places['style.css Version'];
$khazaf_store_failed   = '' === $khazaf_store_expected;

foreach ( $khazaf_store_places as $khazaf_store_place => $khazaf_store_found ) {
	$khazaf_store_ok     = '' !== $khazaf_store_found && $khazaf_store_found === $khazaf_store_expected;
	$khazaf_store_failed = $khazaf_store_failed || ! $khazaf_store_ok;

	echo str_pad( $khazaf_store_place . ':', 38 ) . ( '' !== $khazaf_store_found ? $khazaf_store_found : '(missing)' ) . ( $khazaf_store_ok ? '' : '   <-- differs' ) . PHP_EOL;
}

if ( $khazaf_store_failed ) {
	echo 'Mismatch: write the same version in every place before packaging.' . PHP_EOL;
	exit( 1 );
}

echo 'OK: the version is ' . $khazaf_store_expected . ' everywhere.' . PHP_EOL;
exit( 0 );
