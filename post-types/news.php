<?php
/**
 * the_structural_group Custom Post Type
 * -- Templates
 *     the_structural_group/archive-news.php
 *     the_structural_group/single-news.php
 */
// Register Custom Post Type


function news() {

    $labels = array(
        'name'                  => _x( 'News', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'News', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'News', 'text_domain' ),
        'name_admin_bar'        => __( 'News ', 'text_domain' ),
        'parent_item_colon'     => __( 'Parent Item:', 'text_domain' ),
        'all_items'             => __( 'All News', 'text_domain' ),
        'add_new_item'          => __( 'Add New Article', 'text_domain' ),
        'add_new'               => __( 'Add New', 'text_domain' ),
        'new_item'              => __( 'New Article', 'text_domain' ),
        'edit_item'             => __( 'Edit Article', 'text_domain' ),
        'update_item'           => __( 'Update Article', 'text_domain' ),
        'view_item'             => __( 'View Article', 'text_domain' ),
        'search_items'          => __( 'Search News', 'text_domain' ),
        'not_found'             => __( 'Not found', 'text_domain' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
        'items_list'            => __( 'News list', 'text_domain' ),
        'items_list_navigation' => __( 'News list navigation', 'text_domain' ),
        'filter_items_list'     => __( 'Filter News list', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'News', 'text_domain' ),
        'description'           => __( "News post type for The Structural Group", 'text_domain' ),
        'labels'                => $labels,
        'menu_icon'             => 'dashicons-media-spreadsheet',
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
        'rewrite'               => array( 'slug' => 'news' )
    );
    register_post_type( 'news', $args );

}
add_action( 'init', 'news', 0 );

function news_taxonomies() {
    register_taxonomy(
        'news_categories',
		'news',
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

add_action( 'init', 'news_taxonomies', 0 );
