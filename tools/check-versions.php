<?php
/**
 * Checks that the theme version in style.css ("Version") equals the
 * "Stable tag" in readme.txt, before a release is packaged.
 *
 * Usage (plain PHP, no WordPress needed): php tools/check-versions.php
 * Exit code 0 when both match, 1 when they differ or one is missing.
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
 * Reads one "Key: value" header line from a theme file, like get_file_data().
 *
 * @param string $file Path to the file.
 * @param string $key  Header name.
 * @return string The value, or an empty string when the file or the header is missing.
 */
function mizan_store_read_header( $file, $key ) {
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$content = (string) file_get_contents( $file, false, null, 0, 8192 );

	if ( preg_match( '/^[ \t\/*#@]*' . preg_quote( $key, '/' ) . ':(.*)$/mi', $content, $match ) ) {
		return trim( $match[1] );
	}

	return '';
}

$mizan_store_version    = mizan_store_read_header( $mizan_store_theme_dir . '/style.css', 'Version' );
$mizan_store_stable_tag = mizan_store_read_header( $mizan_store_theme_dir . '/readme.txt', 'Stable tag' );

echo 'style.css Version:     ' . ( '' !== $mizan_store_version ? $mizan_store_version : '(missing)' ) . PHP_EOL;
echo 'readme.txt Stable tag: ' . ( '' !== $mizan_store_stable_tag ? $mizan_store_stable_tag : '(missing)' ) . PHP_EOL;

if ( '' === $mizan_store_version || '' === $mizan_store_stable_tag || $mizan_store_version !== $mizan_store_stable_tag ) {
	echo 'Mismatch: set both to the same version before packaging.' . PHP_EOL;
	exit( 1 );
}

echo 'OK: the versions match.' . PHP_EOL;
exit( 0 );
