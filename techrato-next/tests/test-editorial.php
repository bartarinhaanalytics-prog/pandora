<?php
/**
 * Source map and correction ledger.
 *
 * Run: php -n tests/test-editorial.php
 */
define( 'ABSPATH', '/wp/' );

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

$META = array();

function add_action() {} function add_filter() {}
function __( $s, $d = '' ) { return $s; }
function apply_filters( $h, $v ) { return $v; }
function get_the_ID() { return 1; }
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $s ) ); }
function esc_url_raw( $u ) { return filter_var( (string) $u, FILTER_VALIDATE_URL ) ? $u : ''; }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function current_time( $f = 'mysql', $g = 0 ) { return '2026-12-14 10:00:00'; }
function get_option( $k, $d = false ) { return 'Y/m/d'; }
function date_i18n( $f, $t = null ) { return date( $f, $t ?: time() ); }
function get_post_meta( $id, $k, $single = false ) {
	global $META;
	return isset( $META[ $id ][ $k ] ) ? $META[ $id ][ $k ] : ( $single ? '' : array() );
}
function update_post_meta( $id, $k, $v ) { global $META; $META[ $id ][ $k ] = $v; }
function delete_post_meta( $id, $k ) { global $META; unset( $META[ $id ][ $k ] ); }

require __DIR__ . '/../inc/content-types.php';
require __DIR__ . '/../inc/sources.php';
require __DIR__ . '/../inc/corrections.php';

echo "\nپاک‌سازی یک منبع\n";
$s = techrato_next_clean_source( array( 'url' => 'https://apple.com/newsroom', 'title' => '' ) );
check( 'منبع بی‌عنوان، دامنه را به‌عنوان نام می‌گیرد', 'apple.com' === $s['title'], $s['title'] );
check( 'درجه اطمینان پیش‌فرض', 'confirmed' === $s['confidence'] );

$s = techrato_next_clean_source( array( 'title' => 'x', 'confidence' => 'چرت' ) );
check( 'درجه اطمینان ناشناس به پیش‌فرض برمی‌گردد', 'confirmed' === $s['confidence'] );

$s = techrato_next_clean_source( array( 'title' => 'x', 'url' => 'نه-یک-نشانی' ) );
check( 'نشانی نامعتبر دور ریخته می‌شود', '' === $s['url'] );

check( 'رکورد خالی، رکورد نیست', null === techrato_next_clean_source( array( 'publisher' => 'فقط ناشر' ) ) );

echo "\nمنبع منتشرنشده\n";
techrato_next_save_sources( 1, array(
	array( 'title' => 'بیانیه رسمی', 'url' => 'https://apple.com/pr', 'observed_at' => '2026-12-01' ),
	array( 'title' => 'منبع داخلی', 'restricted' => '1' ),
	array( 'title' => '', 'url' => '' ),
) );
check( 'رکورد خالی ذخیره نمی‌شود', 2 === count( techrato_next_sources( 1, false ) ) );
check( 'خواننده فقط منابع منتشرشده را می‌بیند', 1 === count( techrato_next_sources( 1 ) ) );
check( 'منبع داخلی در فهرست عمومی نیست',
	'بیانیه رسمی' === techrato_next_sources( 1 )[0]['title'] );

techrato_next_save_sources( 1, array( array( 'title' => '' ) ) );
check( 'ذخیره‌ی فهرست خالی، متا را پاک می‌کند', array() === techrato_next_sources( 1, false ) );

echo "\nکدام نوع محتوا منبع لازم دارد\n";
check( 'خبر لازم دارد', techrato_next_type_needs_sources( 'news' ) );
check( 'گزارش عمیق لازم دارد (citations)', techrato_next_type_needs_sources( 'deep-dive' ) );
check( 'راستی‌آزمایی لازم دارد (evidence)', techrato_next_type_needs_sources( 'fact-check' ) );
check( 'روایت بصری لازم ندارد', ! techrato_next_type_needs_sources( 'visual' ) );
check( 'نوع ناشناس لازم ندارد', ! techrato_next_type_needs_sources( 'nope' ) );

echo "\nدفتر اصلاحیه\n";
techrato_next_save_corrections( 2, array(
	array( 'kind' => 'typo', 'at' => '2026-12-02', 'internal' => 'غلط تایپی' ),
	array( 'kind' => 'substantive', 'at' => '2026-12-05', 'note' => 'عدد فروش اصلاح شد.', 'internal' => 'منبع اول اشتباه خوانده شده بود' ),
	array( 'kind' => 'substantive', 'at' => '2026-12-06', 'internal' => 'بدون یادداشت عمومی' ),
) );
$all = techrato_next_corrections( 2, false );
check( 'هر سه ثبت شدند', 3 === count( $all ) );

$public = techrato_next_corrections( 2 );
check( 'اصلاح جزئی به خواننده نشان داده نمی‌شود', 1 === count( $public ), count( $public ) . ' مورد' );
check( 'اصلاح معنایی بدون یادداشت عمومی هم نمایش داده نمی‌شود',
	'عدد فروش اصلاح شد.' === $public[0]['note'] );
check( 'یادداشت داخلی هرگز بیرون نمی‌رود', ! isset( $public[0]['internal'] ) );
check( 'یادداشت داخلی برای تحریریه هست', isset( $all[0]['internal'] ) );

echo "\nترتیب و زمان\n";
techrato_next_save_corrections( 3, array(
	array( 'kind' => 'substantive', 'at' => '2026-12-09', 'note' => 'دوم' ),
	array( 'kind' => 'substantive', 'at' => '2026-12-03', 'note' => 'اول' ),
) );
$ordered = techrato_next_corrections( 3 );
check( 'از قدیم به جدید مرتب می‌شود', 'اول' === $ordered[0]['note'] && 'دوم' === $ordered[1]['note'] );

$e = techrato_next_clean_correction( array( 'kind' => 'typo', 'note' => 'چیزی' ) );
check( 'ورودی بدون زمان، زمان حالا می‌گیرد', '2026-12-14 10:00:00' === $e['at'] );
check( 'نوع ناشناس به اصلاح جزئی برمی‌گردد',
	'typo' === techrato_next_clean_correction( array( 'kind' => 'xyz', 'note' => 'n' ) )['kind'] );
check( 'ورودی کاملاً خالی، رکورد نیست', null === techrato_next_clean_correction( array() ) );

echo "\nپس‌گرفتن مطلب\n";
check( 'مطلب عادی پس‌گرفته نیست', ! techrato_next_is_retracted( 2 ) );
techrato_next_save_corrections( 4, array(
	array( 'kind' => 'substantive', 'at' => '2026-12-01', 'note' => 'اصلاح' ),
	array( 'kind' => 'retraction', 'at' => '2026-12-07', 'note' => 'منبع این خبر جعلی بود.' ),
) );
check( 'پس‌گرفتن تشخیص داده می‌شود', techrato_next_is_retracted( 4 ) );
check( 'یادداشت پس‌گرفتن خوانده می‌شود',
	'منبع این خبر جعلی بود.' === techrato_next_retraction_note( 4 ) );
check( 'صفحه در فهرست عمومی هم اصلاحیه‌ها را نگه می‌دارد', 2 === count( techrato_next_corrections( 4 ) ) );

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
