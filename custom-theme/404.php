<?php
/**
 * Custom Theme 404 template.
 *
 * Displayed when no content matches the requested URL.
 *
 * @package Custom_Theme
 */

get_header();
?>

	<div class="content-area" id="primary">
		<main class="site-main" id="main">

			<section class="no-results not-found">
				<header class="page-header">
					<h1 class="page-title"><?php esc_html_e( 'Nothing found', 'custom-theme' ); ?></h1>
				</header>

				<div class="page-content">
					<p><?php esc_html_e( 'It looks like nothing was found at this location. Perhaps try searching or returning to the homepage.', 'custom-theme' ); ?></p>

					<?php
					get_search_form();
					?>

					<p>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button"><?php esc_html_e( 'Return to Homepage', 'custom-theme' ); ?></a>
					</p>
				</div>
			</section>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();