<?php
/**
 * AJAX Form Submission handlers for Quote requests and Contact page messages.
 * Saves entries to the database and dispatches styled confirmation emails.
 */

// 1. DYNAMIC QUOTE REQUEST HANDLER
function is_ajax_submit_quote_request() {
    // Nonce verification for security
    if ( ! isset( $_POST['is_quote_nonce'] ) || ! wp_verify_nonce( $_POST['is_quote_nonce'], 'is_submit_quote_nonce' ) ) {
        wp_send_json_error( 'Vérification de sécurité échouée.' );
    }

    // Sanitize input fields
    $client_nom = sanitize_text_field( $_POST['client_nom'] );
    $client_entreprise = sanitize_text_field( $_POST['client_entreprise'] );
    $client_telephone = sanitize_text_field( $_POST['client_telephone'] );
    $client_email = sanitize_email( $_POST['client_email'] );
    $client_ville = sanitize_text_field( $_POST['client_ville'] );
    $client_adresse = sanitize_text_field( $_POST['client_adresse'] );

    $proj_prestation = sanitize_text_field( $_POST['proj_prestation'] );
    $proj_surface_type = sanitize_text_field( $_POST['proj_surface_type'] );
    $proj_surface_approx = sanitize_text_field( $_POST['proj_surface_approx'] );
    $proj_quantite = sanitize_text_field( $_POST['proj_quantite'] );
    $proj_localisation = sanitize_text_field( $_POST['proj_localisation'] );
    $proj_date_interv = sanitize_text_field( $_POST['proj_date_interv'] );
    $proj_urgence = sanitize_text_field( $_POST['proj_urgence'] );
    $proj_description = sanitize_textarea_field( $_POST['proj_description'] );

    if ( empty( $client_nom ) || empty( $client_telephone ) || empty( $client_email ) || empty( $proj_prestation ) || empty( $proj_description ) ) {
        wp_send_json_error( 'Veuillez renseigner tous les champs obligatoires (*).' );
    }

    // Handle multiple file uploads
    $uploaded_files = array();
    if ( ! empty( $_FILES['proj_files']['name'][0] ) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $files = $_FILES['proj_files'];
        foreach ( $files['name'] as $key => $value ) {
            if ( $files['name'][$key] ) {
                $file = array(
                    'name'     => $files['name'][$key],
                    'type'     => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'error'    => $files['error'][$key],
                    'size'     => $files['size'][$key]
                );

                // Enforce mime types: JPG, PNG, PDF, DOCX
                $allowed_mimes = array( 'image/jpeg', 'image/png', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' );
                if ( ! in_array( $file['type'], $allowed_mimes ) ) {
                    wp_send_json_error( 'Format de fichier non autorisé. Formats acceptés : JPG, PNG, PDF, DOCX' );
                }

                // Enforce max size : 5MB
                if ( $file['size'] > 5 * 1024 * 1024 ) {
                    wp_send_json_error( 'La taille de chaque fichier ne doit pas dépasser 5 Mo.' );
                }

                $_FILES['upload_file'] = $file;
                $attachment_id = media_handle_upload( 'upload_file', 0 );

                if ( ! is_wp_error( $attachment_id ) ) {
                    $uploaded_files[] = wp_get_attachment_url( $attachment_id );
                } else {
                    wp_send_json_error( 'Erreur lors du téléchargement d\'un fichier : ' . $attachment_id->get_error_message() );
                }
            }
        }
    }

    // Create custom post type is_devis to store request in the DB
    $devis_title = $proj_prestation . ' - ' . $client_nom . ' (' . ( $client_entreprise ? $client_entreprise : 'Particulier' ) . ')';
    $post_data = array(
        'post_title'   => $devis_title,
        'post_type'    => 'is_devis',
        'post_status'  => 'publish'
    );
    $post_id = wp_insert_post( $post_data );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( 'Une erreur est survenue lors de l\'enregistrement en base de données.' );
    }

    // Generate unique quote number
    $num_devis = 'DEV-' . date('Y') . '-' . sprintf('%04d', $post_id);

    // Save metadata
    update_post_meta( $post_id, '_is_devis_num', $num_devis );
    update_post_meta( $post_id, '_is_devis_prenom_nom', $client_nom );
    update_post_meta( $post_id, '_is_devis_entreprise', $client_entreprise );
    update_post_meta( $post_id, '_is_devis_telephone', $client_telephone );
    update_post_meta( $post_id, '_is_devis_email', $client_email );
    update_post_meta( $post_id, '_is_devis_ville', $client_ville );
    update_post_meta( $post_id, '_is_devis_adresse', $client_adresse );

    update_post_meta( $post_id, '_is_devis_prestation', $proj_prestation );
    update_post_meta( $post_id, '_is_devis_surface_type', $proj_surface_type );
    update_post_meta( $post_id, '_is_devis_surface_approx', $proj_surface_approx );
    update_post_meta( $post_id, '_is_devis_quantite', $proj_quantite );
    update_post_meta( $post_id, '_is_devis_localisation', $proj_localisation );
    update_post_meta( $post_id, '_is_devis_date_souhaitee', $proj_date_interv );
    update_post_meta( $post_id, '_is_devis_urgence', $proj_urgence );
    update_post_meta( $post_id, '_is_devis_description', $proj_description );
    update_post_meta( $post_id, '_is_devis_status', 'Nouvelle demande' );
    update_post_meta( $post_id, '_is_devis_tva_rate', '18' ); // Standard VAT

    if ( ! empty( $uploaded_files ) ) {
        update_post_meta( $post_id, '_is_devis_pieces_jointes', $uploaded_files );
    }

    // Set default empty lines for invoice items
    $default_items = array(
        array( 'description' => $proj_prestation . ' (' . $proj_surface_approx . ' m²)', 'quantite' => 1, 'prix_unitaire' => 0 )
    );
    update_post_meta( $post_id, '_is_devis_items', $default_items );

    // --- DISPATCH EMAIL NOTIFICATIONS ---
    $admin_email = get_theme_mod( 'is_email', 'ivoiresablage@gmail.com' );
    $subject_admin = '⚠️ Nouvelle demande de devis : ' . $num_devis;

    $headers[] = 'Content-Type: text/html; charset=UTF-8';

    $body_admin = '
    <div style="font-family: Arial, sans-serif; line-height: 1.6; color: #111827; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <div style="background-color: #024b90; padding: 25px; text-align: center; color: #ffffff;">
            <h2 style="margin: 0; text-transform: uppercase; font-size: 20px;">Nouvelle Demande de Devis</h2>
            <p style="margin: 5px 0 0; font-size: 14px; color: #e5e7eb;">Référence : ' . $num_devis . '</p>
        </div>
        <div style="padding: 30px;">
            <h3 style="color: #024b90; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px; margin-top: 0;">👤 Informations Client</h3>
            <p><strong>Nom et Prénom :</strong> ' . $client_nom . '<br>
            <strong>Entreprise :</strong> ' . ( $client_entreprise ? $client_entreprise : 'Particulier' ) . '<br>
            <strong>Téléphone :</strong> ' . $client_telephone . '<br>
            <strong>E-mail :</strong> ' . $client_email . '<br>
            <strong>Ville & Adresse :</strong> ' . $client_adresse . ' ' . $client_ville . '</p>

            <h3 style="color: #024b90; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px;">⚙️ Spécifications Techniques</h3>
            <p><strong>Prestation demandée :</strong> ' . $proj_prestation . '<br>
            <strong>Type de surface :</strong> ' . ( $proj_surface_type ? $proj_surface_type : 'Non spécifié' ) . '<br>
            <strong>Surface approximative :</strong> ' . ( $proj_surface_approx ? $proj_surface_approx . ' m²' : 'Non spécifié' ) . '<br>
            <strong>Date d\'intervention souhaitée :</strong> ' . ( $proj_date_interv ? date('d/m/Y', strtotime($proj_date_interv)) : 'À convenir' ) . '<br>
            <strong>Niveau d\'urgence :</strong> <span style="font-weight: bold; color: ' . ( $proj_urgence === 'Urgent' ? '#d63638' : '#dba617' ) . ';">' . $proj_urgence . '</span></p>

            <p><strong>Description détaillée du projet :</strong><br>' . nl2br($proj_description) . '</p>

            <div style="margin-top: 30px; text-align: center;">
                <a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '" style="background-color: #024b90; color: #ffffff; text-decoration: none; padding: 12px 25px; border-radius: 4px; font-weight: bold; font-size: 14px;">GÉRER DANS LE TABLEAU DE BORD</a>
            </div>
        </div>
    </div>';

    // Dispatch to admin
    wp_mail( $admin_email, $subject_admin, $body_admin, $headers );

    // Send confirmation to client
    $subject_client = 'Confirmation de réception de votre demande de devis — IVOIRE SABLAGE';
    $body_client = '
    <div style="font-family: Arial, sans-serif; line-height: 1.6; color: #111827; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <div style="background-color: #024b90; padding: 25px; text-align: center; color: #ffffff;">
            <h2 style="margin: 0; text-transform: uppercase; font-size: 20px;">IVOIRE SABLAGE</h2>
            <p style="margin: 5px 0 0; font-size: 14px; color: #e5e7eb;">Demande de devis enregistrée avec succès</p>
        </div>
        <div style="padding: 30px;">
            <p>Bonjour <strong>' . $client_nom . '</strong>,</p>
            <p>Nous vous remercions de l\'intérêt que vous portez à <strong>IVOIRE SABLAGE</strong> pour la réalisation de vos travaux.</p>
            <p>Votre demande a été enregistrée avec la référence unique : <strong>' . $num_devis . '</strong>. Notre équipe technique étudie actuellement vos plans et spécifications afin de vous formuler une offre tarifaire sur mesure.</p>

            <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; padding: 20px; border-radius: 6px; margin: 25px 0;">
                <h4 style="margin-top: 0; color: #024b90; text-transform: uppercase;">Récapitulatif de votre demande :</h4>
                <p style="margin-bottom: 0;"><strong>Prestation :</strong> ' . $proj_prestation . '<br>
                <strong>Localisation :</strong> ' . $proj_localisation . '<br>
                <strong>Date souhaitée :</strong> ' . ( $proj_date_interv ? date('d/m/Y', strtotime($proj_date_interv)) : 'À convenir' ) . '<br>
                <strong>Statut de traitement :</strong> En cours d\'étude technique</p>
            </div>

            <p>Un conseiller technique prendra contact avec vous par téléphone ou e-mail sous 48 heures pour finaliser votre devis ou organiser une visite gratuite sur site.</p>
            <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 25px 0;">
            <p style="font-size: 13px; color: #6b7280; text-align: center;">IVOIRE SABLAGE S.A.R.L — Yopougon Zone Industrielle, Abidjan, Côte d\'Ivoire<br>Téléphone : +225 01 03 86 39 20 | E-mail : ivoiresablage@gmail.com</p>
        </div>
    </div>';

    wp_mail( $client_email, $subject_client, $body_client, $headers );

    wp_send_json_success();
}
add_action( 'wp_ajax_is_submit_quote_request', 'is_ajax_submit_quote_request' );
add_action( 'wp_ajax_nopriv_is_submit_quote_request', 'is_ajax_submit_quote_request' );


