<?php
/**
 * Custom Theme archive template.
 *
 * Used for post type archives (e.g., projects) and date/author/category/tag
 * archives when no more specific template exists.
 *
 * @package Custom_Theme
 */

get_header();
?>

	<div class="content-area" id="primary">
		<main class="site-main" id="main">

			<?php
			// Archive title.
			$archive_title = get_the_archive_title();
			if ( $archive_title ) :
				?>
				<header class="page-header">
					<h1 class="page-title"><?php echo esc_html( $archive_title ); ?></h1>
					<?php
					$archive_description = get_the_archive_description();
					if ( $archive_description ) :
						echo '<div class="archive-description">' . wp_kses_post( $archive_description ) . '</div>';
					endif;
					?>
				</header>
				<?php
			endif;

			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', get_post_type() );

				endwhile;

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