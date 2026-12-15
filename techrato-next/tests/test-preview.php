<?php
/**
 * The /next preview routing: which requests it claims, how it strips the
 * segment, and which addresses it must never touch.
 *
 * Run: php -n tests/test-preview.php
 */
define( 'ABSPATH', '/wp/' );

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function wp_unslash( $v ) { return $v; }
function add_filter() {} function add_action() {}
// Returning true here makes the file define its helpers and then stop before
// it starts changing the request.
function is_admin() { return true; }

require __DIR__ . '/../plugin/techrato-next-preview/techrato-next-preview.php';

echo "\nکدام درخواست‌ها مال پیش‌نمایش است\n";
foreach ( array( '/next', '/next/', '/next/some-post/', '/next/author/nima/', '/next/?s=x' ) as $uri ) {
	check( "می‌گیرد: {$uri}", tk_next_is_preview( $uri ) );
}
foreach ( array( '/', '/some-post/', '/nextcloud/', '/next-year/', '/category/next/', '/wp-admin/' ) as $uri ) {
	check( "نمی‌گیرد: {$uri}", ! tk_next_is_preview( $uri ) );
}

echo "\nبرداشتن پیشوند\n";
$cases = array(
	'/next'                  => '/',
	'/next/'                 => '/',
	'/next/some-post/'       => '/some-post/',
	'/next/author/nima/'     => '/author/nima/',
	'/next/page/2/'          => '/page/2/',
	'/next/?s=گوشی'          => '/?s=گوشی',
	'/next/cat/x/?page=2'    => '/cat/x/?page=2',
);
foreach ( $cases as $in => $want ) {
	$got = tk_next_strip_prefix( $in );
	check( "{$in} → {$want}", $want === $got, $got );
}

echo "\nگذاشتن پیشوند روی لینک‌های قالب\n";
$cases = array(
	'https://techrato.com/'             => 'https://techrato.com/next/',
	'https://techrato.com/some-post/'   => 'https://techrato.com/next/some-post/',
	'https://techrato.com/?s=x'         => 'https://techrato.com/next/?s=x',
	'https://techrato.com/a/#more-2'    => 'https://techrato.com/next/a/#more-2',
);
foreach ( $cases as $in => $want ) {
	$got = tk_next_add_prefix( $in );
	check( basename( $in ) ?: '/', $want === $got, $got );
}

echo "\nنشانی‌هایی که نباید دست بخورند\n";
$untouched = array(
	'https://techrato.com/wp-admin/admin-ajax.php',
	'https://techrato.com/wp-login.php',
	'https://techrato.com/wp-json/wp/v2/posts',
	'https://techrato.com/wp-content/themes/techrato-next/style.css',
	'https://techrato.com/wp-includes/js/jquery.js',
	'https://techrato.com/xmlrpc.php',
);
foreach ( $untouched as $url ) {
	check( parse_url( $url, PHP_URL_PATH ), $url === tk_next_add_prefix( $url ), tk_next_add_prefix( $url ) );
}

echo "\nپیشوند دوبار اضافه نمی‌شود\n";
$once  = tk_next_add_prefix( 'https://techrato.com/some-post/' );
$twice = tk_next_add_prefix( $once );
check( 'اعمال دوباره چیزی عوض نمی‌کند', $once === $twice, $twice );

echo "\nرفت و برگشت\n";
foreach ( array( '/', '/some-post/', '/author/nima/' ) as $path ) {
	$round = tk_next_strip_prefix( tk_next_add_prefix( 'https://techrato.com' . $path ) );
	check( "{$path} پس از رفت و برگشت همان می‌ماند", $path === $round, $round );
}

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
