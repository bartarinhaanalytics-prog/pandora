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
function wp_head() {
	// The real wp_head fires actions; here the theme's own head output is
	// called directly so the rendered page is the one a reader would get.
	if ( function_exists( 'techrato_next_thin_profile_noindex' ) ) {
		techrato_next_thin_profile_noindex();
	}
	if ( function_exists( 'techrato_next_canonical_output' ) ) {
		techrato_next_canonical_output();
	}
	echo '<style>' . techrato_next_token_css() . '</style>'
		. '<link rel="stylesheet" href="style.css">';
	if ( function_exists( 'techrato_next_schema_output' ) ) {
		techrato_next_schema_output();
	}
}
function wp_footer() { echo '<script src="assets-root/assets/js/main.js"></script>'; }
function wp_body_open() {}
function home_url( $p = '' ) { return '#'; }
function get_search_form() { include get_template_directory() . '/searchform.php'; }
function wp_unique_id( $p = '' ) { static $n = 0; return $p . ( ++$n ); }
function get_search_query() { return ''; }
function is_home() { return 'list' === ( $GLOBALS['TK_CTX'] ?? 'list' ); } 
function is_search() { return false; } function is_archive() { return false; }
function is_singular( $t = '' ) { return 'single' === ( $GLOBALS['TK_CTX'] ?? 'list' ); } function is_user_logged_in() { return false; }
function single_post_title() { echo 'آخرین مطالب'; }
function the_archive_title() { echo 'آرشیو'; }
function have_posts() { global $POSTS, $CUR; return $CUR + 1 < count( $POSTS ); }
function the_post() { global $POSTS, $CUR; $CUR++; $GLOBALS['CUR_POST'] = null; }
function cur() { global $POSTS, $CUR; if ( ! empty( $GLOBALS['CUR_POST'] ) ) { return $GLOBALS['CUR_POST']; } return $POSTS[ max( 0, $CUR ) ]; }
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

require_once get_template_directory() . '/inc/tokens.php';
require_once get_template_directory() . '/inc/template-tags.php';
define( 'TECHRATO_NEXT_URI', 'assets-root' );
if ( getenv( 'TK_PREVIEW' ) ) { define( 'TK_NEXT_PREVIEWING', true ); }
if ( preg_match( '/^Version:\s*(\S+)/m', file_get_contents( get_template_directory() . '/style.css' ), $m ) ) {
	define( 'TECHRATO_NEXT_VERSION', $m[1] );
}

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
function add_post_meta() {} 
function get_post( $id ) { return null; } function get_term_by() { return null; }
class WP_Post {} class WP_Term {}

require_once get_template_directory() . '/inc/content-types.php';
require_once get_template_directory() . '/inc/permalinks.php';

/* Author identity, so the author page can be rendered and gated. */
$AUTHOR = (object) array( 'ID' => 7, 'display_name' => 'نیما رضایی',
	'description' => 'دبیر سرویس موبایل تکراتو. هشت سال بررسی گوشی و دوربین.',
	'user_url' => 'https://nima.example/', 'posts' => 42 );
$AUTHOR_META = array(
	'tk_role_title'     => 'دبیر سرویس موبایل',
	'tk_expertise'      => 'موبایل، دوربین گوشی، هوش مصنوعی',
	'tk_credentials'    => 'هشت سال بررسی سخت‌افزار موبایل و همکاری با تیم‌های آزمایش دوربین.',
	'tk_identity_links' => "https://x.com/nima\nhttps://linkedin.test/in/nima",
	'tk_corrections'    => 'اصلاح کوچک با زمان‌نگار، اصلاح معنایی با یادداشت عمومی، پس‌گرفتن با توضیح روشن.',
);
function get_userdata( $id ) { global $AUTHOR; return $AUTHOR; }
function get_user_meta( $id, $k, $s = false ) { global $AUTHOR_META; return isset( $AUTHOR_META[ $k ] ) ? $AUTHOR_META[ $k ] : ''; }
function get_the_author_meta( $f, $id = 0 ) { global $AUTHOR; return isset( $AUTHOR->$f ) ? $AUTHOR->$f : ''; }
function get_author_posts_url( $id ) { return '#author'; }
function get_avatar_url( $id, $a = array() ) { return 'assets-root/assets/images/placeholder.svg'; }
function count_user_posts( $id, $t = 'post', $p = true ) { global $AUTHOR; return $AUTHOR->posts; }
function get_post_field( $f, $id ) { return 7; }
function esc_textarea( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function is_author() { return 'author' === ( $GLOBALS['TK_CTX'] ?? 'list' ); }
function get_queried_object_id() { return 'single' === ( $GLOBALS['TK_CTX'] ?? 'list' ) ? 1 : 7; }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }

