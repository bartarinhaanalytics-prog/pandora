<?php
/**
 * Author identity, byline rules, the thin-profile threshold and the schema.
 *
 * Run: php -n tests/test-author.php
 */
define( 'ABSPATH', '/wp/' );

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

/* ---- the slice of WordPress this code touches ---- */
$USERS = array();
$META  = array();
$FLAGS = array( 'is_author' => true, 'queried' => 7, 'seo_plugin' => false );

function add_action() {} function add_filter() {}
function __( $s, $d = '' ) { return $s; }
function apply_filters( $hook, $value ) {
	global $FLAGS;
	if ( 'techrato_next_seo_handled_by_plugin' === $hook ) { return $FLAGS['seo_plugin']; }
	return $value;
}
function get_userdata( $id ) { global $USERS; return isset( $USERS[ $id ] ) ? $USERS[ $id ] : false; }
function get_user_meta( $id, $key, $single = false ) {
	global $META;
	return isset( $META[ $id ][ $key ] ) ? $META[ $id ][ $key ] : '';
}
function get_the_author_meta( $field, $id ) {
	global $USERS;
	if ( ! isset( $USERS[ $id ] ) ) { return ''; }
	return isset( $USERS[ $id ]->$field ) ? $USERS[ $id ]->$field : '';
}
function get_author_posts_url( $id ) { return 'https://techrato.com/author/user-' . $id . '/'; }
function get_avatar_url( $id, $a = array() ) { return 'https://avatar.test/' . $id; }
function count_user_posts( $id, $t = 'post', $pub = true ) { global $USERS; return isset( $USERS[ $id ]->posts ) ? $USERS[ $id ]->posts : 0; }
function home_url( $p = '/' ) { return 'https://techrato.com' . $p; }
function get_bloginfo( $k = 'name' ) { return 'تکراتو'; }
function get_the_ID() { return 100; }
function get_post_field( $f, $id ) { global $POST_AUTHOR; return isset( $POST_AUTHOR[ $id ] ) ? $POST_AUTHOR[ $id ] : 0; }
function esc_url_raw( $u ) { return filter_var( $u, FILTER_VALIDATE_URL ) ? $u : ''; }
function esc_url( $u ) { return $u; } function esc_html( $s ) { return $s; }
function is_author() { global $FLAGS; return $FLAGS['is_author']; }
function get_queried_object_id() { global $FLAGS; return $FLAGS['queried']; }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }

require __DIR__ . '/../inc/author-identity.php';
require __DIR__ . '/../inc/schema.php';

/* ---- fixtures ---- */
$USERS[7] = (object) array( 'ID' => 7, 'display_name' => 'نیما رضایی',
	'description' => 'دبیر سرویس موبایل تکراتو.', 'user_url' => 'https://nima.example/', 'posts' => 42 );
$META[7] = array(
	'tk_role_title'     => 'دبیر سرویس موبایل',
	'tk_expertise'      => 'موبایل، دوربین گوشی،  هوش مصنوعی ',
	'tk_credentials'    => 'هشت سال بررسی سخت‌افزار.',
	'tk_identity_links' => "https://x.com/nima\nhttps://linkedin.test/in/nima\nنه-یک-نشانی",
	'tk_corrections'    => 'اصلاح معنایی با یادداشت عمومی.',
);
$USERS[8] = (object) array( 'ID' => 8, 'display_name' => 'کاربر تازه',
	'description' => '', 'user_url' => '', 'posts' => 0 );
$META[8] = array();
$USERS[9] = (object) array( 'ID' => 9, 'display_name' => 'تیم تحریریه',
	'description' => 'گزارش‌های سازمانی.', 'user_url' => '', 'posts' => 5 );
$META[9] = array( 'tk_byline_org' => '1', 'tk_expertise' => 'تحریریه' );

$POST_AUTHOR = array( 100 => 7, 101 => 9, 102 => 0 );

echo "\nخواندن هویت نویسنده\n";
$a = techrato_next_author( 7 );
check( 'نام و پیوند', 'نیما رضایی' === $a['name'] && str_contains( $a['url'], '/author/user-7/' ) );
check( 'عنوان شغلی', 'دبیر سرویس موبایل' === $a['tk_role_title'] );
check( 'تعداد مطالب', 42 === $a['posts'] );
check( 'کاربر ناموجود null می‌دهد', null === techrato_next_author( 999 ) );

