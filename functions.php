<?php
/**
 * the_structural_group functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package the_structural_group
 */
 


if ( ! function_exists( 'the_structural_group_setup' ) ) :
// Sets up theme defaults and registers support for various WordPress features.
function the_structural_group_setup() {
    // Make theme available for translation.
    load_theme_textdomain( 'the_structural_group', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus( array(
        'main-menu' => __( 'Main Menu' ),
    ) );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Enable support for Post Formats.
    add_theme_support( 'post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
    ) );

    // Set up the WordPress core custom background feature.
    add_theme_support( 'custom-background', apply_filters( 'the_structural_group_custom_background_args', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ) ) );
	
	// Hide Admin Bar
	// add_filter('show_admin_bar', '__return_false');

}
endif;
add_action( 'after_setup_theme', 'the_structural_group_setup' );

// Register widget area.
function the_structural_group_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'the_structural_group' ),
        'id'            => 'sidebar-1',
        'description'   => '',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'the_structural_group_widgets_init' );

// Hide Text Editor on Certain Pages.
function hide_editor() {
    // Get the Post ID.
    // $post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
    // if( !isset( $post_id ) ) return;

    // Get the name of the Page Template file.
    // $template_file = get_post_meta($post_id, '_wp_page_template', true);
    remove_post_type_support('page', 'editor');
}
add_action( 'admin_init', 'hide_editor' );

// Hide Unwanted Admin Menu Items.
function remove_admin_menu_items() {
	$remove_menu_items = array(__('Comments'));
	global $menu;
	end ($menu);
	while (prev($menu)){
		$item = explode(' ',$menu[key($menu)][0]);
		if(in_array($item[0] != NULL?$item[0]:"" , $remove_menu_items)){
		unset($menu[key($menu)]);}
	}
}
add_action('admin_menu', 'remove_admin_menu_items');

// Hide Unwanted Meta Boxes.
function remove_fields() {
    remove_meta_box( 'postexcerpt', 'page', 'normal' );
    remove_meta_box( 'trackbacksdiv', 'page', 'normal' );
	remove_meta_box( 'commentstatusdiv' , 'page' , 'normal' );
	remove_meta_box( 'commentsdiv' , 'page' , 'normal' );
    remove_meta_box( 'revisionsdiv', 'page', 'normal' );
	remove_meta_box( 'authordiv' , 'page' , 'normal' );
	remove_meta_box( 'slugdiv' , 'page' , 'normal' );
	remove_meta_box( 'postimagediv' , 'page' , 'side' );
}
add_action( 'do_meta_boxes', 'remove_fields' );

// Allow SVG
function cc_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

// Sort Admin Menu Items.
function custom_menu_order($menu_ord) {
    if (!$menu_ord) return true;
     
    return array(
        'index.php', // Dashboard
        'theme-options', // Theme Options
        'separator1', // First separator
        'edit.php?post_type=careers', // Careers
        'edit.php?post_type=case-studies', // Case Studies
        'edit.php?post_type=news', // News
        'edit.php?post_type=portfolio', // Portfolio
        'edit.php?post_type=team', // Team
        'edit.php?post_type=page', // Pages
        'separator2', // Second separator
        'upload.php', // Media
        'separator-last', // Last separator
        'themes.php', // Appearance
        'plugins.php', // Plugins
        'users.php', // Users
        'tools.php', // Tools
        'options-general.php', // Settings
    );
}
add_filter('custom_menu_order', 'custom_menu_order'); // Activate custom_menu_order
add_filter('menu_order', 'custom_menu_order');

// Rename 'Default Template'.
add_filter('default_page_template_title', function() {
    return __('Select Template:', 'your_text_domain');
});

// Add logo to Login
function custom_login_logo() {
    echo '<style type="text/css">
        h1 a { background-image:url(/wp-content/themes/the_structural_group/resources/img/admin/logo.png) !important; width:280px !important; background-size: 280px !important;}
    </style>';
}
add_action('login_head', 'custom_login_logo');

