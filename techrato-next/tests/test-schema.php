<?php
/**
 * Article structured data and the canonical rule.
 *
 * Run: php -n tests/test-schema.php
 */
define( 'ABSPATH', '/wp/' );
if ( ! defined( 'DATE_W3C' ) ) { define( 'DATE_W3C', 'Y-m-d\TH:i:sP' ); }

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

$STATE = array(
	'queried'  => 100,
	'is'       => array( 'author' => false, 'singular_post' => true, 'front' => false,
	                     'home' => false, 'singular' => true, 'cat' => false, '404' => false, 'search' => false ),
	'paged'    => 1,
	'seo'      => false,
	'types'    => array( 100 => 'news', 101 => 'review', 102 => 'fact-check' ),
	'author'   => array( 100 => 7, 101 => 7, 102 => 9 ),
	'meta'     => array(),
);

function add_action() {} function add_filter() {} function remove_action() {}
function __( $s, $d = '' ) { return $s; }
function apply_filters( $h, $v ) { global $STATE; return 'techrato_next_seo_handled_by_plugin' === $h ? $STATE['seo'] : $v; }
function home_url( $p = '/' ) { return 'https://techrato.com' . $p; }
function get_bloginfo( $k = 'name' ) { return 'تکراتو'; }
function get_permalink( $id ) { return 'https://techrato.com/post-' . (int) $id . '/'; }
function get_queried_object_id() { global $STATE; return $STATE['queried']; }
function get_the_title( $id ) { return 'تیتر مطلب ' . $id; }
function get_the_excerpt( $id ) { return 'خلاصه‌ی مطلب.'; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function get_post_time( $f, $g = false, $id = 0 ) { return '2026-12-01T09:00:00+00:00'; }
function get_post_modified_time( $f, $g = false, $id = 0 ) { return '2026-12-11T12:00:00+00:00'; }
function get_post_thumbnail_id( $id ) { return 100 === $id ? 55 : 0; }
function wp_get_attachment_image_src( $id, $size ) {
	$map = array( 'tk-16x9' => 'a-1600x900.jpg', 'tk-4x3' => 'a-1200x900.jpg', 'tk-1x1' => 'a-1200x1200.jpg' );
	return isset( $map[ $size ] ) ? array( 'https://techrato.com/i/' . $map[ $size ], 1, 1 ) : false;
}
function get_post_field( $f, $id ) { global $STATE; return $STATE['author'][ $id ] ?? 0; }
function get_the_terms( $id, $tax ) { global $STATE; return isset( $STATE['types'][ $id ] ) ? array( (object) array( 'slug' => $STATE['types'][ $id ] ) ) : array(); }
function is_wp_error( $t ) { return false; }
function get_post_meta( $id, $k, $single = false ) { global $STATE; return $STATE['meta'][ $id ][ $k ] ?? ( $single ? '' : array() ); }
function update_post_meta( $id, $k, $v ) { global $STATE; $STATE['meta'][ $id ][ $k ] = $v; }
function delete_post_meta( $id, $k ) { global $STATE; unset( $STATE['meta'][ $id ][ $k ] ); }
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $s ) ); }
function esc_url_raw( $u ) { return filter_var( (string) $u, FILTER_VALIDATE_URL ) ? $u : ''; }
function esc_url( $u ) { return $u; }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function current_time( $f = 'mysql', $g = 0 ) { return '2026-12-14 10:00:00'; }
function get_option( $k, $d = false ) { return 'page_for_posts' === $k ? 9 : 'Y/m/d'; }
function date_i18n( $f, $t = null ) { return date( $f, $t ?: time() ); }
function get_the_ID() { global $STATE; return $STATE['queried']; }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function get_query_var( $v ) { global $STATE; return 'paged' === $v ? $STATE['paged'] : ''; }
function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function get_userdata( $id ) { return (object) array( 'ID' => $id, 'display_name' => 'نیما رضایی', 'description' => 'بیو', 'user_url' => '' ); }
function get_user_meta( $id, $k, $s = false ) { return 9 === $id && 'tk_byline_org' === $k ? '1' : ''; }
function get_the_author_meta( $f, $id ) { $u = get_userdata( $id ); return $u->$f ?? ''; }
function get_author_posts_url( $id ) { return 'https://techrato.com/author/u' . $id . '/'; }
function get_avatar_url( $id, $a = array() ) { return 'https://avatar.test/' . $id; }
function count_user_posts( $id, $t = 'post', $p = true ) { return 10; }
function is_author() { global $STATE; return $STATE['is']['author']; }
function is_singular( $t = '' ) { global $STATE; return 'post' === $t ? $STATE['is']['singular_post'] : $STATE['is']['singular']; }
function is_front_page() { global $STATE; return $STATE['is']['front']; }
function is_home() { global $STATE; return $STATE['is']['home']; }
function is_category() { global $STATE; return $STATE['is']['cat']; }
function is_tag() { return false; } function is_tax() { return false; }
function is_post_type_archive() { return false; }
function is_404() { global $STATE; return $STATE['is']['404']; }
function is_search() { global $STATE; return $STATE['is']['search']; }
function get_queried_object() { return null; }
class WP_Term {}

