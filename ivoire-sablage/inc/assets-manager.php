<?php
// Enqueue components.css styles
function is_enqueue_components_css() {
    wp_enqueue_style( 'is-components-style', get_template_directory_uri() . '/assets/css/components.css', array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'is_enqueue_components_css', 15 );
