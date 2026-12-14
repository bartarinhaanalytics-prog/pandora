<?php
/**
 * The type registry, type-aware addresses and the redirect registry.
 *
 * Run: php -n tests/test-content-types.php
 */
define( 'ABSPATH', '/wp/' );

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

/* ---- the slice of WordPress this code touches ---- */
$STATE = array( 'terms' => array(), 'meta' => array(), 'filters' => array(), 'redirect' => null );

function add_action() {} function add_filter( $h, $cb = null ) {}
function __( $s, $d = '' ) { return $s; }
function apply_filters( $hook, $value ) {
	global $STATE;
	return isset( $STATE['filters'][ $hook ] ) ? $STATE['filters'][ $hook ] : $value;
}
function register_taxonomy() {} function term_exists() { return true; }
function wp_insert_term() {} function get_option( $k, $d = false ) { return $d; }
function update_option() {} function is_wp_error( $t ) { return false; }
function get_the_ID() { return 0; }
function home_url( $p = '' ) { return 'https://techrato.com/' . ltrim( $p, '/' ); }
function user_trailingslashit( $p ) { return rtrim( $p, '/' ) . '/'; }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function wp_list_pluck( $a, $f ) { return array_map( function ( $x ) use ( $f ) { return $x[ $f ]; }, $a ); }
function add_rewrite_rule() {} function flush_rewrite_rules() {}
function get_the_terms( $id, $tax ) {
	global $STATE;
	return isset( $STATE['terms'][ $id ] ) ? array( (object) array( 'slug' => $STATE['terms'][ $id ] ) ) : array();
}
function get_post_meta( $id, $key, $single = false ) {
	global $STATE;
	$v = isset( $STATE['meta'][ $id ][ $key ] ) ? $STATE['meta'][ $id ][ $key ] : array();
	return $single ? ( $v ? $v[0] : '' ) : $v;
}
function add_post_meta( $id, $key, $value ) {
	global $STATE;
	$STATE['meta'][ $id ][ $key][] = $value;
}
class WP_Post {
	public $ID; public $post_type = 'post'; public $post_status = 'publish'; public $post_name = '';
	public function __construct( $id = 0, $name = '', $status = 'publish', $type = 'post' ) {
		$this->ID = $id; $this->post_name = $name; $this->post_status = $status; $this->post_type = $type;
	}
}
class WP_Term {}

/** Posts this run knows about: id => slug. */
$SLUGS = array( 10 => 'sample-10', 13 => 'galaxy-s27' );

function get_permalink( $post ) {
	global $SLUGS;
	$id   = is_object( $post ) ? $post->ID : (int) $post;
	$slug = isset( $SLUGS[ $id ] ) ? $SLUGS[ $id ] : 'post-' . $id;

	return techrato_next_type_permalink( home_url( '/?p=' . $id ), new WP_Post( $id, $slug ) );
}

require __DIR__ . '/../inc/content-types.php';
require __DIR__ . '/../inc/permalinks.php';

echo "\nرجیستری انواع محتوا\n";
$types = techrato_next_content_types();
check( 'هر ۱۲ نوع سند تعریف شده', 12 === count( $types ), count( $types ) . ' نوع' );

$missing = array();
foreach ( $types as $key => $t ) {
	foreach ( array( 'label', 'prefix', 'intent', 'blocks', 'gate', 'schema' ) as $field ) {
		if ( empty( $t[ $field ] ) ) { $missing[] = "$key.$field"; }
	}
}
check( 'هیچ نوعی فیلد جا نینداخته', empty( $missing ), implode( ', ', $missing ) );

$prefixes = wp_list_pluck( $types, 'prefix' );
check( 'هیچ دو نوعی پیشوند یکسان ندارند', count( $prefixes ) === count( array_unique( $prefixes ) ) );
check( 'نوع ناشناس null می‌دهد', null === techrato_next_type( 'not-a-type' ) );

echo "\nنوع یک مطلب\n";
$STATE['terms'][10] = 'insight';
check( 'نوع ذخیره‌شده خوانده می‌شود', 'insight' === techrato_next_post_type_key( 10 ) );
check( 'مطلب بدون نوع، خبر است', 'news' === techrato_next_post_type_key( 11 ) );
$STATE['terms'][12] = 'something-removed';
check( 'نوع حذف‌شده به خبر برمی‌گردد', 'news' === techrato_next_post_type_key( 12 ) );

echo "\nنشانی‌ها وقتی کلید خاموش است (پیش‌فرض)\n";
check( 'کلید پیش‌فرض خاموش است', ! techrato_next_type_urls_enabled() );
$plain = techrato_next_type_permalink( 'https://techrato.com/?p=10', new WP_Post( 10, 'sample-10' ) );
check( 'نشانی دست نمی‌خورد', 'https://techrato.com/?p=10' === $plain, $plain );

echo "\nنشانی‌ها وقتی کلید روشن است\n";
$STATE['filters']['techrato_next_type_urls'] = true;
$url = techrato_next_type_permalink( 'https://techrato.com/?p=10', new WP_Post( 10, 'sample-10' ) );
check( 'تحلیل زیر /insight/ می‌رود', 'https://techrato.com/insight/sample-10/' === $url, $url );

$STATE['terms'][13] = 'review';
$rev = techrato_next_type_permalink( 'x', new WP_Post( 13, 'galaxy-s27' ) );
check( 'بررسی زیر /reviews/ می‌رود', 'https://techrato.com/reviews/galaxy-s27/' === $rev, $rev );

$draft = techrato_next_type_permalink( 'preview-link', new WP_Post( 14, '', 'draft' ) );
check( 'پیش‌نویس لینک پیش‌نمایش خودش را نگه می‌دارد', 'preview-link' === $draft, $draft );

$page = techrato_next_type_permalink( 'page-link', new WP_Post( 15, 'about', 'publish', 'page' ) );
check( 'برگه‌ها دست نمی‌خورند', 'page-link' === $page, $page );

echo "\nنرمال‌سازی مسیر\n";
check( 'نشانی کامل', '/insight/x/' === techrato_next_path( 'https://techrato.com/insight/x/' ) );
check( 'بدون اسلش پایانی', '/insight/x/' === techrato_next_path( '/insight/x' ) );
check( 'با پارامتر', '/insight/x/' === techrato_next_path( 'https://techrato.com/insight/x/?utm=1' ) );

echo "\nدفتر نشانی‌های قدیمی\n";
techrato_next_remember_path( 13, '/news/galaxy-s27/' );
$kept = get_post_meta( 13, TECHRATO_NEXT_OLD_PATH_KEY, false );
check( 'نشانی قبلی ثبت شد', array( '/news/galaxy-s27/' ) === $kept, implode( ',', $kept ) );

techrato_next_remember_path( 13, '/news/galaxy-s27/' );
check( 'ثبت تکراری نمی‌شود', 1 === count( get_post_meta( 13, TECHRATO_NEXT_OLD_PATH_KEY, false ) ) );

techrato_next_remember_path( 13, '/reviews/galaxy-s27/' );
check( 'نشانی فعلی به‌عنوان قدیمی ثبت نمی‌شود',
	1 === count( get_post_meta( 13, TECHRATO_NEXT_OLD_PATH_KEY, false ) ) );

techrato_next_remember_path( 13, '/old-section/galaxy-s27/' );
check( 'نشانی دوم هم ثبت می‌شود',
	2 === count( get_post_meta( 13, TECHRATO_NEXT_OLD_PATH_KEY, false ) ) );

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