require_once get_template_directory() . '/inc/author-identity.php';
require_once get_template_directory() . '/inc/schema.php';

/* The editorial ledgers, so an article can be rendered and gated. */
$POST_META = array(
	1 => array(
		'_tk_sources' => array(
			array( 'title' => 'بیانیه رسمی سامسونگ', 'url' => 'https://samsung.com/newsroom',
				'publisher' => 'Samsung Newsroom', 'observed_at' => '2026-12-09',
				'archive_url' => 'https://web.archive.org/x', 'confidence' => 'confirmed' ),
			array( 'title' => 'گزارش تأمین‌کننده', 'url' => 'https://supplychain.test/report',
				'publisher' => 'Supply Chain Weekly', 'observed_at' => '2026-12-07', 'confidence' => 'claim' ),
			array( 'title' => 'منبع داخلی تحریریه', 'restricted' => true ),
		),
		'_tk_corrections' => array(
			array( 'kind' => 'typo', 'at' => '2026-12-10 09:00:00', 'internal' => 'غلط تایپی' ),
			array( 'kind' => 'substantive', 'at' => '2026-12-11 12:00:00',
				'note' => 'تاریخ عرضه از بهمن به اسفند اصلاح شد؛ خبر اولیه بر اساس منبعی بود که بعداً تغییر کرد.' ),
		),
	),
);
function get_post_meta( $id, $k, $single = false ) {
	global $POST_META;
	if ( isset( $POST_META[ $id ][ $k ] ) ) { return $POST_META[ $id ][ $k ]; }
	return $single ? '' : array();
}
function update_post_meta() {} function delete_post_meta() {}
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $s ) ); }
function the_content() { echo '<p>' . str_repeat( 'متن آزمایشی مطلب با چند جمله‌ی فارسی و یک نام لاتین مثل Galaxy S27 Ultra. ', 12 ) . '</p>'; }
function wp_link_pages() {}
function the_post_thumbnail( $size = '', $attr = array() ) {}

require_once get_template_directory() . '/inc/sources.php';
require_once get_template_directory() . '/inc/corrections.php';

/* Article schema and canonical, so the rendered page carries them. */
if ( ! defined( 'DATE_W3C' ) ) { define( 'DATE_W3C', 'Y-m-d\TH:i:sP' ); }
function get_post_modified_time( $f, $g = false, $id = 0 ) { return date( DATE_W3C, time() - 3600 ); }
function get_post_thumbnail_id( $id ) { return 0; }
function wp_get_attachment_image_src( $id, $size ) { return false; }
function wp_strip_all_tags( $s ) { return strip_tags( (string) $s ); }
function get_the_title( $id = 0 ) { return cur()->title; }
function is_front_page() { return false; }
function is_post_type_archive() { return false; }
function is_404() { return false; }
function get_term_link( $t ) { return '#'; }
function trailingslashit( $s ) { return rtrim( (string) $s, '/' ) . '/'; }
function remove_action() {}
function get_query_var( $v ) { return 'paged' === $v ? 1 : ''; }
function is_tag() { return false; } function is_tax() { return false; }
function get_queried_object() { return null; }
function is_category() { return false; }
function get_permalink( $p = 0 ) { return 'https://example.test/post/' . ( is_object( $p ) ? $p->ID : (int) $p ) . '/'; }

require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/canonical.php';

/* Home and topic pages. */
function setup_postdata( $p ) { $GLOBALS['post'] = $p; $GLOBALS['CUR_POST'] = $p; }
function wp_reset_postdata() {}
function get_bloginfo_description() { return ''; }
function number_format_i18n( $n ) { return $n; }
function get_categories( $a = array() ) {
	global $SITE;
    $out = array();
    foreach ( $SITE['cats'] as $i => $t ) {
        $t = clone $t; $t->count = 40 - $i * 7; $out[] = $t;
    }
    return $out;
}
function term_description( $t = null ) { return '<p>هر چیزی که درباره‌ی گوشی‌های تازه منتشر می‌شود، با بررسی و مقایسه.</p>'; }
function single_term_title( $p = '', $echo = true ) { echo 'گوشی موبایل'; }
function wp_kses_post( $s ) { return $s; }
function get_post_status( $id ) { return 'publish'; }

/** Enough of WP_Query for the home page's single query. */
class WP_Query {
	public $posts = array();
	public function __construct( $args = array() ) {
		global $POSTS;
		$n = isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 5;
		$n = max( 0, min( count( $POSTS ), $n ) );
		$this->posts = array_slice( $POSTS, 0, $n );
	}
}
