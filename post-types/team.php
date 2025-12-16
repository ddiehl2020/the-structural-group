<?php
/**
 * the_structural_group Custom Post Type
 * -- Templates
 *     the_structural_group/archive-team.php
 *     the_structural_group/single-team.php
 */
// Register Custom Post Type


function team() {

    $labels = array(
        'name'                  => _x( 'Team', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Team', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Team', 'text_domain' ),
        'name_admin_bar'        => __( 'Team ', 'text_domain' ),
        'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
        'all_items'             => __( 'All Team', 'text_domain' ),
        'add_new_item'          => __( 'Add New Team Member', 'text_domain' ),
        'add_new'               => __( 'Add New', 'text_domain' ),
        'new_item'              => __( 'New Team Member', 'text_domain' ),
        'edit_item'             => __( 'Edit Team Member', 'text_domain' ),
        'update_item'           => __( 'Update Team Member', 'text_domain' ),
        'view_item'             => __( 'View Team Member', 'text_domain' ),
        'search_items'          => __( 'Search Team', 'text_domain' ),
        'not_found'             => __( 'Not found', 'text_domain' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
        'items_list'            => __( 'Team list', 'text_domain' ),
        'items_list_navigation' => __( 'Team list navigation', 'text_domain' ),
        'filter_items_list'     => __( 'Filter Team list', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Team', 'text_domain' ),
        'description'           => __( "Team post type for The Structural Group", 'text_domain' ),
        'labels'                => $labels,
        'menu_icon'             => 'dashicons-groups',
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
        'rewrite'               => array( 'slug' => 'team' )
    );
    register_post_type( 'team', $args );

}
add_action( 'init', 'team', 0 );
