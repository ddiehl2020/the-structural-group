<?php
/**
 * the_structural_group Custom Post Type
 * -- Templates
 *     the_structural_group/archive-careers.php
 *     the_structural_group/single-careers.php
 */
// Register Custom Post Type


function careers() {

    $labels = array(
        'name'                  => _x( 'Careers', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Careers', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Careers', 'text_domain' ),
        'name_admin_bar'        => __( 'Careers ', 'text_domain' ),
        'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
        'all_items'             => __( 'All Careers', 'text_domain' ),
        'add_new_item'          => __( 'Add New Job Opening', 'text_domain' ),
        'add_new'               => __( 'Add New', 'text_domain' ),
        'new_item'              => __( 'New Job Opening', 'text_domain' ),
        'edit_item'             => __( 'Edit Job Opening', 'text_domain' ),
        'update_item'           => __( 'Update Job Opening', 'text_domain' ),
        'view_item'             => __( 'View Job Opening', 'text_domain' ),
        'search_items'          => __( 'Search Careers', 'text_domain' ),
        'not_found'             => __( 'Not found', 'text_domain' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
        'items_list'            => __( 'Careers list', 'text_domain' ),
        'items_list_navigation' => __( 'Careers list navigation', 'text_domain' ),
        'filter_items_list'     => __( 'Filter Careers list', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Careers', 'text_domain' ),
        'description'           => __( "Careers post type for The Structural Group", 'text_domain' ),
        'labels'                => $labels,
        'menu_icon'             => 'dashicons-universal-access',
        'supports'              => array( 'title', 'revisions', 'thumbnail', 'page-attributes' ),
        'taxonomies'            => array(),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 4,
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'rewrite'               => array( 'slug' => 'careers' )
    );
    register_post_type( 'careers', $args );

}
add_action( 'init', 'careers', 0 );