// Rename unwanted templates from appearing in Page Attributes.
function rrwd_remove_page_template( $pages_templates ) {
    unset( $pages_templates['single-careers.php'] );
    unset( $pages_templates['archive-careers.php'] );
    unset( $pages_templates['single-news.php'] );
    unset( $pages_templates['archive-news.php'] );
    unset( $pages_templates['single-team.php'] );
    unset( $pages_templates['archive-team.php'] );
    unset( $pages_templates['single-case-studies.php'] );
    unset( $pages_templates['archive-case-studies.php'] );
    unset( $pages_templates['single-portfolio.php'] );
    unset( $pages_templates['archive-portfolio.php'] );
    return $pages_templates;
}
add_filter( 'theme_page_templates', 'rrwd_remove_page_template' );

// Keep WordPress version from being discovered
function remove_version() {
  return '';
}
add_filter('the_generator', 'remove_version');

// Limit information on failed login attempts
function wrong_login() {
  return 'Wrong username or password.';
}
add_filter('login_errors', 'wrong_login');

// Turnoff plugins/themes editor
define('DISALLOW_FILE_EDIT', false);

// Remove Live Writer link
remove_action('wp_head', 'wlwmanifest_link');

// Hide the fact that you're using WP
remove_action('wp_head', 'rsd_link');

// Remove <p> and <br/> from Contact Form 7
add_filter('wpcf7_autop_or_not', '__return_false');







/*********************************************/
/****************** STYLES *******************/
/*********************************************/

function the_structural_group_styles() {
    global $wp_styles;

    wp_register_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Yantramanav:wght@100;300;400;500;700;900&display=swap', array(), null, false);
    wp_register_style('web-fonts', 'https://use.typekit.net/xhr2ipt.css', array(), null, false);
    wp_register_style('fontAwesome', 'https://use.fontawesome.com/releases/v5.7.0/css/all.css', array(), null, false);
    wp_register_style('css-base', get_stylesheet_directory_uri() . '/resources/css/base.css', array(), '1.0.3', false);
    wp_register_style('css-header', get_stylesheet_directory_uri() . '/resources/css/header.css', array(), '1.0.3', false);
    wp_register_style('css-footer', get_stylesheet_directory_uri() . '/resources/css/footer.css', array(), '1.0.3', false);

	wp_enqueue_style('google-fonts');
	wp_enqueue_style('web-fonts');
	wp_enqueue_style('fontAwesome');
	wp_enqueue_style('css-base');
	wp_enqueue_style('css-header');
	wp_enqueue_style('css-footer');

}

add_action( 'wp_enqueue_scripts', 'the_structural_group_styles' );







/*********************************************/
/****************** SCRIPTS *******************/
/*********************************************/

function the_structural_group_scripts() {
    global $wp_scripts;

    wp_register_script('modernizr',get_stylesheet_directory_uri() . '/resources/js/libs/modernizr-2.8.3.min.js',false,'1.0.0',false);
    wp_register_script('jquery-base', get_stylesheet_directory_uri() . '/resources/js/libs/jquery-3.0.0.min.js', array('jquery'), null, false);
    wp_register_script('js-object-fit',get_stylesheet_directory_uri() . '/resources/js/object-fit-videos.min.js',array('jquery'),null,true);
	wp_register_script('gsap','https://cdnjs.cloudflare.com/ajax/libs/gsap/3.8.0/gsap.min.js',array('jquery'),null,true);
	wp_register_script('scrollTrigger','https://cdnjs.cloudflare.com/ajax/libs/gsap/3.4.2/ScrollTrigger.min.js',array('jquery'),null,true);
    wp_register_script('jquery-easing',get_stylesheet_directory_uri() . '/resources/js/jquery.easing.1.3.js',array('jquery'),'1.3.0',true);
    wp_register_script('jquery-swiper',get_stylesheet_directory_uri() . '/resources/js/swiper.min.js',array('jquery'),'1.0.0',true);
    wp_register_script('main-scripts',get_stylesheet_directory_uri() . '/resources/js/scripts.js',array('jquery'),'1.0.0',true);

    wp_enqueue_script('modernizr');
    wp_enqueue_script('jquery-base');
    wp_enqueue_script('js-object-fit');
    wp_enqueue_script('gsap');
    wp_enqueue_script('scrollTrigger');
    wp_enqueue_script('jquery-easing');
    wp_enqueue_script('jquery-swiper');
    wp_enqueue_script('main-scripts');

}

