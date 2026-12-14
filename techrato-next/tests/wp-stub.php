<?php
/** Just enough WordPress to render the theme for checking. Not a real WP. */
define( 'ABSPATH', '/wp/' );
define( 'MINUTE_IN_SECONDS', 60 ); define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 ); define( 'WEEK_IN_SECONDS', 604800 );

$POSTS = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$POSTS[] = (object) array(
		'ID' => $i,
		'title' => $i % 2 ? "بررسی گلکسی S27 اولترا و هر چیزی که باید درباره‌ی آن بدانید" : "iOS 27 منتشر شد",
		'excerpt' => 'توضیح کوتاه تستی برای این مطلب که چند کلمه دارد و باید در کارت کوتاه شود.',
		'author' => 'نیما رضایی',
	);
}
$CUR = -1;

function get_template_directory() { return '/home/user/pandora/techrato-next'; }
function get_template_directory_uri() { return 'assets-root'; }
function get_stylesheet_uri() { return 'style.css'; }
function load_theme_textdomain() {}
function add_theme_support() {} function add_image_size() {} function add_editor_style() {}
function register_nav_menus() {} function add_action() {} function add_filter() {}
function has_custom_logo() { return false; } function the_custom_logo() {}
function has_nav_menu( $l ) { return 'primary' === $l || 'footer' === $l; }
function wp_nav_menu( $a ) {
	$items = 'primary' === $a['theme_location']
		? array( 'موبایل', 'خودرو', 'هوش مصنوعی', 'اپلیکیشن' )
		: array( 'درباره ما', 'تماس', 'تبلیغات' );
	echo '<ul class="' . $a['menu_class'] . '">';
	foreach ( $items as $t ) { echo '<li><a href="#">' . $t . '</a></li>'; }
	echo '</ul>';
}
function __( $s, $d = '' ) { return $s; }
function _e( $s, $d = '' ) { echo $s; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return $s; } function esc_url_raw( $s ) { return $s; }
function esc_html__( $s, $d = '' ) { return esc_html( $s ); }
function esc_attr__( $s, $d = '' ) { return esc_attr( $s ); }
function esc_html_e( $s, $d = '' ) { echo esc_html( $s ); }
function esc_attr_e( $s, $d = '' ) { echo esc_attr( $s ); }
function language_attributes() { echo 'lang="fa-IR"'; }
function bloginfo( $k ) { echo get_bloginfo( $k ); }
function get_bloginfo( $k ) { return 'charset' === $k ? 'UTF-8' : 'تکراتو'; }
function body_class() { echo 'class="archive"'; }
function post_class( $c = '' ) { echo 'class="' . $c . '"'; }
function wp_head() { echo '<style>' . techrato_next_token_css() . '</style>'
	. '<link rel="stylesheet" href="style.css">'; }
function wp_footer() { echo '<script src="assets-root/assets/js/main.js"></script>'; }
function wp_body_open() {}
function home_url( $p = '' ) { return '#'; }
function get_search_form() { include get_template_directory() . '/searchform.php'; }
function wp_unique_id( $p = '' ) { static $n = 0; return $p . ( ++$n ); }
function get_search_query() { return ''; }
function is_home() { return true; } function is_front_page() { return false; }
function is_search() { return false; } function is_archive() { return false; }
function is_singular() { return false; } function is_user_logged_in() { return false; }
function single_post_title() { echo 'آخرین مطالب'; }
function the_archive_title() { echo 'آرشیو'; }
function have_posts() { global $POSTS, $CUR; return $CUR + 1 < count( $POSTS ); }
function the_post() { global $POSTS, $CUR; $CUR++; }
function cur() { global $POSTS, $CUR; return $POSTS[ max( 0, $CUR ) ]; }
function get_the_ID() { return cur()->ID; }
function the_title() { echo esc_html( cur()->title ); }
function the_permalink() { echo '#'; }
function the_author() { echo esc_html( cur()->author ); }
function get_the_excerpt() { return cur()->excerpt; }
function wp_trim_words( $t, $n = 20 ) { $w = preg_split( '/\s+/u', $t ); return implode( ' ', array_slice( $w, 0, $n ) ); }
function has_post_thumbnail( $id = null ) { return false; }
function get_the_post_thumbnail() { return ''; }
function get_post_time( $f = 'U', $gmt = false, $id = null ) { return 'U' === $f ? time() - 7200 : date( DATE_W3C, time() - 7200 ); }
function current_time( $f = 'timestamp', $g = 0 ) { return time(); }
function human_time_diff( $a, $b ) { return '۲ ساعت'; }
function get_the_date( $f = '', $id = null ) { return '۲۲ آذر ۱۴۰۵'; }
function get_the_category( $id = null ) { return array( (object) array( 'term_id' => 3, 'name' => 'موبایل' ) ); }
function get_category_link( $t ) { return '#'; }
function the_posts_pagination( $a = array() ) {
	echo '<nav class="pagination"><div class="nav-links">'
		. '<span class="page-numbers current">۱</span><a class="page-numbers" href="#">۲</a>'
		. '<a class="page-numbers" href="#">۳</a><a class="page-numbers next" href="#">بعدی</a>'
		. '</div></nav>';
}
function get_header() { include get_template_directory() . '/header.php'; }
function get_footer() { include get_template_directory() . '/footer.php'; }
function get_template_part( $slug, $name = null ) {
	include get_template_directory() . '/' . $slug . ( $name ? '-' . $name : '' ) . '.php';
}
function date_i18n( $f ) { return date( $f ); }

require get_template_directory() . '/inc/tokens.php';
require get_template_directory() . '/inc/template-tags.php';
define( 'TECHRATO_NEXT_URI', 'assets-root' );

/* Content types, for the badge on a card. */
$TYPES = array( 1 => 'insight', 2 => 'news', 3 => 'review', 4 => 'guide', 5 => 'fact-check', 6 => 'news' );
function get_the_terms( $id, $tax ) {
	global $TYPES;
	return isset( $TYPES[ $id ] ) ? array( (object) array( 'slug' => $TYPES[ $id ] ) ) : array();
}
function apply_filters( $hook, $value ) { return $value; }
function register_taxonomy() {} function term_exists() { return true; }
function wp_insert_term() {} function get_option( $k, $d = false ) { return $d; }
function update_option() {} function is_wp_error( $t ) { return false; }
function add_rewrite_rule() {} function flush_rewrite_rules() {}
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function wp_list_pluck( $a, $f ) { return array_map( function ( $x ) use ( $f ) { return $x[ $f ]; }, $a ); }
function user_trailingslashit( $p ) { return rtrim( $p, '/' ) . '/'; }
function get_post_meta( $id, $k, $single = false ) { return $single ? '' : array(); }
function add_post_meta() {} function get_post_status() { return 'publish'; }
function get_post( $id ) { return null; } function get_term_by() { return null; }
class WP_Post {} class WP_Term {}

require get_template_directory() . '/inc/content-types.php';
require get_template_directory() . '/inc/permalinks.php';
