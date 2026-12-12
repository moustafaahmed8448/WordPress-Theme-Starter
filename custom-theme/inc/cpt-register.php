<?php
/**
 * Custom Post Types and Taxonomies registration.
 *
 * @package Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'projects' custom post type and its taxonomy.
 */
function custom_theme_register_cpts() {

	$labels = array(
		'name'                  => esc_html__( 'Projects', 'custom-theme' ),
		'singular_name'         => esc_html__( 'Project', 'custom-theme' ),
		'menu_name'             => esc_html__( 'Projects', 'custom-theme' ),
		'name_admin_bar'        => esc_html__( 'Project', 'custom-theme' ),
		'archives'              => esc_html__( 'Project Archives', 'custom-theme' ),
		'attributes'            => esc_html__( 'Project Attributes', 'custom-theme' ),
		'parent_item_colon'     => esc_html__( 'Parent Project:', 'custom-theme' ),
		'all_items'             => esc_html__( 'All Projects', 'custom-theme' ),
		'add_new_item'          => esc_html__( 'Add New Project', 'custom-theme' ),
		'add_new'               => esc_html__( 'Add New', 'custom-theme' ),
		'new_item'              => esc_html__( 'New Project', 'custom-theme' ),
		'edit_item'             => esc_html__( 'Edit Project', 'custom-theme' ),
		'update_item'           => esc_html__( 'Update Project', 'custom-theme' ),
		'view_item'             => esc_html__( 'View Project', 'custom-theme' ),
		'view_items'            => esc_html__( 'View Projects', 'custom-theme' ),
		'search_items'          => esc_html__( 'Search Projects', 'custom-theme' ),
		'not_found'             => esc_html__( 'No projects found.', 'custom-theme' ),
		'not_found_in_trash'    => esc_html__( 'No projects found in Trash.', 'custom-theme' ),
		'featured_image'        => esc_html__( 'Project Featured Image', 'custom-theme' ),
		'set_featured_image'    => esc_html__( 'Set project featured image', 'custom-theme' ),
		'remove_featured_image' => esc_html__( 'Remove project featured image', 'custom-theme' ),
		'use_featured_image'    => esc_html__( 'Use as project featured image', 'custom-theme' ),
		'insert_into_item'      => esc_html__( 'Insert into project', 'custom-theme' ),
		'uploaded_to_this_item' => esc_html__( 'Uploaded to this project', 'custom-theme' ),
		'filter_items_list'     => esc_html__( 'Filter projects list', 'custom-theme' ),
		'items_list_navigation' => esc_html__( 'Projects list navigation', 'custom-theme' ),
		'items_list'            => esc_html__( 'Projects list', 'custom-theme' ),
	);

	$args = array(
		'label'                 => esc_html__( 'Project', 'custom-theme' ),
		'description'           => esc_html__( 'Custom post type for managing projects.', 'custom-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'show_in_nav_menus'     => true,
		'show_in_admin_bar'     => true,
		'show_in_rest'          => true,
		'rest_base'             => 'projects',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'has_archive'           => true,
		'has_archive_slug'      => 'projects',
		'rewrite'               => array( 'slug' => 'projects', 'with_front' => false ),
		'query_var'             => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-portfolio',
		'export'                => true,
		'delete_with_user'      => false,
	);

	register_post_type( 'projects', $args );

	$taxonomy_labels = array(
		'name'                       => esc_html__( 'Project Categories', 'custom-theme' ),
		'singular_name'              => esc_html__( 'Project Category', 'custom-theme' ),
		'menu_name'                  => esc_html__( 'Project Categories', 'custom-theme' ),
		'all_items'                  => esc_html__( 'All Project Categories', 'custom-theme' ),
		'parent_item'                => esc_html__( 'Parent Project Category', 'custom-theme' ),
		'parent_item_colon'          => esc_html__( 'Parent Project Category:', 'custom-theme' ),
		'new_item_name'              => esc_html__( 'New Project Category Name', 'custom-theme' ),
		'add_new_item'               => esc_html__( 'Add New Project Category', 'custom-theme' ),
		'edit_item'                  => esc_html__( 'Edit Project Category', 'custom-theme' ),
		'update_item'                => esc_html__( 'Update Project Category', 'custom-theme' ),
		'view_item'                  => esc_html__( 'View Project Category', 'custom-theme' ),
		'separate_items_with_commas' => esc_html__( 'Separate project categories with commas', 'custom-theme' ),
		'add_or_remove_items'        => esc_html__( 'Add or remove project categories', 'custom-theme' ),
		'choose_from_most_used'      => esc_html__( 'Choose from most used project categories', 'custom-theme' ),
		'most_used'                  => esc_html__( 'Most Used', 'custom-theme' ),
		'search_items'               => esc_html__( 'Search Project Categories', 'custom-theme' ),
		'not_found'                  => esc_html__( 'No project categories found.', 'custom-theme' ),
		'no_terms'                   => esc_html__( 'No project categories', 'custom-theme' ),
		'items_list'                 => esc_html__( 'Project categories list', 'custom-theme' ),
		'items_list_navigation'      => esc_html__( 'Project categories list navigation', 'custom-theme' ),
	);

	$taxonomy_args = array(
		'labels'                     => $taxonomy_labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_in_menu'               => true,
		'show_in_nav_menus'          => true,
		'show_in_rest'               => true,
		'rest_base'                  => 'project-categories',
		'rest_controller_class'      => 'WP_REST_Terms_Controller',
		'show_tagcloud'              => true,
		'show_in_quick_edit'         => true,
		'show_admin_column'          => true,
		'rewrite'                    => array( 'slug' => 'project-categories', 'with_front' => false, 'hierarchical' => true ),
		'query_var'                  => 'project-category',
		'meta_box_cb'                => 'post_categories_meta_box',
		'show_in_quick_edit'         => true,
	);

	register_taxonomy( 'project_categories', array( 'projects' ), $taxonomy_args );
}
add_action( 'init', 'custom_theme_register_cpts', 0 );