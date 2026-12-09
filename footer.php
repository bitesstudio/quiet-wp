<?php
/**
 * Footer.
 *
 * @package Quiet
 */
?>
</main>

<?php quiet_floating_card(); ?>

<footer class="site-footer">
	<div class="container footer-inner">
		<p class="footer-copy">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			&middot;
			<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'quiet' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '由 WordPress 驱动', 'quiet' ); ?></a>
		</p>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-list',
					'depth'          => 1,
				)
			);
			?>
		<?php else : ?>
			<nav class="footer-nav" aria-label="<?php esc_attr_e( '页脚导航', 'quiet' ); ?>">
				<a href="<?php echo esc_url( home_url( '/feed/' ) ); ?>">RSS</a>
			</nav>
		<?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
