<?php
/**
 * Custom Theme footer template.
 *
 * Displays the Elementor Pro footer template if one is assigned via
 * Elementor Theme Builder; otherwise renders a semantic HTML5 fallback.
 *
 * @package Custom_Theme
 */

// If Elementor Pro Theme Builder is handling the footer, let it take over.
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
	return;
}
?>

	</main><!-- #main-content -->

	<footer class="site-footer" id="colophon">
		<div class="site-footer__inner container">
			<?php
			// Footer navigation menu.
			if ( has_nav_menu( 'footer' ) ) :
				?>
				<nav class="footer-navigation" id="footer-navigation">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_class'     => 'footer-menu',
							'container'      => 'div',
							'container_class'=> 'footer-menu__wrapper',
							'fallback_cb'    => false,
							'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						)
					);
					?>
				</nav>
				<?php
			endif;
			?>

			<div class="site-info">
				<?php
				printf(
					esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'custom-theme' ),
					esc_html( date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</div>
		</div>
	</footer><!-- #colophon -->

<?php wp_footer(); ?>
</body>
</html>