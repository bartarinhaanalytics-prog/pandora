<?php
/**
 * The dashboard bridge: the theme is installed but not active, so its
 * editorial fields have to be loaded by the plugin or they appear nowhere.
 *
 * Run: php -n tests/test-admin-bridge.php
 */
define( 'ABSPATH', '/wp/' );
// A wp-content laid out the way WordPress does, with the theme inside it.
define( 'WP_CONTENT_DIR', '/tmp/claude-0/s/294537103220/scratchpad/fake-content' );

$FAIL = 0;
function check( $label, $ok, $detail = '' ) {
	global $FAIL;
	if ( ! $ok ) { $FAIL++; }
	printf( "  %-4s %s%s\n", $ok ? 'ok' : 'FAIL', $label, $detail ? ' — ' . $detail : '' );
}

$HOOKS  = array();
$ACTIVE = 'some-other-theme';
$ALLOW  = true;

function add_action( $hook, $cb = null, $p = 10, $n = 1 ) { global $HOOKS; $HOOKS[ $hook ][] = $cb; }
function add_filter( $hook, $cb = null, $p = 10, $n = 1 ) { global $HOOKS; $HOOKS[ $hook ][] = $cb; }
function apply_filters( $hook, $value ) { global $ALLOW; return 'tk_next_editorial_fields' === $hook ? $ALLOW : $value; }
function __( $s, $d = '' ) { return $s; }
function is_admin() { return true; }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function content_url( $p = '' ) { return 'https://techrato.com/wp-content' . $p; }
function get_template() { global $ACTIVE; return $ACTIVE; }
function wp_get_theme( $slug ) {
	return new class { public function exists() { return true; } public function get( $k ) { return '1.6.0'; } };
}

require __DIR__ . '/../plugin/techrato-next-preview/techrato-next-preview.php';

echo "\nدر پیشخوان، قالب عوض نمی‌شود\n";
check( 'قلاب تعویض قالب ثبت نشده', ! isset( $HOOKS['pre_option_template'] ) );
check( 'بارگذاری فیلدها روی init ثبت شده',
	isset( $HOOKS['init'] ) && in_array( 'tk_next_load_editorial_fields', $HOOKS['init'], true ) );

echo "\nبارگذاری فیلدها\n";
tk_next_load_editorial_fields();

$needed = array(
	'techrato_next_content_types'   => 'رجیستری انواع محتوا',
	'techrato_next_post_type_key'   => 'خواندن نوع یک مطلب',
	'techrato_next_author_fields'   => 'فیلدهای نویسنده',
	'techrato_next_sources'         => 'نقشه منابع',
	'techrato_next_corrections'     => 'دفتر اصلاحیه',
	'techrato_next_type_meta_box'   => 'انتخابگر نوع در ویرایشگر',
	'techrato_next_author_fields_render' => 'فیلدهای پروفایل',
	'techrato_next_editorial_boxes' => 'باکس‌های منابع و اصلاحیه',
);

foreach ( $needed as $fn => $label ) {
	check( $label, function_exists( $fn ), $fn );
}

check( 'تاکسونومی نوع روی init ثبت می‌شود',
	in_array( 'techrato_next_register_type_taxonomy', $HOOKS['init'], true ) );
check( 'باکس‌ها روی add_meta_boxes ثبت می‌شوند',
	isset( $HOOKS['add_meta_boxes'] ) && count( $HOOKS['add_meta_boxes'] ) >= 2 );
check( 'ذخیره‌ی نوع و دفترها روی save_post',
	isset( $HOOKS['save_post'] ) && count( $HOOKS['save_post'] ) >= 2 );
check( 'فیلدهای پروفایل روی صفحه‌ی کاربر',
	isset( $HOOKS['edit_user_profile'] ) && isset( $HOOKS['personal_options_update'] ) );

echo "\nدوباره صدا زدن، چیزی را خراب نمی‌کند\n";
tk_next_load_editorial_fields();
check( 'بارگذاری دوباره بدون خطا', true );

echo "\nوقتی خود قالب فعال است\n";
$before = isset( $HOOKS['init'] ) ? count( $HOOKS['init'] ) : 0;
$ACTIVE = 'techrato-next';
tk_next_load_editorial_fields();
check( 'چیزی دوباره بارگذاری نمی‌شود، چون خود قالب این کار را می‌کند',
	$before === count( $HOOKS['init'] ) );
$ACTIVE = 'some-other-theme';

echo "\nکلید خاموش\n";
$ALLOW = false;
$before = count( $HOOKS['init'] );
tk_next_load_editorial_fields();
check( 'با خاموش بودن کلید، چیزی بارگذاری نمی‌شود', $before === count( $HOOKS['init'] ) );

echo $FAIL ? "\n{$FAIL} مشکل\n" : "\nهمه درست است\n";
exit( $FAIL ? 1 : 0 );
