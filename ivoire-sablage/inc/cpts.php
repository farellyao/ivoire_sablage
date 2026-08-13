<?php
/**
 * Register Custom Post Types: Services, Réalisations, Témoignages, and Demandes de Devis.
 */

function ivoire_sablage_register_cpts() {
    // 1. SERVICES
    $labels_services = array(
        'name'               => 'Services',
        'singular_name'      => 'Service',
        'menu_name'          => 'Services',
        'all_items'          => 'Tous les Services',
        'add_new'            => 'Ajouter un Service',
        'add_new_item'       => 'Ajouter un nouveau Service',
        'edit_item'          => 'Modifier le Service',
        'new_item'           => 'Nouveau Service',
        'view_item'          => 'Voir le Service',
        'search_items'       => 'Rechercher des Services',
        'not_found'          => 'Aucun service trouvé',
    );
    register_post_type( 'is_service', array(
        'labels'             => $labels_services,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-hammer',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'            => array( 'slug' => 'nos-services-prestation' ),
    ) );

    // 2. RÉALISATIONS (PORTFOLIO)
    $labels_realisations = array(
        'name'               => 'Réalisations',
        'singular_name'      => 'Réalisation',
        'menu_name'          => 'Réalisations',
        'all_items'          => 'Toutes les Réalisations',
        'add_new'            => 'Ajouter une Réalisation',
        'add_new_item'       => 'Ajouter une nouvelle Réalisation',
        'edit_item'          => 'Modifier la Réalisation',
        'search_items'       => 'Rechercher des Réalisations',
        'not_found'          => 'Aucune réalisation trouvée',
    );
    register_post_type( 'is_realisation', array(
        'labels'             => $labels_realisations,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'            => array( 'slug' => 'nos-realisations-projets' ),
    ) );

    // 3. TÉMOIGNAGES (TESTIMONIALS)
    $labels_temoignages = array(
        'name'               => 'Témoignages',
        'singular_name'      => 'Témoignage',
        'menu_name'          => 'Témoignages',
        'all_items'          => 'Tous les Témoignages',
        'add_new'            => 'Ajouter un Témoignage',
        'add_new_item'       => 'Ajouter un nouveau Témoignage',
        'edit_item'          => 'Modifier le Témoignage',
    );
    register_post_type( 'is_temoignage', array(
        'labels'             => $labels_temoignages,
        'public'             => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-testimonial',
        'supports'           => array( 'title', 'editor', 'thumbnail' ), // Thumbnail serves as author photo
    ) );

    // 4. DEMANDES DE DEVIS (QUOTE REQUESTS)
    $labels_devis = array(
        'name'               => 'Demandes de Devis',
        'singular_name'      => 'Demande de Devis',
        'menu_name'          => 'Demandes de Devis',
        'all_items'          => 'Toutes les Demandes',
        'view_item'          => 'Voir la Demande',
        'search_items'       => 'Rechercher des Demandes',
        'not_found'          => 'Aucune demande trouvée',
    );
    register_post_type( 'is_devis', array(
        'labels'             => $labels_devis,
        'public'             => false,
        'show_ui'            => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-clipboard',
        'supports'           => array( 'title' ), // Only title, other information stored in metaboxes
    ) );
}
add_action( 'init', 'ivoire_sablage_register_cpts' );


/**
 * Register Custom Taxonomies for Realisations
 */
function ivoire_sablage_register_taxonomies() {
    $labels = array(
        'name'              => 'Catégories Réalisation',
        'singular_name'     => 'Catégorie Réalisation',
        'search_items'      => 'Rechercher des catégories',
        'all_items'         => 'Toutes les catégories',
        'edit_item'         => 'Modifier la catégorie',
        'update_item'       => 'Mettre à jour la catégorie',
        'add_new_item'      => 'Ajouter une nouvelle catégorie',
    );
    register_taxonomy( 'is_realisation_category', array( 'is_realisation' ), array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'categorie-realisation' ),
    ) );
}
add_action( 'init', 'ivoire_sablage_register_taxonomies' );


/**
 * Add Metaboxes for Demandes de Devis CPT
 */