require __DIR__ . '/../inc/content-types.php';
require __DIR__ . '/../inc/author-identity.php';
require __DIR__ . '/../inc/sources.php';
require __DIR__ . '/../inc/corrections.php';
require __DIR__ . '/../inc/schema.php';
require __DIR__ . '/../inc/canonical.php';

echo "\nنوع Schema از روی نوع محتوا\n";
check( 'خبر → NewsArticle', 'NewsArticle' === techrato_next_schema_type( 100 ) );
check( 'بررسی → Review', 'Review' === techrato_next_schema_type( 101 ) );
check( 'راستی‌آزمایی → ClaimReview', 'ClaimReview' === techrato_next_schema_type( 102 ) );

echo "\nگراف مقاله\n";
techrato_next_save_sources( 100, array(
	array( 'title' => 'بیانیه رسمی', 'url' => 'https://samsung.com/pr', 'publisher' => 'Samsung' ),
	array( 'title' => 'منبع داخلی', 'restricted' => '1' ),
) );
techrato_next_save_corrections( 100, array(
	array( 'kind' => 'typo', 'at' => '2026-12-02', 'internal' => 'تایپی' ),
	array( 'kind' => 'substantive', 'at' => '2026-12-11', 'note' => 'تاریخ عرضه اصلاح شد.' ),
) );

$g = techrato_next_schema_article();
$byId = array();
foreach ( $g as $node ) { $byId[ $node['@type'] ] = $node; }
$a = $byId['NewsArticle'];

check( 'تیتر و نشانی', 'تیتر مطلب 100' === $a['headline'] && 'https://techrato.com/post-100/' === $a['url'] );
check( 'تاریخ انتشار و ویرایش', isset( $a['datePublished'], $a['dateModified'] ) && $a['datePublished'] !== $a['dateModified'] );
check( 'هر سه برش تصویر', 3 === count( $a['image'] ), implode( ' ', $a['image'] ) );
check( 'نویسنده به گره Person وصل است', isset( $a['author']['@id'] ) && str_contains( $a['author']['@id'], '#person' ) );
check( 'گره Person در گراف هست', isset( $byId['Person'] ) );
check( 'گره WebSite تعریف شده', isset( $byId['WebSite'] ) );
check( 'isPartOf به همان WebSite اشاره دارد', $a['isPartOf']['@id'] === $byId['WebSite']['@id'] );
check( 'ناشر تعریف شده', isset( $byId['NewsMediaOrganization'] ) );

check( 'فقط منبع عمومی در citation', 1 === count( $a['citation'] ), count( $a['citation'] ) . ' مورد' );
check( 'منبع داخلی وارد citation نشده', 'بیانیه رسمی' === $a['citation'][0]['name'] );
check( 'فقط اصلاح عمومی در correction', 1 === count( $a['correction'] ) );
check( 'یادداشت اصلاح درست است', 'تاریخ عرضه اصلاح شد.' === $a['correction'][0]['text'] );

echo "\nمطلب با نام تحریریه\n";
$STATE['queried'] = 102;
$g2 = techrato_next_schema_article();
$a2 = $g2[0];
check( 'نویسنده سازمان است، نه شخص', $a2['author']['@id'] === home_url( '/#organization' ) );
check( 'گره Person بی‌مورد ساخته نشده', 3 === count( $g2 ), count( $g2 ) . ' گره' );
$STATE['queried'] = 100;

echo "\nخروجی JSON-LD\n";
ob_start(); techrato_next_schema_output(); $out = ob_get_clean();
check( 'چاپ شد', str_contains( $out, 'NewsArticle' ) );
check( 'فارسی escape نشده', str_contains( $out, 'تیتر مطلب' ) );
$STATE['seo'] = true;
ob_start(); techrato_next_schema_output(); $out = ob_get_clean();
check( 'با افزونه سئو ساکت می‌ماند', '' === $out );
$STATE['seo'] = false;

echo "\ncanonical\n";
check( 'مطلب به خودش', 'https://techrato.com/post-100/' === techrato_next_canonical_url() );

$STATE['is']['singular'] = false; $STATE['is']['singular_post'] = false;
$STATE['is']['front'] = true;
check( 'صفحه نخست', 'https://techrato.com/' === techrato_next_canonical_url() );

$STATE['is']['front'] = false; $STATE['is']['author'] = true; $STATE['queried'] = 7;
check( 'صفحه نویسنده', 'https://techrato.com/author/u7/' === techrato_next_canonical_url() );

$STATE['paged'] = 3;
check( 'صفحه ۳ به خودش، نه به صفحه ۱',
	'https://techrato.com/author/u7/page/3/' === techrato_next_canonical_url(),
	techrato_next_canonical_url() );
$STATE['paged'] = 1;

$STATE['is']['author'] = false; $STATE['is']['search'] = true;
check( 'نتیجه جست‌وجو canonical نمی‌گیرد', '' === techrato_next_canonical_url() );
$STATE['is']['search'] = false; $STATE['is']['404'] = true;
check( 'صفحه ۴۰۴ canonical نمی‌گیرد', '' === techrato_next_canonical_url() );
$STATE['is']['404'] = false;

echo "\ncanonical در پیش‌نمایش /next\n";
define( 'TK_NEXT_PREVIEWING', true );
$STATE['is']['front'] = true;
check( 'در پیش‌نمایش هیچ canonical چاپ نمی‌شود', '' === techrato_next_canonical_url() );

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
