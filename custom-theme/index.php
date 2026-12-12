<?php
/**
 * Custom Theme index template (fallback).
 *
 * Used for the blog posts index when a static front page is not set,
 * and as a fallback for other template hierarchy levels.
 *
 * @package Custom_Theme
 */

get_header();
?>

	<div class="content-area" id="primary">
		<main class="site-main" id="main">

			<?php
			if ( have_posts() ) :
				/* Start the Loop. */
				while ( have_posts() ) :
					the_post();

					/*
					 * Include the post format-specific template for the content.
					 * Falls back to content.php if a specific format template is missing.
					 */
					get_template_part( 'template-parts/content', get_post_format() );

				endwhile;

				// Pagination.
				the_posts_pagination(
					array(
						'prev_text' => esc_html__( 'Previous', 'custom-theme' ),
						'next_text' => esc_html__( 'Next', 'custom-theme' ),
					)
				);

			else :

				get_template_part( 'template-parts/content', 'none' );

			endif;
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();