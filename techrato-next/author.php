<?php
/**
 * An author's page: who they are, then what they have written.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$tk_author = techrato_next_author( (int) get_queried_object_id() );
?>

<div class="tk-container tk-stack">

	<?php if ( $tk_author ) : ?>
		<header class="tk-author">
			<img class="tk-author__avatar" src="<?php echo esc_url( $tk_author['avatar'] ); ?>"
				alt="" width="96" height="96" loading="lazy" decoding="async">

			<div class="tk-author__body">
				<p class="tk-eyebrow"><?php esc_html_e( 'نویسنده', 'techrato-next' ); ?></p>
				<h1 class="tk-author__name"><?php echo esc_html( $tk_author['name'] ); ?></h1>

				<?php if ( $tk_author['tk_role_title'] ) : ?>
					<p class="tk-author__role"><?php echo esc_html( $tk_author['tk_role_title'] ); ?></p>
				<?php endif; ?>

				<?php if ( $tk_author['bio'] ) : ?>
					<p class="tk-author__bio"><?php echo esc_html( $tk_author['bio'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $tk_author['tk_expertise'] ) ) : ?>
					<ul class="tk-author__expertise" aria-label="<?php esc_attr_e( 'حوزه‌های تخصص', 'techrato-next' ); ?>">
						<?php foreach ( $tk_author['tk_expertise'] as $tk_area ) : ?>
							<li><?php echo esc_html( $tk_area ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<p class="tk-meta">
					<span>
						<?php
						printf(
							/* translators: %s: number of posts */
							esc_html__( '%s مطلب منتشر شده', 'techrato-next' ),
							esc_html( number_format_i18n( $tk_author['posts'] ) )
						);
						?>
					</span>

					<?php if ( ! empty( $tk_author['tk_identity_links'] ) ) : ?>
						<span class="tk-meta__dot" aria-hidden="true"></span>
						<?php foreach ( $tk_author['tk_identity_links'] as $tk_link ) : ?>
							<a class="tk-ltr" href="<?php echo esc_url( $tk_link ); ?>" rel="me noopener" target="_blank"><?php
								echo esc_html( wp_parse_url( $tk_link, PHP_URL_HOST ) );
							?></a>
						<?php endforeach; ?>
					<?php endif; ?>
				</p>
			</div>
		</header>

		<?php if ( $tk_author['tk_credentials'] ) : ?>
			<section class="tk-author__panel">
				<h2 class="tk-author__panel-title"><?php esc_html_e( 'چرا این نویسنده', 'techrato-next' ); ?></h2>
				<p><?php echo esc_html( $tk_author['tk_credentials'] ); ?></p>
			</section>
		<?php endif; ?>

		<?php if ( $tk_author['tk_corrections'] ) : ?>
			<section class="tk-author__panel">
				<h2 class="tk-author__panel-title"><?php esc_html_e( 'سیاست اصلاحیه', 'techrato-next' ); ?></h2>
				<p><?php echo esc_html( $tk_author['tk_corrections'] ); ?></p>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<h2 class="tk-section-title"><?php esc_html_e( 'نوشته‌های این نویسنده', 'techrato-next' ); ?></h2>

	<?php if ( have_posts() ) : ?>
		<div class="tk-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 1,
			'prev_text' => __( 'قبلی', 'techrato-next' ),
			'next_text' => __( 'بعدی', 'techrato-next' ),
		) );
		?>
	<?php else : ?>
		<?php techrato_next_empty_state( __( 'این نویسنده هنوز مطلبی منتشر نکرده است.', 'techrato-next' ) ); ?>
	<?php endif; ?>

</div>

<?php get_footer(); ?>