add_action( 'wp_enqueue_scripts', 'the_structural_group_scripts' );







/**************************************/
/************* CUSTOMIZER *************/
/**************************************/

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function the_structural_group_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
}
add_action( 'customize_register', 'the_structural_group_customize_register' );

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function the_structural_group_customize_preview_js() {
	wp_enqueue_script( 'the_structural_group_customizer', get_template_directory_uri() . '/resources/js/customizer.js', array( 'customize-preview' ), '20151215', true );
}
add_action( 'customize_preview_init', 'the_structural_group_customize_preview_js' );







/***********************************************/
/************* ADMIN (FOR ACF PRO) *************/
/***********************************************/

// Remove Posts from Admin Menu
function the_structural_group_remove_posts() {
    remove_menu_page( 'edit.php' );
}
add_action( 'admin_menu', 'the_structural_group_remove_posts', 999 );

/**
 * Options Pages use ACF PRO
 * http://www.advancedcustomfields.com/
 *
 * -- @acf_add_options_page()
 *    http://www.advancedcustomfields.com/resources/acf_add_options_page/
 *
 * -- @acf_add_options_sub_page()
 *    http://www.advancedcustomfields.com/resources/acf_add_options_sub_page/
 */
if( function_exists('acf_add_options_page') ) {

    /**
     * Theme Options Page
     */
    acf_add_options_page(array(
        'page_title'    => 'Theme Options',
        'menu_title'    => 'Theme Options',
        'menu_slug'     => 'theme-options',
        'capability'    => 'edit_posts',
        'parent_slug'   => '',
        'position'      => '3',
        'icon_url'      => 'dashicons-admin-generic'
    ));
	
}


/**
 * Include Custom Post Types
 */


// Careers CPT

if ( file_exists( dirname(__FILE__) . '/post-types/careers.php' ) ) {
    include( dirname(__FILE__) . '/post-types/careers.php' );
}

// News CPT

if ( file_exists( dirname(__FILE__) . '/post-types/news.php' ) ) {
    include( dirname(__FILE__) . '/post-types/news.php' );
}

// Team CPT

if ( file_exists( dirname(__FILE__) . '/post-types/team.php' ) ) {
    include( dirname(__FILE__) . '/post-types/team.php' );
}

// Case Studies CPT

if ( file_exists( dirname(__FILE__) . '/post-types/case-studies.php' ) ) {
    include( dirname(__FILE__) . '/post-types/case-studies.php' );
}

// Portfolio CPT

if ( file_exists( dirname(__FILE__) . '/post-types/portfolio.php' ) ) {
    include( dirname(__FILE__) . '/post-types/portfolio.php' );
}








/***********************************************/
/****************** MAIN MENU ******************/
/***********************************************/

// Main Menu
class main_menu_walker extends Walker {
    public $tree_type = array( 'post_type', 'taxonomy', 'custom' );
    public $db_fields = array( 'parent' => 'menu_item_parent', 'id' => 'db_id' );
    
    function start_lvl( &$output, $depth = 0, $args = array() ) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu__wrapper clearfix\">\n";
    }
    
    public function end_lvl( &$output, $depth = 0, $args = array() ) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }
    
    public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        $args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $id = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args, $depth );
        $id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names .'>';

        $atts = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
        $atts['href']   = ! empty( $item->url )        ? $item->url        : '';

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );
        $title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
        $item_output = $args->before;
        $item_output .= '<a '. $attributes .'>';
        $item_output .= $args->link_before .'<span>'.$title.'</span>'. $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }

    public function end_el( &$output, $item, $depth = 0, $args = array() ) {
        $output .= "</li>\n";
    }

}