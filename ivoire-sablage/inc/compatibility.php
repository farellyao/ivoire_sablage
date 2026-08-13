<?php
/**
 * Add Elementor and Gutenberg compatibility features and general theme support options.
 */

function is_register_elementor_and_gutenberg_supports() {
    // Add Gutenberg block style support
    add_theme_support( 'wp-block-styles' );

    // Add Gutenberg wide images / full-width alignments alignment support
    add_theme_support( 'align-wide' );

    // Support responsive embedded contents (videos etc)
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'is_register_elementor_and_gutenberg_supports' );


/**
 * Register Elementor Custom Canvas Page Templates if Elementor is active.
 * We also expose our header and footer in the theme layout so Elementor Pro can override them seamlessly.
 */
function is_add_elementor_page_templates( $templates, $theme, $post ) {
    $templates['page-templates/template-home.php'] = 'Ivoire Sablage - Modèle Accueil';
    $templates['page-templates/template-about.php'] = 'Ivoire Sablage - Modèle À propos';
    $templates['page-templates/template-services.php'] = 'Ivoire Sablage - Modèle Services';
    $templates['page-templates/template-portfolio.php'] = 'Ivoire Sablage - Modèle Réalisations';
    $templates['page-templates/template-quote.php'] = 'Ivoire Sablage - Modèle Demander un Devis';
    $templates['page-templates/template-contact.php'] = 'Ivoire Sablage - Modèle Contact';
    return $templates;
}
add_filter( 'theme_page_templates', 'is_add_elementor_page_templates', 10, 3 );


/**
 * Add SEO Meta Tags in Header dynamically (such as Meta Keywords, Meta Description)
 */
function is_seo_meta_tags() {
    if ( is_front_page() || is_home() ) {
        $description = "IVOIRE SABLAGE, entreprise ivoirienne spécialisée dans le sablage industriel à Abidjan, décapage de surfaces, peinture industrielle et traitement anticorrosion en Côte d'Ivoire.";
        $keywords = "sablage industriel Côte d'Ivoire, sablage Abidjan, décapage industriel, peinture industrielle, traitement anticorrosion, préparation de surface, structures métalliques, maintenance industrielle";
    } elseif ( is_page() ) {
        global $post;
        $description = wp_strip_all_tags( wp_trim_words( $post->post_content, 25 ) );
        if ( empty( $description ) ) {
            $description = get_the_title() . " - Prestations techniques de sablage, décapage et peinture industrielle par Ivoire Sablage en Côte d'Ivoire.";
        }
        $keywords = "sablage, décapage, peinture industrielle, traitement de surface, protection anticorrosion, Côte d'Ivoire, " . get_the_title();
    } else {
        $description = "IVOIRE SABLAGE - Spécialiste du traitement de surface, sablage et peinture industrielle en Côte d'Ivoire.";
        $keywords = "sablage, décapage, peinture industrielle, Côte d'Ivoire, traitement de surfaces";
    }

    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta name="keywords" content="' . esc_attr( $keywords ) . '">' . "\n";

    // Open Graph SEO tags
    echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( canonical_url() ) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";

    $logo_id = get_theme_mod( 'custom_logo' );
    if ( $logo_id ) {
        $logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
        if ( $logo_src ) {
            echo '<meta property="og:image" content="' . esc_url( $logo_src[0] ) . '">' . "\n";
        }
    }
}
add_action( 'wp_head', 'is_seo_meta_tags', 1 );


/**
 * Helper to retrieve canonical url
 */
function canonical_url() {
    global $wp;
    return home_url( $wp->request );
}
