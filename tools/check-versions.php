<?php
/**
 * Checks that the theme's version number is the same everywhere it is
 * written, before a release is packaged:
 *
 *   style.css                    Version
 *   readme.txt                   Stable tag, and the newest changelog entry
 *   languages/mizan-store.pot    Project-Id-Version
 *   languages/ar.po              Project-Id-Version
 *   README.md                    the version line of each language
 *
 * Usage (plain PHP, no WordPress needed): php tools/check-versions.php
 * Exit code 0 when every place agrees, 1 when one differs or is missing.
 * Development tool only: it is left out of the theme zip.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$mizan_store_theme_dir = dirname( __DIR__ );

/**
 * Reads the first match of a pattern in a file.
 *
 * @param string $file    Path to the file, relative to the theme.
 * @param string $pattern Regular expression with the version in its first group.
 * @return string The version, or an empty string when the file or the match is missing.
 */
function mizan_store_read_version( $file, $pattern ) {
	$path = dirname( __DIR__ ) . '/' . $file;

	if ( ! is_readable( $path ) ) {
		return '';
	}

	return preg_match( $pattern, (string) file_get_contents( $path ), $match ) ? trim( $match[1] ) : '';
}

$mizan_store_places = array(
	'style.css Version'                 => mizan_store_read_version( 'style.css', '/^[ \t\/*#@]*Version:(.*)$/mi' ),
	'readme.txt Stable tag'             => mizan_store_read_version( 'readme.txt', '/^Stable tag:(.*)$/mi' ),
	'readme.txt newest changelog entry' => mizan_store_read_version( 'readme.txt', '/^== Changelog ==\s+= ([0-9][^ =]*) =/m' ),
	'languages/mizan-store.pot'         => mizan_store_read_version( 'languages/mizan-store.pot', '/^"Project-Id-Version: Mizan Store ([^\\\\"]+)/m' ),
	'languages/ar.po'                   => mizan_store_read_version( 'languages/ar.po', '/^"Project-Id-Version: Mizan Store ([^\\\\"]+)/m' ),
	'README.md (Arabic)'                => mizan_store_read_version( 'README.md', '/الإصدار ([0-9][0-9.]*[0-9])\s*$/mu' ),
	'README.md (English)'               => mizan_store_read_version( 'README.md', '/^\s*Version ([0-9][0-9.]*[0-9])\s*$/m' ),
);

$mizan_store_expected = $mizan_store_places['style.css Version'];
$mizan_store_failed   = '' === $mizan_store_expected;

foreach ( $mizan_store_places as $mizan_store_place => $mizan_store_found ) {
	$mizan_store_ok     = '' !== $mizan_store_found && $mizan_store_found === $mizan_store_expected;
	$mizan_store_failed = $mizan_store_failed || ! $mizan_store_ok;

	echo str_pad( $mizan_store_place . ':', 38 ) . ( '' !== $mizan_store_found ? $mizan_store_found : '(missing)' ) . ( $mizan_store_ok ? '' : '   <-- differs' ) . PHP_EOL;
}

if ( $mizan_store_failed ) {
	echo 'Mismatch: write the same version in every place before packaging.' . PHP_EOL;
	exit( 1 );
}

echo 'OK: the version is ' . $mizan_store_expected . ' everywhere.' . PHP_EOL;
exit( 0 );
