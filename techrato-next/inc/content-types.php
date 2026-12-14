<?php
/**
 * The content operating system: what kinds of thing this newsroom publishes.
 *
 * The blueprint is firm that a type must change the form, the workflow and the
 * reader's expectation — not just add a label. Everything a type implies is
 * declared once in techrato_next_content_types() and read from there, so a new
 * type is a new entry in that array and nothing else.
 *
 * A type is stored as a term of the `tk_type` taxonomy rather than as a
 * separate post type. One editorial pipeline, one set of capabilities, and an
 * editor can move a piece from News to Insight without losing its history,
 * its comments or its identifier.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TECHRATO_NEXT_TYPE_TAX = 'tk_type';

/**
 * The twelve kinds of content, in the order an editor should see them.
 *
 * - `prefix`  URL segment, used only when type URLs are switched on.
 * - `blocks`  What the piece cannot be published without.
 * - `gate`    The extra review this type demands before it goes out.
 * - `schema`  The schema.org type its markup is built on.
 *
 * @return array<string, array<string, mixed>>
 */
function techrato_next_content_types() {
	$types = array(
		'news' => array(
			'label'  => __( 'خبر', 'techrato-next' ),
			'prefix' => 'news',
			'intent' => __( 'خبر قابل اتکا، سریع', 'techrato-next' ),
			'blocks' => array( 'lead', 'facts', 'context', 'source' ),
			'gate'   => array( 'primary_source', 'editor' ),
			'schema' => 'NewsArticle',
		),
		'flash' => array(
			'label'  => __( 'فوری', 'techrato-next' ),
			'prefix' => 'flash',
			'intent' => __( 'چند دقیقه‌ای، برای فید', 'techrato-next' ),
			'blocks' => array( 'fact', 'source', 'time' ),
			'gate'   => array( 'promotion_rule' ),
			'schema' => 'NewsArticle',
		),
		'insight' => array(
			'label'  => __( 'تحلیل', 'techrato-next' ),
			'prefix' => 'insight',
			'intent' => __( 'دیدگاه متمایز', 'techrato-next' ),
			'blocks' => array( 'thesis', 'evidence', 'disclosure' ),
			'gate'   => array( 'opinion_label' ),
			'schema' => 'Article',
		),
		'deep-dive' => array(
			'label'  => __( 'گزارش عمیق', 'techrato-next' ),
			'prefix' => 'deep-dive',
			'intent' => __( 'تحقیق بلند', 'techrato-next' ),
			'blocks' => array( 'method', 'timeline', 'citations' ),
			'gate'   => array( 'fact_review', 'legal_review' ),
			'schema' => 'Article',
		),
		'hands-on' => array(
			'label'  => __( 'تجربه اولیه', 'techrato-next' ),
			'prefix' => 'hands-on',
			'intent' => __( 'اولین برخورد با دستگاه', 'techrato-next' ),
			'blocks' => array( 'conditions', 'original_media' ),
			'gate'   => array( 'loan_disclosure' ),
			'schema' => 'Article',
		),
		'review' => array(
			'label'  => __( 'بررسی', 'techrato-next' ),
			'prefix' => 'reviews',
			'intent' => __( 'کمک به تصمیم خرید', 'techrato-next' ),
			'blocks' => array( 'rubric', 'tests', 'verdict' ),
			'gate'   => array( 'evidence', 'score_consistency' ),
			'schema' => 'Review',
		),
		'guide' => array(
			'label'  => __( 'راهنما', 'techrato-next' ),
			'prefix' => 'guides',
			'intent' => __( 'حل یک مسئله', 'techrato-next' ),
			'blocks' => array( 'prereq', 'steps', 'troubleshoot' ),
			'gate'   => array( 'version_check' ),
			'schema' => 'HowTo',
		),
		'compare' => array(
			'label'  => __( 'مقایسه', 'techrato-next' ),
			'prefix' => 'compare',
			'intent' => __( 'انتخاب بین گزینه‌ها', 'techrato-next' ),
			'blocks' => array( 'criteria', 'table', 'personas' ),
			'gate'   => array( 'data_freshness' ),
			'schema' => 'ItemList',
		),
		'live' => array(
			'label'  => __( 'پوشش زنده', 'techrato-next' ),
			'prefix' => 'live',
			'intent' => __( 'رویداد در حال وقوع', 'techrato-next' ),
			'blocks' => array( 'pinned_summary', 'updates' ),
			'gate'   => array( 'reporter', 'end_state' ),
			'schema' => 'LiveBlogPosting',
		),
		'visual' => array(
			'label'  => __( 'روایت بصری', 'techrato-next' ),
			'prefix' => 'visual',
			'intent' => __( 'تصویر و ویدیو در مرکز', 'techrato-next' ),
			'blocks' => array( 'captions', 'transcript', 'alt' ),
			'gate'   => array( 'rights', 'accessibility' ),
			'schema' => 'Article',
		),
		'fact-check' => array(
			'label'  => __( 'راستی‌آزمایی', 'techrato-next' ),
			'prefix' => 'fact-check',
			'intent' => __( 'بررسی یک ادعا', 'techrato-next' ),
			'blocks' => array( 'claim', 'verdict', 'evidence' ),
			'gate'   => array( 'four_eyes' ),
			'schema' => 'ClaimReview',
		),
		'qa' => array(
			'label'  => __( 'پرسش و پاسخ', 'techrato-next' ),
			'prefix' => 'ask',
			'intent' => __( 'پرسش کاربر و پاسخ متخصص', 'techrato-next' ),
			'blocks' => array( 'question', 'answers' ),
			'gate'   => array( 'moderation' ),
			'schema' => 'QAPage',
		),
	);

	/**
	 * Lets a site add or adjust a content type without editing the theme.
	 *
	 * @param array $types The registry.
	 */
	return apply_filters( 'techrato_next_content_types', $types );
}