function is_devis_add_metaboxes() {
    add_meta_box(
        'is_devis_client_info',
        'Informations Client',
        'is_devis_client_info_callback',
        'is_devis',
        'normal',
        'high'
    );
    add_meta_box(
        'is_devis_project_info',
        'Détails du Projet / Prestation',
        'is_devis_project_info_callback',
        'is_devis',
        'normal',
        'high'
    );
    add_meta_box(
        'is_devis_pricing',
        'Génération du Devis & Tarification',
        'is_devis_pricing_callback',
        'is_devis',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'is_devis_add_metaboxes' );

function is_devis_client_info_callback( $post ) {
    wp_nonce_field( 'is_devis_meta_save', 'is_devis_meta_nonce' );

    $prenom_nom = get_post_meta( $post->ID, '_is_devis_prenom_nom', true );
    $entreprise = get_post_meta( $post->ID, '_is_devis_entreprise', true );
    $telephone = get_post_meta( $post->ID, '_is_devis_telephone', true );
    $email = get_post_meta( $post->ID, '_is_devis_email', true );
    $ville = get_post_meta( $post->ID, '_is_devis_ville', true );
    $adresse = get_post_meta( $post->ID, '_is_devis_adresse', true );

    ?>
    <table class="form-table">
        <tr>
            <th><label for="is_devis_prenom_nom">Nom et Prénom</label></th>
            <td><input type="text" id="is_devis_prenom_nom" name="is_devis_prenom_nom" value="<?php echo esc_attr( $prenom_nom ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_entreprise">Entreprise</label></th>
            <td><input type="text" id="is_devis_entreprise" name="is_devis_entreprise" value="<?php echo esc_attr( $entreprise ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_telephone">Téléphone</label></th>
            <td><input type="text" id="is_devis_telephone" name="is_devis_telephone" value="<?php echo esc_attr( $telephone ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_email">Adresse E-mail</label></th>
            <td><input type="email" id="is_devis_email" name="is_devis_email" value="<?php echo esc_attr( $email ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_ville">Ville</label></th>
            <td><input type="text" id="is_devis_ville" name="is_devis_ville" value="<?php echo esc_attr( $ville ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_adresse">Adresse</label></th>
            <td><input type="text" id="is_devis_adresse" name="is_devis_adresse" value="<?php echo esc_attr( $adresse ); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

function is_devis_project_info_callback( $post ) {
    $prestation = get_post_meta( $post->ID, '_is_devis_prestation', true );
    $description = get_post_meta( $post->ID, '_is_devis_description', true );
    $surface_type = get_post_meta( $post->ID, '_is_devis_surface_type', true );
    $surface_approx = get_post_meta( $post->ID, '_is_devis_surface_approx', true );
    $quantite = get_post_meta( $post->ID, '_is_devis_quantite', true );
    $localisation = get_post_meta( $post->ID, '_is_devis_localisation', true );
    $date_souhaitee = get_post_meta( $post->ID, '_is_devis_date_souhaitee', true );
    $urgence = get_post_meta( $post->ID, '_is_devis_urgence', true );
    $pieces_jointes = get_post_meta( $post->ID, '_is_devis_pieces_jointes', true ); // Will be stored as array of file URLs / IDs
    $status = get_post_meta( $post->ID, '_is_devis_status', true );
    if ( ! $status ) { $status = 'Nouvelle demande'; }

    ?>
    <table class="form-table">
        <tr>
            <th><label for="is_devis_status">Statut de la demande</label></th>
            <td>
                <select id="is_devis_status" name="is_devis_status" style="font-weight: bold; padding: 5px 10px; border-color: var(--color-primary);">
                    <option value="Nouvelle demande" <?php selected( $status, 'Nouvelle demande' ); ?>>Nouvelle demande</option>
                    <option value="En étude" <?php selected( $status, 'En étude' ); ?>>En étude</option>
                    <option value="Devis envoyé" <?php selected( $status, 'Devis envoyé' ); ?>>Devis envoyé</option>
                    <option value="Accepté" <?php selected( $status, 'Accepté' ); ?>>Accepté</option>
                    <option value="Refusé" <?php selected( $status, 'Refusé' ); ?>>Refusé</option>
                    <option value="Terminé" <?php selected( $status, 'Terminé' ); ?>>Terminé</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="is_devis_prestation">Type de prestation</label></th>
            <td><input type="text" id="is_devis_prestation" name="is_devis_prestation" value="<?php echo esc_attr( $prestation ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_description">Description du projet</label></th>
            <td><textarea id="is_devis_description" name="is_devis_description" rows="5" class="large-text"><?php echo esc_textarea( $description ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="is_devis_surface_type">Type de surface</label></th>
            <td><input type="text" id="is_devis_surface_type" name="is_devis_surface_type" value="<?php echo esc_attr( $surface_type ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_surface_approx">Surface approximative (m²)</label></th>
            <td><input type="text" id="is_devis_surface_approx" name="is_devis_surface_approx" value="<?php echo esc_attr( $surface_approx ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_quantite">Quantité</label></th>
            <td><input type="text" id="is_devis_quantite" name="is_devis_quantite" value="<?php echo esc_attr( $quantite ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_localisation">Localisation du chantier</label></th>
            <td><input type="text" id="is_devis_localisation" name="is_devis_localisation" value="<?php echo esc_attr( $localisation ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_date_souhaitee">Date souhaitée d'intervention</label></th>
            <td><input type="date" id="is_devis_date_souhaitee" name="is_devis_date_souhaitee" value="<?php echo esc_attr( $date_souhaitee ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_urgence">Niveau d'urgence</label></th>
            <td><input type="text" id="is_devis_urgence" name="is_devis_urgence" value="<?php echo esc_attr( $urgence ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th>Pièces jointes</th>
            <td>
                <?php
                if ( ! empty( $pieces_jointes ) && is_array( $pieces_jointes ) ) {
                    echo '<ul style="margin: 0; padding-left: 20px; list-style-type: square;">';
                    foreach ( $pieces_jointes as $file ) {
                        $filename = basename( $file );
                        echo '<li><a href="' . esc_url( $file ) . '" target="_blank">' . esc_html( $filename ) . '</a></li>';
                    }
                    echo '</ul>';
                } else if ( ! empty( $pieces_jointes ) && is_string( $pieces_jointes ) ) {
                    echo '<a href="' . esc_url( $pieces_jointes ) . '" target="_blank">' . esc_html( basename( $pieces_jointes ) ) . '</a>';
                } else {
                    echo 'Aucune pièce jointe transmise.';
                }
                ?>
            </td>
        </tr>
    </table>
    <?php
}

function is_devis_pricing_callback( $post ) {
    $num_devis = get_post_meta( $post->ID, '_is_devis_num', true );
    if ( ! $num_devis ) {
        $num_devis = 'DEV-' . date('Y') . '-' . sprintf('%04d', $post->ID);
    }

    $tva_rate = get_post_meta( $post->ID, '_is_devis_tva_rate', true );
    if ( $tva_rate === '' ) { $tva_rate = '18'; } // Standard Côte d'Ivoire VAT

    $items = get_post_meta( $post->ID, '_is_devis_items', true );
    if ( ! is_array( $items ) ) {
        $items = array(
            array( 'description' => '', 'quantite' => 1, 'prix_unitaire' => 0 )
        );
    }

    ?>
    <p>Saisissez les informations financières ci-dessous. Le calcul des totaux et la génération du PDF seront effectués en fonction de ces lignes.</p>
    <table class="form-table">
        <tr>
            <th><label for="is_devis_num">Numéro de Devis</label></th>
            <td><input type="text" id="is_devis_num" name="is_devis_num" value="<?php echo esc_attr( $num_devis ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="is_devis_tva_rate">Taux de TVA (%)</label></th>
            <td><input type="number" id="is_devis_tva_rate" name="is_devis_tva_rate" value="<?php echo esc_attr( $tva_rate ); ?>" class="small-text"> % (Laisser vide ou à 0 si non applicable)</td>
        </tr>
    </table>

    <hr>

    <h4>Lignes du Devis</h4>
    <table class="widefat striped" id="devis-items-table" style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th style="width: 50%;">Description / Prestation</th>
                <th>Quantité</th>
                <th>Prix Unitaire (FCFA)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $items as $index => $item ) : ?>
                <tr>
                    <td><input type="text" name="is_devis_items[<?php echo $index; ?>][description]" value="<?php echo esc_attr( $item['description'] ); ?>" style="width: 100%;"></td>
                    <td><input type="number" step="any" name="is_devis_items[<?php echo $index; ?>][quantite]" value="<?php echo esc_attr( $item['quantite'] ); ?>" class="small-text" style="width: 80px;"></td>
                    <td><input type="number" step="any" name="is_devis_items[<?php echo $index; ?>][prix_unitaire]" value="<?php echo esc_attr( $item['prix_unitaire'] ); ?>" class="regular-text" style="width: 150px;"> FCFA</td>
                    <td><button type="button" class="button remove-devis-row">Supprimer</button></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button type="button" class="button button-secondary" id="add-devis-row">Ajouter une ligne</button>

    <div style="margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px;">
        <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=is_generate_pdf&id=' . $post->ID ) ); ?>" class="button button-primary button-large" target="_blank">📥 Générer le PDF du Devis</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('devis-items-table').getElementsByTagName('tbody')[0];
            const addButton = document.getElementById('add-devis-row');

            if (addButton) {
                addButton.addEventListener('click', function() {
                    const rowCount = table.rows.length;
                    const row = table.insertRow(rowCount);
                    row.innerHTML = `
                        <td><input type="text" name="is_devis_items[${rowCount}][description]" value="" style="width: 100%;"></td>
                        <td><input type="number" step="any" name="is_devis_items[${rowCount}][quantite]" value="1" class="small-text" style="width: 80px;"></td>
                        <td><input type="number" step="any" name="is_devis_items[${rowCount}][prix_unitaire]" value="0" class="regular-text" style="width: 150px;"> FCFA</td>
                        <td><button type="button" class="button remove-devis-row">Supprimer</button></td>
                    `;
                    attachRemoveEvent(row.querySelector('.remove-devis-row'));
                });
            }

            function attachRemoveEvent(button) {
                if (button) {
                    button.addEventListener('click', function() {
                        if (table.rows.length > 1) {
                            button.closest('tr').remove();
                            reindexRows();
                        } else {
                            alert('Le devis doit comporter au moins une ligne.');
                        }
                    });
                }
            }

            function reindexRows() {
                Array.from(table.rows).forEach((row, rowIndex) => {
                    row.querySelectorAll('input').forEach(input => {
                        const nameAttr = input.getAttribute('name');
                        if (nameAttr) {
                            const newName = nameAttr.replace(/is_devis_items\[\d+\]/, `is_devis_items[${rowIndex}]`);
                            input.setAttribute('name', newName);
                        }
                    });
                });
            }

            Array.from(document.querySelectorAll('.remove-devis-row')).forEach(btn => attachRemoveEvent(btn));
        });
    </script>
    <?php
}


