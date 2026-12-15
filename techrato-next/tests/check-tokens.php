<?php
/**
 * Every --tk-* custom property the stylesheet reads must be defined by
 * inc/tokens.php, and every token defined should be reachable.
 */
define( 'ABSPATH', 1 );
$dir = '/home/user/pandora/techrato-next';
require $dir . '/inc/tokens.php';

$css = techrato_next_token_css();
preg_match_all( '/--tk-[a-z0-9-]+(?=\s*:)/', $css, $m );
$defined = array_unique( $m[0] );

$sheet = file_get_contents( $dir . '/style.css' );
preg_match_all( '/var\(\s*(--tk-[a-z0-9-]+)/', $sheet, $u );
$used = array_unique( $u[1] );

$missing = array_diff( $used, $defined );
$unused  = array_diff( $defined, $used );

printf( "توکن تعریف‌شده: %d\n", count( $defined ) );
printf( "توکن استفاده‌شده در style.css: %d\n", count( $used ) );

if ( $missing ) {
	echo "\nFAIL — استفاده شده ولی تعریف نشده:\n";
	foreach ( $missing as $t ) { echo "  $t\n"; }
} else {
	echo "ok   هر توکنی که استایل می‌خواند، تعریف شده است\n";
}

// Dark mode must not invent a token that light mode lacks.
$darkOnly = array();
foreach ( array_keys( techrato_next_dark_tokens() ) as $name ) {
	if ( ! in_array( '--tk-' . $name, $defined, true ) ) { $darkOnly[] = $name; }
}
if ( $darkOnly ) {
	echo "FAIL — توکن فقط در حالت تاریک: " . implode( ', ', $darkOnly ) . "\n";
} else {
	echo "ok   حالت تاریک فقط مقدار عوض می‌کند، توکن تازه نمی‌سازد\n";
}

/*
 * Every url() in every stylesheet must point at a file that is really there.
 *
 * A wrong font or image path shows up nowhere in the markup and breaks no
 * test that reads the HTML - the page simply renders in the fallback
 * typeface, which is easy to mistake for the font not having loaded yet.
 */
$brokenUrls = array();
foreach ( array( '/style.css', '/assets/css/editor.css' ) as $rel ) {
	$css  = file_get_contents( $dir . $rel );
	$base = dirname( $dir . $rel );
	preg_match_all( '/url\(\s*["\']?([^"\')]+)["\']?\s*\)/', $css, $m );
	foreach ( $m[1] as $url ) {
		// Only local paths can be checked from here.
		if ( preg_match( '#^(https?:|data:|//)#', $url ) ) { continue; }
		if ( ! file_exists( $base . '/' . $url ) ) {
			$brokenUrls[] = ltrim( $rel, '/' ) . ' → ' . $url;
		}
	}
}
if ( $brokenUrls ) {
	echo "FAIL — فایلی که استایل صدا می‌زند وجود ندارد:\n";
	foreach ( $brokenUrls as $b ) { echo "  $b\n"; }
} else {
	echo "ok   هر فایلی که استایل صدا می‌زند، سر جایش هست\n";
}

echo "\nتوکن‌های تعریف‌شده ولی هنوز به کار نرفته (طبیعی در نسخه ۱):\n  " . count( $unused ) . " مورد\n";
exit( $missing || $darkOnly || $brokenUrls ? 1 : 0 );