/**
 * One type's declaration, or null when the key is unknown.
 *
 * @param string $key Type key.
 * @return array<string, mixed>|null
 */
function techrato_next_type( $key ) {
	$types = techrato_next_content_types();

	return isset( $types[ $key ] ) ? $types[ $key ] : null;
}

/**
 * The type a post is filed as.
 *
 * Anything without a type is a news item: that is what the newsroom published
 * before this system existed, and guessing anything else would relabel the
 * archive wholesale.
 *
 * @param int|null $post_id Post to look at.
 * @return string Type key.
 */
function techrato_next_post_type_key( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return 'news';
	}

	$terms = get_the_terms( $post_id, TECHRATO_NEXT_TYPE_TAX );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return 'news';
	}

	$key = $terms[0]->slug;

	return techrato_next_type( $key ) ? $key : 'news';
}

/**
 * Register the taxonomy that carries the type.
 *
 * It is not publicly queryable on its own: a type archive is a page contract
 * from the blueprint with its own template and index policy, not a bare term
 * listing, so it is opened deliberately rather than by default.
 */
function techrato_next_register_type_taxonomy() {
	register_taxonomy( TECHRATO_NEXT_TYPE_TAX, array( 'post' ), array(
		'labels' => array(
			'name'          => __( 'نوع محتوا', 'techrato-next' ),
			'singular_name' => __( 'نوع محتوا', 'techrato-next' ),
			'menu_name'     => __( 'نوع محتوا', 'techrato-next' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'show_admin_column'  => true,
		'hierarchical'       => true, // Renders as checkboxes, which we narrow to one choice.
		'rewrite'            => false,
		'capabilities'       => array(
			'manage_terms' => 'manage_categories',
			'edit_terms'   => 'manage_categories',
			'delete_terms' => 'manage_categories',
			'assign_terms' => 'edit_posts',
		),
	) );
}
add_action( 'init', 'techrato_next_register_type_taxonomy', 5 );

/**
 * Make sure every declared type exists as a term.
 *
 * Runs once per registry change rather than on every request: the stored
 * signature means a normal page load does no term queries at all.
 */
function techrato_next_sync_type_terms() {
	$types     = techrato_next_content_types();
	$signature = md5( implode( '|', array_keys( $types ) ) );

	if ( get_option( 'techrato_next_types_synced' ) === $signature ) {
		return;
	}

	foreach ( $types as $key => $type ) {
		if ( term_exists( $key, TECHRATO_NEXT_TYPE_TAX ) ) {
			continue;
		}

		wp_insert_term( $type['label'], TECHRATO_NEXT_TYPE_TAX, array( 'slug' => $key ) );
	}

	update_option( 'techrato_next_types_synced', $signature, false );
}
add_action( 'init', 'techrato_next_sync_type_terms', 6 );
add_action( 'after_switch_theme', 'techrato_next_sync_type_terms' );