/**
 * Save Demandes de Devis CPT metadata
 */
function is_devis_save_meta( $post_id ) {
    if ( ! isset( $_POST['is_devis_meta_nonce'] ) || ! wp_verify_nonce( $_POST['is_devis_meta_nonce'], 'is_devis_meta_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save Client Info
    $fields = array(
        'is_devis_prenom_nom' => '_is_devis_prenom_nom',
        'is_devis_entreprise' => '_is_devis_entreprise',
        'is_devis_telephone'  => '_is_devis_telephone',
        'is_devis_email'      => '_is_devis_email',
        'is_devis_ville'      => '_is_devis_ville',
        'is_devis_adresse'    => '_is_devis_adresse',
        'is_devis_prestation' => '_is_devis_prestation',
        'is_devis_description'=> '_is_devis_description',
        'is_devis_surface_type'=> '_is_devis_surface_type',
        'is_devis_surface_approx'=> '_is_devis_surface_approx',
        'is_devis_quantite'   => '_is_devis_quantite',
        'is_devis_localisation'=> '_is_devis_localisation',
        'is_devis_date_souhaitee'=> '_is_devis_date_souhaitee',
        'is_devis_urgence'    => '_is_devis_urgence',
        'is_devis_status'     => '_is_devis_status',
        'is_devis_num'        => '_is_devis_num',
        'is_devis_tva_rate'   => '_is_devis_tva_rate',
    );

    foreach ( $fields as $post_key => $meta_key ) {
        if ( isset( $_POST[ $post_key ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( $_POST[ $post_key ] ) );
        }
    }

    // Save items grid
    if ( isset( $_POST['is_devis_items'] ) && is_array( $_POST['is_devis_items'] ) ) {
        $sanitized_items = array();
        foreach ( $_POST['is_devis_items'] as $item ) {
            $sanitized_items[] = array(
                'description'   => sanitize_text_field( $item['description'] ),
                'quantite'      => floatval( $item['quantite'] ),
                'prix_unitaire' => floatval( $item['prix_unitaire'] ),
            );
        }
        update_post_meta( $post_id, '_is_devis_items', $sanitized_items );
    }
}
add_action( 'save_post', 'is_devis_save_meta' );


/**
 * Add custom columns to Demandes de Devis admin listing
 */
function is_devis_edit_columns( $columns ) {
    $columns = array(
        'cb'            => '<input type="checkbox" />',
        'num_devis'     => 'Numéro Devis',
        'date_demande'  => 'Date',
        'client'        => 'Client / Entreprise',
        'service'       => 'Service demandé',
        'status'        => 'Statut',
        'generate_pdf'  => 'Actions'
    );
    return $columns;
}
add_filter( 'manage_is_devis_posts_columns', 'is_devis_edit_columns' );

function is_devis_custom_columns( $column, $post_id ) {
    switch ( $column ) {
        case 'num_devis':
            $num = get_post_meta( $post_id, '_is_devis_num', true );
            echo esc_html( $num ? $num : 'DEV-' . date('Y') . '-' . sprintf('%04d', $post_id) );
            break;
        case 'date_demande':
            echo esc_html( get_the_date( 'd/m/Y H:i', $post_id ) );
            break;
        case 'client':
            $nom = get_post_meta( $post_id, '_is_devis_prenom_nom', true );
            $ent = get_post_meta( $post_id, '_is_devis_entreprise', true );
            $tel = get_post_meta( $post_id, '_is_devis_telephone', true );
            echo '<strong>' . esc_html( $nom ) . '</strong>';
            if ( $ent ) { echo '<br>' . esc_html( $ent ); }
            if ( $tel ) { echo '<br><small>' . esc_html( $tel ) . '</small>'; }
            break;
        case 'service':
            echo esc_html( get_post_meta( $post_id, '_is_devis_prestation', true ) );
            break;
        case 'status':
            $status = get_post_meta( $post_id, '_is_devis_status', true );
            if ( ! $status ) { $status = 'Nouvelle demande'; }
            $color = '#333';
            switch ( $status ) {
                case 'Nouvelle demande': $color = '#d63638'; break;
                case 'En étude': $color = '#dba617'; break;
                case 'Devis envoyé': $color = '#2271b1'; break;
                case 'Accepté': $color = '#00a32a'; break;
                case 'Refusé': $color = '#4b5563'; break;
                case 'Terminé': $color = '#111827'; break;
            }
            echo '<span style="background:' . $color . '; color:#fff; padding:3px 8px; border-radius:3px; font-weight:bold; font-size:11px;">' . esc_html( $status ) . '</span>';
            break;
        case 'generate_pdf':
            echo '<a href="' . esc_url( admin_url( 'admin-post.php?action=is_generate_pdf&id=' . $post_id ) ) . '" class="button button-small" target="_blank" style="margin-right:5px;">PDF</a>';
            echo '<a href="' . esc_url( get_edit_post_link( $post_id ) ) . '" class="button button-small button-primary">Éditer</a>';
            break;
    }
}
add_action( 'manage_is_devis_posts_custom_column', 'is_devis_custom_columns', 10, 2 );


/**
 * Create Options / Customizer general setting parameters inside WordPress admin.
 */
function ivoire_sablage_add_customizer_settings( $wp_customize ) {
    // Section Coordonnées
    $wp_customize->add_section( 'ivoire_sablage_contact_section', array(
        'title'    => 'Coordonnées & Infos Entreprise',
        'priority' => 30,
    ) );

    // Téléphone
    $wp_customize->add_setting( 'is_phone', array( 'default' => '+225 01 03 86 39 20' ) );
    $wp_customize->add_control( 'is_phone', array(
        'label'    => 'Téléphone de l\'entreprise',
        'section'  => 'ivoire_sablage_contact_section',
        'type'     => 'text',
    ) );

    // WhatsApp
    $wp_customize->add_setting( 'is_whatsapp', array( 'default' => '+225 01 03 86 39 20' ) );
    $wp_customize->add_control( 'is_whatsapp', array(
        'label'    => 'WhatsApp Direct (+225...)',
        'section'  => 'ivoire_sablage_contact_section',
        'type'     => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'is_email', array( 'default' => 'ivoiresablage@gmail.com' ) );
    $wp_customize->add_control( 'is_email', array(
        'label'    => 'E-mail de contact',
        'section'  => 'ivoire_sablage_contact_section',
        'type'     => 'email',
    ) );

    // Adresse
    $wp_customize->add_setting( 'is_address', array( 'default' => 'Zone Industrielle, Yopougon, Abidjan, Côte d\'Ivoire' ) );
    $wp_customize->add_control( 'is_address', array(
        'label'    => 'Adresse physique',
        'section'  => 'ivoire_sablage_contact_section',
        'type'     => 'text',
    ) );

    // Google Map Iframe
    $wp_customize->add_setting( 'is_gmaps_iframe', array( 'default' => '' ) );
    $wp_customize->add_control( 'is_gmaps_iframe', array(
        'label'       => 'Iframe Google Maps (Intégrer)',
        'description' => 'Saisissez le code d\'intégration Google Maps (la balise <iframe>)',
        'section'     => 'ivoire_sablage_contact_section',
        'type'        => 'textarea',
    ) );
}
add_action( 'customize_register', 'ivoire_sablage_add_customizer_settings' );
