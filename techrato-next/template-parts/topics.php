<?php
/**
 * The topics strip. Part of the blueprint's "flow of content types, topics and
 * authors"; it disappears when the site has no categories worth showing.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tk_terms = get_categories( array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => 8,
	'parent'     => 0,
	'hide_empty' => true,
) );

if ( empty( $tk_terms ) || is_wp_error( $tk_terms ) ) {
	return;
}
?>
<section class="tk-section" aria-labelledby="tk-topics-title">
	<h2 class="tk-section-title" id="tk-topics-title"><?php esc_html_e( 'موضوع‌ها', 'techrato-next' ); ?></h2>

	<ul class="tk-topics">
		<?php foreach ( $tk_terms as $tk_term ) : ?>
			<li>
				<a class="tk-topic" href="<?php echo esc_url( get_category_link( $tk_term ) ); ?>">
					<span class="tk-topic__name"><?php echo esc_html( $tk_term->name ); ?></span>
					<span class="tk-topic__count"><?php echo esc_html( number_format_i18n( $tk_term->count ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