echo "\nفهرست‌های آزادنوشته\n";
check( 'ویرگول فارسی و لاتین و فاصله‌ی اضافه',
	array( 'موبایل', 'دوربین گوشی', 'هوش مصنوعی' ) === $a['tk_expertise'],
	implode( ' | ', $a['tk_expertise'] ) );
check( 'هر لینک در یک خط', 3 === count( $a['tk_identity_links'] ) );
check( 'فهرست خالی، آرایه‌ی خالی می‌دهد', array() === techrato_next_split_list( '' ) );
check( 'فقط جداکننده، آرایه‌ی خالی می‌دهد', array() === techrato_next_split_list( '،, ' ) );

echo "\nنام زیر مطلب\n";
$b = techrato_next_byline( 100 );
check( 'نام شخص می‌آید، نه نام سایت', 'نیما رضایی' === $b['name'] && ! $b['is_org'] );
$b = techrato_next_byline( 101 );
check( 'فقط با تیک صریح، نام تحریریه می‌آید', 'تکراتو' === $b['name'] && $b['is_org'] );
$b = techrato_next_byline( 102 );
check( 'مطلب بی‌نویسنده به نام سایت می‌افتد', 'تکراتو' === $b['name'] && $b['is_org'] );

echo "\nآستانه‌ی پروفایل کامل\n";
check( 'پروفایل پر، کامل است', techrato_next_author_is_complete( 7 ) );
check( 'پروفایل خالی، کامل نیست', ! techrato_next_author_is_complete( 8 ) );
check( 'کاربر ناموجود کامل نیست', ! techrato_next_author_is_complete( 999 ) );

echo "\nداده‌ی ساختاریافته\n";
$p = techrato_next_schema_person( 7 );
check( 'نوع Person', 'Person' === $p['@type'] );
check( 'تخصص‌ها در knowsAbout', 3 === count( $p['knowsAbout'] ) );
check( 'عنوان شغلی در jobTitle', 'دبیر سرویس موبایل' === $p['jobTitle'] );
check( 'نشانی نامعتبر وارد sameAs نمی‌شود',
	! in_array( 'نه-یک-نشانی', $p['sameAs'], true ), implode( ' | ', $p['sameAs'] ) );
check( 'وب‌سایت شخصی هم در sameAs هست', in_array( 'https://nima.example/', $p['sameAs'], true ) );
check( 'بدون تکرار در sameAs', count( $p['sameAs'] ) === count( array_unique( $p['sameAs'] ) ) );

$graph = techrato_next_schema_author_page();
check( 'گراف صفحه نویسنده ساخته شد', is_array( $graph ) && 4 === count( $graph ), count( $graph ) . ' گره' );
check( 'ProfilePage به Person وصل است',
	$graph[0]['mainEntity']['@id'] === $graph[1]['@id'] );

// Every @id a node points at must be a node that exists in the same graph.
$ids = array();
foreach ( $graph as $node ) { $ids[] = $node['@id']; }
$refs = array( $graph[0]['mainEntity']['@id'], $graph[0]['isPartOf']['@id'] );
check( 'هیچ ارجاعی به گره تعریف‌نشده نیست',
	array() === array_diff( $refs, $ids ), implode( ' | ', array_diff( $refs, $ids ) ) );

ob_start(); techrato_next_schema_output(); $out = ob_get_clean();
check( 'JSON-LD چاپ شد', str_contains( $out, 'application/ld+json' ) && str_contains( $out, 'ProfilePage' ) );
check( 'فارسی escape نشده', str_contains( $out, 'نیما رضایی' ) );

$FLAGS['seo_plugin'] = true;
ob_start(); techrato_next_schema_output(); $out = ob_get_clean();
check( 'با افزونه‌ی سئو، قالب ساکت می‌ماند', '' === $out );
$FLAGS['seo_plugin'] = false;

echo "\nپروفایل ناقص و ایندکس\n";
ob_start(); techrato_next_thin_profile_noindex(); $out = ob_get_clean();
check( 'پروفایل کامل noindex نمی‌گیرد', '' === trim( $out ), trim( $out ) );
$FLAGS['queried'] = 8;
ob_start(); techrato_next_thin_profile_noindex(); $out = ob_get_clean();
check( 'پروفایل ناقص noindex می‌گیرد', str_contains( $out, 'noindex,follow' ) );
$FLAGS['is_author'] = false;
ob_start(); techrato_next_thin_profile_noindex(); $out = ob_get_clean();
check( 'در صفحات دیگر دخالت نمی‌کند', '' === trim( $out ) );

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
