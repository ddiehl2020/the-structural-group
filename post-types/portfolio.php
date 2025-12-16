<?php
/**
 * the_structural_group Custom Post Type
 * -- Templates
 *     the_structural_group/archive-portfolio.php
 *     the_structural_group/single-portfolio.php
 */
// Register Custom Post Type


function portfolio() {

    $labels = array(
        'name'                  => _x( 'Portfolio', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Portfolio', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Portfolio', 'text_domain' ),
        'name_admin_bar'        => __( 'Portfolio ', 'text_domain' ),
        'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
        'all_items'             => __( 'All Portfolio', 'text_domain' ),
        'add_new_item'          => __( 'Add New Portfolio', 'text_domain' ),
        'add_new'               => __( 'Add New', 'text_domain' ),
        'new_item'              => __( 'New Portfolio', 'text_domain' ),
        'edit_item'             => __( 'Edit Portfolio', 'text_domain' ),
        'update_item'           => __( 'Update Portfolio', 'text_domain' ),
        'view_item'             => __( 'View Portfolio', 'text_domain' ),
        'search_items'          => __( 'Search Portfolio', 'text_domain' ),
        'not_found'             => __( 'Not found', 'text_domain' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
        'items_list'            => __( 'Case Studies list', 'text_domain' ),
        'items_list_navigation' => __( 'Portfolio list navigation', 'text_domain' ),
        'filter_items_list'     => __( 'Filter Portfolio list', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Portfolio', 'text_domain' ),
        'description'           => __( "Portfolio post type for The Structural Group", 'text_domain' ),
        'labels'                => $labels,
        'menu_icon'             => 'dashicons-building',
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
        'rewrite'               => array( 'slug' => 'projects/portfolio' )
    );
    register_post_type( 'portfolio', $args );

}
add_action( 'init', 'portfolio', 0 );

function portfolio_taxonomies() {
    register_taxonomy(
        'portfolio_categories',
		'portfolio',
        array(
            'labels' => array(
                'name' => 'Categories',
                'add_new_item' => 'Add New Category',
                'new_item_name' => "New Category",
            ),
			'show_ui' => true,
			'show_tagcloud' => false,
			'hierarchical' => true,
			'show_admin_column' => true
        )
    );
}

add_action( 'init', 'portfolio_taxonomies', 0 );
