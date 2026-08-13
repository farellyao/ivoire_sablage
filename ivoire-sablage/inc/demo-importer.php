<?php
/**
 * Programmatic theme activation hook to automatically create pages, menus, options, and demo content.
 */

function ivoire_sablage_init_theme_content() {
    // Check if initialization has already run to prevent duplicate content
    if ( get_option( 'is_theme_initialized' ) ) {
        return;
    }

    // Define all 13 required pages
    $pages_definition = array(
        'accueil' => array(
            'title'    => 'Accueil',
            'template' => 'page-templates/template-home.php',
            'content'  => 'Page d\'accueil d\'Ivoire Sablage.'
        ),
        'about' => array(
            'title'    => 'À propos',
            'template' => 'page-templates/template-about.php',
            'content'  => 'En savoir plus sur l\'expertise d\'Ivoire Sablage.'
        ),
        'services' => array(
            'title'    => 'Nos services',
            'template' => 'page-templates/template-services.php',
            'content'  => 'Nos prestations de sablage, décapage et peinture industrielle.'
        ),
        'srv_sablage' => array(
            'title'    => 'Service — Sablage industriel',
            'template' => 'page-templates/template-service-sablage.php',
            'content'  => 'Détails de notre service de sablage industriel.'
        ),
        'srv_decapage' => array(
            'title'    => 'Service — Décapage',
            'template' => 'page-templates/template-service-decapage.php',
            'content'  => 'Détails de notre service de décapage professionnel.'
        ),
        'srv_peinture' => array(
            'title'    => 'Service — Peinture industrielle',
            'template' => 'page-templates/template-service-peinture.php',
            'content'  => 'Détails de notre service de peinture industrielle.'
        ),
        'srv_anticorrosion' => array(
            'title'    => 'Service — Traitement anticorrosion',
            'template' => 'page-templates/template-service-anticorrosion.php',
            'content'  => 'Détails de notre service de traitement anticorrosion.'
        ),
        'srv_structures' => array(
            'title'    => 'Service — Traitement des structures métalliques',
            'template' => 'page-templates/template-service-structures.php',
            'content'  => 'Détails de notre service de traitement des structures métalliques.'
        ),
        'projects' => array(
            'title'    => 'Nos réalisations',
            'template' => 'page-templates/template-portfolio.php',
            'content'  => 'Découvrez notre galerie de chantiers.'
        ),
        'sectors' => array(
            'title'    => 'Nos secteurs d\'activité',
            'template' => 'page-templates/template-sectors.php',
            'content'  => 'Nos domaines d\'intervention technique.'
        ),
        'devis' => array(
            'title'    => 'Demander un devis',
            'template' => 'page-templates/template-quote.php',
            'content'  => 'Formulaire complet de demande de devis de sablage.'
        ),
        'contact' => array(
            'title'    => 'Contact',
            'template' => 'page-templates/template-contact.php',
            'content'  => 'Formulaire et coordonnées de contact.'
        ),
        'legal' => array(
            'title'    => 'Mentions légales',
            'template' => 'page-templates/template-legal.php',
            'content'  => 'Mentions légales d\'Ivoire Sablage.'
        ),
        'privacy' => array(
            'title'    => 'Politique de confidentialité',
            'template' => 'page-templates/template-privacy.php',
            'content'  => 'Politique de confidentialité d\'Ivoire Sablage.'
        ),
        'terms' => array(
            'title'    => 'Conditions générales',
            'template' => 'page-templates/template-terms.php',
            'content'  => 'Conditions générales d\'utilisation et de services d\'Ivoire Sablage.'
        )
    );

    // Create the pages programmatically
    foreach ( $pages_definition as $key => $data ) {
        // Double check if page already exists by title using get_posts (since get_page_by_title is deprecated since WP 6.2)
        $existing_pages = get_posts( array(
            'post_type'   => 'page',
            'title'       => $data['title'],
            'post_status' => 'any',
            'numberposts' => 1
        ) );
        $existing_page = ! empty( $existing_pages ) ? $existing_pages[0] : null;

        if ( ! $existing_page ) {
            $post_id = wp_insert_post( array(
                'post_title'   => $data['title'],
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page'
            ) );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                // Associate with correct page template file
                update_post_meta( $post_id, '_wp_page_template', $data['template'] );
                // Store the created ID in options for footer links mapping
                update_option( 'is_page_' . $key . '_id', $post_id );

                // If this is the Homepage, set as front page
                if ( $key === 'accueil' ) {
                    update_option( 'show_on_front', 'page' );
                    update_option( 'page_on_front', $post_id );
                }
            }
        } else {
            update_option( 'is_page_' . $key . '_id', $existing_page->ID );
        }
    }

    // CREATE THE MAIN MENU
    $menu_name = 'Menu Principal';
    $menu_exists = wp_get_nav_menu_object( $menu_name );

    if ( ! $menu_exists ) {
        $menu_id = wp_create_nav_menu( $menu_name );

        // Navigation links to add to the menu
        $menu_items = array(
            'accueil'  => 'Accueil',
            'about'    => 'À propos',
            'services' => 'Nos services',
            'projects' => 'Nos réalisations',
            'sectors'  => 'Nos secteurs d\'activité',
            'devis'    => 'Demander un devis',
            'contact'  => 'Contact'
        );

        foreach ( $menu_items as $opt_key => $title ) {
            $page_id = get_option( 'is_page_' . $opt_key . '_id' );
            if ( $page_id ) {
                wp_update_nav_menu_item( $menu_id, 0, array(
                    'menu-item-title'     => $title,
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page_id,
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish'
                ) );
            }
        }

        // Set the menu to the 'Primary' theme location
        $locations = get_theme_mod( 'nav_menu_locations' );
        $locations['menu-1'] = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }

    // Set flag that initialization was done successfully
    update_option( 'is_theme_initialized', 1 );
}
add_action( 'after_switch_theme', 'ivoire_sablage_init_theme_content' );
