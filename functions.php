<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}

/**
 * Get cache-busting version based on file modified time.
 */
function sajo_asset_version($relative_path) {
  $file_path = get_template_directory() . $relative_path;

  if (file_exists($file_path)) {
    return (string) filemtime($file_path);
  }

  return null;
}

/**
 * Register Theme Styles
 * https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */
function sajo_styles() {
  // wp_enqueue_style( 'core', get_template_directory_uri() . '/style.css' );
  wp_enqueue_style('main-styles', get_template_directory_uri() . '/css/main.bundle.css', array(), sajo_asset_version('/css/main.bundle.css'));
  wp_enqueue_style('bootstrap.css', get_template_directory_uri() . '/css/bootstrap.min.css', array(), sajo_asset_version('/css/bootstrap.min.css'));
  wp_enqueue_style('owl-carousel.css', get_template_directory_uri() . '/css/owl.carousel.min.css', array(), sajo_asset_version('/css/owl.carousel.min.css'));

  // wp_enqueue_style('font-awesome.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css');

  $mainColor = get_field('primary_color', 'option');
  $secondaryColor = get_field('secundary_color', 'option');
  $thirdColor = get_field('third_color', 'option');
  $fourColor = get_field('four_color', 'option');
  $marronDark = get_field('marron_dark', 'option');

  $inline_css = ":root {\n";
  $inline_css .= "  --main-color: {$mainColor};\n";
  $inline_css .= "  --secondary-color: {$secondaryColor};\n";
  $inline_css .= "  --third-color: {$thirdColor};\n";
  $inline_css .= "  --four-color: {$fourColor};\n";
  $inline_css .= "}\n";

  wp_add_inline_style('main-styles', $inline_css);
}
add_action('wp_enqueue_scripts', 'sajo_styles');

/**
 * Register Theme Scripts
 * https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */
function sajo_scripts() {
  if (!is_admin()) {
    wp_deregister_script('jquery');
    wp_register_script('jquery', get_template_directory_uri() . '/js/jquery-3.5.1.min.js', array(), sajo_asset_version('/js/jquery-3.5.1.min.js'), true);
  }

  wp_enqueue_script('jquery');
  wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/js/bootstrap.min.js', array('jquery'), sajo_asset_version('/js/bootstrap.min.js'), true);
  wp_enqueue_script('owl-carousel-js', get_template_directory_uri() . '/js/owl.carousel.min.js', array('jquery'), sajo_asset_version('/js/owl.carousel.min.js'), true);
  wp_enqueue_script('main-scripts', get_template_directory_uri() . '/js/main.bundle.js', array('jquery', 'owl-carousel-js'), sajo_asset_version('/js/main.bundle.js'), true);

  // Defer non-critical JS while keeping it in footer.
  wp_script_add_data('bootstrap-js', 'strategy', 'defer');
  wp_script_add_data('owl-carousel-js', 'strategy', 'defer');
  wp_script_add_data('main-scripts', 'strategy', 'defer');

  $inline_js = 'const _sajoURI_ = "' . esc_js(get_template_directory_uri()) . '", _sajoURL_ = "' . esc_js(get_site_url()) . '";';
  wp_add_inline_script('main-scripts', $inline_js, 'before');
}
add_action('wp_enqueue_scripts', 'sajo_scripts');

/**
 * Register Navigation Menus
 * https://developer.wordpress.org/reference/functions/register_nav_menus/
 */
function sajo_navigation_menus() {
  $locations = array(
    'main_menu' => __( 'Main Menu', 'text_domain' )
  );
  register_nav_menus( $locations );
}
add_action( 'init', 'sajo_navigation_menus' );

/**
 * Theme support
 * https://developer.wordpress.org/reference/functions/add_theme_support/
 */
add_theme_support( 'custom-logo' );

// Options page
function sajo_register_acf_options_pages() {
  if (!function_exists('acf_add_options_page')) {
    return;
  }

  acf_add_options_page(array(
    'page_title'    => 'Theme Settings',
    'menu_title'    => 'Theme Settings',
    'menu_slug'     => 'theme-settings',
    'capability'    => 'edit_posts',
    'redirect'      => true,
  ));
  // Header options
  acf_add_options_sub_page(array(
    'page_title'    => 'Header',
    'menu_title'    => 'Header',
    'parent_slug'   => 'theme-settings',
  ));
  // Footer options
  acf_add_options_sub_page(array(
    'page_title'    => 'Footer',
    'menu_title'    => 'Footer',
    'parent_slug'   => 'theme-settings',
  ));
  // Globals options
  acf_add_options_sub_page(array(
    'page_title'    => 'Globals styles',
    'menu_title'    => 'Globals styles',
    'parent_slug'   => 'theme-settings',
  ));
}
add_action('acf/init', 'sajo_register_acf_options_pages');
// CPT Bodas
add_theme_support('post-thumbnails');
add_post_type_support( 'weddings', 'thumbnail' );
function wedding_post(){
  /*====== Argument post type =====*/
  $services = array(
    'public' => true,
    'has_archive' => true,
    'label'  => 'Weddings',
    'menu_icon' => 'dashicons-heart',
    'supports' => ['title', 'editor', 'thumbnail'],
    'taxonomies' => array('wedding_cat', 'destination')
  );
  /*============ Register post type ============*/
  register_post_type('weddings', $services);
  /*============ Categories ============*/
  $category = array(
    'name' => _x('Category', 'taxonomy general name'),
    'singular_name' => _x('Category', 'taxonomy singular name'),
    'search_items' =>  __('Search Category'),
    'all_items' => __('All Category'),
    'parent_item' => __('Parent Category'),
    'parent_item_colon' => __('Parent Category:'),
    'edit_item' => __('Edit Category'),
    'update_item' => __('Update Category'),
    'add_new_item' => __('Add New Category'),
    'new_item_name' => __('New Category Name'),
    'menu_name' => __('Category'),
  );
  /*========== Register taxonomy ==========*/
  register_taxonomy('wedding_cat', array('weddings'), array(
    'hierarchical' => true,
    'labels' => $category,
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'wedding_cat'),
  ));
  /*============ Destination ============*/
  $category = array(
    'name' => _x('Destino', 'taxonomy general name'),
    'singular_name' => _x('Destino', 'taxonomy singular name'),
    'search_items' =>  __('Search Destino'),
    'all_items' => __('All Destino'),
    'parent_item' => __('Parent Destino'),
    'parent_item_colon' => __('Parent Destino:'),
    'edit_item' => __('Edit Destino'),
    'update_item' => __('Update Destino'),
    'add_new_item' => __('Add New Destino'),
    'new_item_name' => __('New Destino Name'),
    'menu_name' => __('Destino'),
  );
  /*========== Register taxonomy ==========*/
  register_taxonomy('destination', array('weddings'), array(
    'hierarchical' => true,
    'labels' => $category,
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'destino'),
  ));
}
add_action('init', 'wedding_post', 3);