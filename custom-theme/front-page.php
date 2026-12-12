<?php
/**
 * Custom Theme front page template.
 *
 * Used for the site's front page when a static front page is assigned
 * in Settings > Reading.
 *
 * @package Custom_Theme
 */

get_header();
?>

	<div class="content-area" id="primary">
		<main class="site-main" id="main">

			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'page' );

				endwhile;
			else :

				get_template_part( 'template-parts/content', 'none' );

			endif;
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();