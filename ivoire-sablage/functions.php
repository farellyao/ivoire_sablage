<?php
/**
 * Core functions and setup for Ivoire Sablage theme.
 */

if ( ! function_exists( 'ivoire_sablage_setup' ) ) :
    function ivoire_sablage_setup() {
        // Theme support
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo', array(
            'height'      => 80,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ) );
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );

        // Register main navigation menu
        register_nav_menus( array(
            'menu-1' => esc_html__( 'Primary', 'ivoire-sablage' ),
        ) );
    }
endif;
add_action( 'after_setup_theme', 'ivoire_sablage_setup' );

/**
 * Enqueue styles and scripts.
 */
function ivoire_sablage_scripts() {
    // Theme stylesheet
    wp_enqueue_style( 'ivoire-sablage-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Custom scripts
    wp_enqueue_script( 'ivoire-sablage-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'ivoire_sablage_scripts' );

// Include Assets Manager for Component styles
require_once get_template_directory() . '/inc/assets-manager.php';

// Include Custom Post Types and custom metaboxes
require_once get_template_directory() . '/inc/cpts.php';

// Include PDF Generation functionality
require_once get_template_directory() . '/inc/pdf-generator.php';

// Include Form Handlers for AJAX submissions
require_once get_template_directory() . '/inc/form-handlers.php';

// Include Compatibility & SEO optimization
require_once get_template_directory() . '/inc/compatibility.php';

// Include Demo content & Setup
require_once get_template_directory() . '/inc/demo-importer.php';
