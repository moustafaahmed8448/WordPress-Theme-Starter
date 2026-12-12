<?php
/**
 * Custom Theme page template.
 *
 * Used for single pages (post_type = 'page').
 *
 * @package Custom_Theme
 */

get_header();
?>

	<div class="content-area" id="primary">
		<main class="site-main" id="main">

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'page' );

				// If comments are open or there is at least one comment, load the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

			endwhile;
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();