<?php
/**
 * Custom Theme header template.
 *
 * Displays the Elementor Pro header template if one is assigned via
 * Elementor Theme Builder; otherwise renders a semantic HTML5 fallback.
 *
 * @package Custom_Theme
 */

// If Elementor Pro Theme Builder is handling the header, let it take over.
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
	return;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'custom-theme' ); ?>
</a>

<header class="site-header" id="site-header">
	<div class="site-header__inner container">
		<?php
		// Display custom logo if set.
		if ( function_exists( 'the_custom_logo' ) ) {
			the_custom_logo();
		}
		?>

		<div class="site-header__branding">
			<?php
			if ( is_front_page() && is_home() ) :
				?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
				<?php
			else :
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			endif;

			$description = get_bloginfo( 'description', 'display' );
			if ( $description ) :
				?>
				<p class="site-description"><?php echo esc_html( $description ); ?></p>
				<?php
			endif;
			?>
		</div>

		<nav class="site-navigation" id="site-navigation">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<?php esc_html_e( 'Menu', 'custom-theme' ); ?>
			</button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'primary-menu',
					'container'      => 'div',
					'container_class'=> 'primary-menu__wrapper',
					'fallback_cb'    => false,
					'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
					'depth'          => 2,
				)
			);
			?>
		</nav>
	</div>
</header>

<main class="site-main" id="main-content">