// 2. CONTACT PAGE MESSAGE HANDLER
function is_ajax_submit_contact_form() {
    if ( ! isset( $_POST['is_contact_nonce'] ) || ! wp_verify_nonce( $_POST['is_contact_nonce'], 'is_contact_form_nonce' ) ) {
        wp_send_json_error( 'Vérification de sécurité échouée.' );
    }

    $nom = sanitize_text_field( $_POST['contact_nom'] );
    $email = sanitize_email( $_POST['contact_email'] );
    $phone = sanitize_text_field( $_POST['contact_phone'] );
    $sujet = sanitize_text_field( $_POST['contact_sujet'] );
    $message = sanitize_textarea_field( $_POST['contact_message'] );

    if ( empty( $nom ) || empty( $email ) || empty( $sujet ) || empty( $message ) ) {
        wp_send_json_error( 'Veuillez renseigner tous les champs obligatoires (*).' );
    }

    $admin_email = get_theme_mod( 'is_email', 'ivoiresablage@gmail.com' );
    $subject_admin = '✉️ Nouveau message de contact : ' . $sujet;

    $headers[] = 'Content-Type: text/html; charset=UTF-8';

    $body_admin = '
    <div style="font-family: Arial, sans-serif; line-height: 1.6; color: #111827; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
        <div style="background-color: #024b90; padding: 25px; text-align: center; color: #ffffff;">
            <h2 style="margin: 0; text-transform: uppercase; font-size: 20px;">Nouveau Message de Contact</h2>
        </div>
        <div style="padding: 30px;">
            <p><strong>Nom de l\'expéditeur :</strong> ' . $nom . '<br>
            <strong>E-mail :</strong> ' . $email . '<br>
            <strong>Téléphone :</strong> ' . ( $phone ? $phone : 'Non renseigné' ) . '<br>
            <strong>Sujet :</strong> ' . $sujet . '</p>
            <p><strong>Message :</strong><br>' . nl2br($message) . '</p>
        </div>
    </div>';

    $sent = wp_mail( $admin_email, $subject_admin, $body_admin, $headers );

    if ( $sent ) {
        wp_send_json_success();
    } else {
        wp_send_json_error( 'Une erreur est survenue lors de l\'envoi de l\'e-mail.' );
    }
}
add_action( 'wp_ajax_is_submit_contact_form', 'is_ajax_submit_contact_form' );
add_action( 'wp_ajax_nopriv_is_submit_contact_form', 'is_ajax_submit_contact_form' );
