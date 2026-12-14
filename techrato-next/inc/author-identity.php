<?php
/**
 * Who wrote this, and why they are worth believing.
 *
 * The blueprint's central claim is that an author is a micro-media outlet:
 * a named person with a field, a record, a following and a duty to correct.
 * That needs more than WordPress's display name and biography box, so the
 * extra facts live here — declared once, like every other registry in this
 * theme, so the profile screen, the author page and the structured data all
 * read from the same list.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The fields that make up an author's identity.
 *
 * @return array<string, array<string, mixed>>
 */
function techrato_next_author_fields() {
	$fields = array(
		'tk_role_title' => array(
			'label' => __( 'عنوان شغلی', 'techrato-next' ),
			'type'  => 'text',
			'help'  => __( 'مثلاً: دبیر سرویس موبایل', 'techrato-next' ),
		),
		'tk_expertise' => array(
			'label' => __( 'حوزه‌های تخصص', 'techrato-next' ),
			'type'  => 'list',
			'help'  => __( 'با ویرگول جدا کنید. همین‌ها در صفحه نویسنده و داده ساختاریافته استفاده می‌شوند.', 'techrato-next' ),
		),
		'tk_credentials' => array(
			'label' => __( 'سابقه و اعتبار', 'techrato-next' ),
			'type'  => 'textarea',
			'help'  => __( 'چرا این نویسنده در این حوزه قابل اتکاست.', 'techrato-next' ),
		),
		'tk_identity_links' => array(
			'label' => __( 'لینک‌های هویتی', 'techrato-next' ),
			'type'  => 'list',
			'help'  => __( 'هر نشانی در یک خط: صفحه‌های رسمی، شبکه‌های اجتماعی، پروفایل‌های حرفه‌ای.', 'techrato-next' ),
		),
		'tk_corrections' => array(
			'label' => __( 'سیاست اصلاحیه', 'techrato-next' ),
			'type'  => 'textarea',
			'help'  => __( 'این نویسنده اشتباهش را چطور اصلاح می‌کند. اگر خالی باشد، سیاست سایت نمایش داده می‌شود.', 'techrato-next' ),
		),
		'tk_byline_org' => array(
			'label' => __( 'انتشار با نام تحریریه', 'techrato-next' ),
			'type'  => 'checkbox',
			'help'  => __( 'فقط برای محتوای واقعاً سازمانی. در حالت عادی نام شخص جای خود را به نام سازمان نمی‌دهد.', 'techrato-next' ),
		),
	);

	/**
	 * Lets a site add a fact about its authors without editing the theme.
	 *
	 * @param array $fields The registry.
	 */
	return apply_filters( 'techrato_next_author_fields', $fields );
}

/**
 * Everything known about an author, in one shape the templates can trust.
 *
 * @param int $user_id Author.
 * @return array<string, mixed>|null Null when there is no such user.
 */
function techrato_next_author( $user_id ) {
	$user_id = (int) $user_id;
	$user    = $user_id ? get_userdata( $user_id ) : false;

	if ( ! $user ) {
		return null;
	}

	$author = array(
		'id'       => $user_id,
		'name'     => $user->display_name,
		'bio'      => get_the_author_meta( 'description', $user_id ),
		'url'      => get_author_posts_url( $user_id ),
		'website'  => get_the_author_meta( 'user_url', $user_id ),
		'avatar'   => get_avatar_url( $user_id, array( 'size' => 160 ) ),
		'posts'    => (int) count_user_posts( $user_id, 'post', true ),
	);

	foreach ( techrato_next_author_fields() as $key => $field ) {
		$raw = get_user_meta( $user_id, $key, true );

		switch ( $field['type'] ) {
			case 'list':
				$author[ $key ] = techrato_next_split_list( $raw );
				break;
			case 'checkbox':
				$author[ $key ] = (bool) $raw;
				break;
			default:
				$author[ $key ] = (string) $raw;
		}
	}

	return $author;
}

/**
 * Turn a free-typed list into clean values.
 *
 * Writers separate things with commas, Persian commas or new lines depending
 * on their keyboard, so all three are accepted.
 *
 * @param string $raw Stored value.
 * @return string[]
 */
function techrato_next_split_list( $raw ) {
	$parts = preg_split( '/[,،\r\n]+/u', (string) $raw );
	$parts = array_map( 'trim', (array) $parts );

	return array_values( array_filter( $parts, 'strlen' ) );
}

/**
 * The name a piece goes out under.
 *
 * @param int|null $post_id Post.
 * @return array{name:string,url:string,is_org:bool}
 */
function techrato_next_byline( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$user_id = (int) get_post_field( 'post_author', $post_id );
	$author  = techrato_next_author( $user_id );

	if ( ! $author ) {
		return array(
			'name'   => get_bloginfo( 'name' ),
			'url'    => home_url( '/' ),
			'is_org' => true,
		);
	}

	// Only genuinely organisational work loses the person's name.
	if ( ! empty( $author['tk_byline_org'] ) ) {
		return array(
			'name'   => get_bloginfo( 'name' ),
			'url'    => home_url( '/' ),
			'is_org' => true,
		);
	}

	return array(
		'name'   => $author['name'],
		'url'    => $author['url'],
		'is_org' => false,
	);
}

/**
 * Print the byline as a link to the author's page.
 *
 * @param int|null $post_id Post.
 */
function techrato_next_the_byline( $post_id = null ) {
	$byline = techrato_next_byline( $post_id );

	printf(
		'<a class="tk-byline%1$s" href="%2$s" rel="author">%3$s</a>',
		$byline['is_org'] ? ' tk-byline--org' : '',
		esc_url( $byline['url'] ),
		esc_html( $byline['name'] )
	);
}

/**
 * A profile is only worth indexing once it says something.
 *
 * The blueprint asks for thin profiles to stay out of search until they pass
 * a threshold; this is that threshold, in one place so the author page and the
 * robots header cannot disagree about it.
 *
 * @param int $user_id Author.
 * @return bool
 */
function techrato_next_author_is_complete( $user_id ) {
	$author = techrato_next_author( $user_id );

	if ( ! $author ) {
		return false;
	}

	return $author['posts'] > 0
		&& '' !== trim( (string) $author['bio'] )
		&& ! empty( $author['tk_expertise'] );
}
