<?php
/**
 * The bottom of every page.
 *
 * @package techrato-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="tk-footer" role="contentinfo">
	<div class="tk-container tk-footer__inner">
		<?php
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'tk-footer__list',
				'depth'          => 1,
			) );
		}

		if ( has_nav_menu( 'policies' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'policies',
				'container'      => false,
				'menu_class'     => 'tk-footer__list tk-footer__list--policies',
				'depth'          => 1,
			) );
		}
		?>

		<?php if ( defined( 'TK_NEXT_PREVIEWING' ) ) : ?>
			<?php /* Only in the preview, and only so the reader can tell at a glance
			         whether the build they are looking at is the one they just
			         uploaded, or a page the cache kept. */ ?>
			<p class="tk-footer__build">
				<?php
				printf(
					/* translators: %s: theme version */
					esc_html__( 'پیش‌نمایش تکراتو نکست — نسخه %s', 'techrato-next' ),
					esc_html( TECHRATO_NEXT_VERSION )
				);
				?>
			</p>
		<?php endif; ?>

		<p class="tk-footer__note">
			<?php
			printf(
				/* translators: 1: year, 2: site name */
				esc_html__( '© %1$s %2$s', 'techrato-next' ),
				esc_html( date_i18n( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
