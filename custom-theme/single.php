<?php
/**
 * Custom Theme single post template.
 *
 * Used for single posts (post_type = 'post') and falls back for
 * single custom post types if no specific single-{post_type}.php exists.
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

				get_template_part( 'template-parts/content', 'single' );

				// If comments are open or there is at least one comment, load the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

				// Previous/next post navigation.
				the_post_navigation(
					array(
						'prev_text' => esc_html__( 'Previous post:', 'custom-theme' ),
						'next_text' => esc_html__( 'Next post:', 'custom-theme' ),
					)
				);

			endwhile;
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();