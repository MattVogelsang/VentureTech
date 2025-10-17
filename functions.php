<?php
/**
 * VentureTech Custom Theme functions and definitions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function vt_theme_setup() {
    // Add theme support for block theme
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'vt-custom-theme'),
        'footer' => __('Footer Menu', 'vt-custom-theme'),
    ));
}
add_action('after_setup_theme', 'vt_theme_setup');

// Enqueue scripts and styles
function vt_enqueue_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=IBM+Plex+Sans:ital,wght@0,100..700;1,100..700&display=swap', array(), null);
    
    // Enqueue compiled Tailwind CSS
    wp_enqueue_style('vt-tailwind', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.0');
    
    // Enqueue Font Awesome
    wp_enqueue_script('font-awesome', 'https://kit.fontawesome.com/77cccdd19e.js', array(), null, true);
    
    // Enqueue custom JavaScript
    wp_enqueue_script('vt-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
    
    // Add editor styles
    add_editor_style('assets/css/style.css');
}
add_action('wp_enqueue_scripts', 'vt_enqueue_scripts');

// Add custom body classes
function vt_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'vt_body_classes');
