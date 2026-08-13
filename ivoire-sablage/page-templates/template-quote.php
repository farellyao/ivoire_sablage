<?php
/**
 * Template Name: Demander un Devis
 */

get_header(); ?>

<style>
    .quote-form-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #f3f4f6;
        padding: 40px;
        margin: 40px auto;
        max-width: 900px;
    }
    .quote-form-section-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--color-primary);
        text-transform: uppercase;
        margin-bottom: 25px;
        border-bottom: 2px solid var(--color-light);
        padding-bottom: 10px;
    }
    .form-group-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }
    .form-group label {
        font-weight: 700;
        font-size: 14px;
        color: var(--color-dark);
    }
    .form-group label .required {
        color: #d63638;
    }
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        font-size: 15px;
        transition: var(--transition-fast);
        background-color: #f9fafb;
    }
    .form-control:focus {
        border-color: var(--color-primary);
        background-color: #ffffff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 75, 144, 0.15);
    }
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    /* Notification Alerts */
    .alert-box {
        padding: 15px 20px;
        border-radius: 4px;
        margin-bottom: 30px;
        font-weight: 600;
        display: none;
    }
    .alert-success {
        background-color: #def7ec;
        color: #03543f;
        border: 1px solid #bcf0da;
    }
    .alert-error {
        background-color: #fde8e8;
        color: #9b1c1c;
        border: 1px solid #fbd5d5;
    }

    @media (max-width: 768px) {
        .form-group-grid {
            grid-template-columns: 1fr;
        }
        .quote-form-card {
            padding: 20px;
        }
    }
</style>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Demander un Devis</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Bénéficiez d'une étude technique gratuite sous 48h pour votre projet.</p>
    </div>
</div>

<main class="container">
    <div class="quote-form-card">

        <!-- Success/Error Alert Box -->
        <div id="is-quote-alert" class="alert-box"></div>

        <form id="is-quote-request-form" method="POST" enctype="multipart/form-data">
            <?php wp_nonce_field( 'is_submit_quote_nonce', 'is_quote_nonce' ); ?>

            <!-- SECTION 1: CLIENT INFO -->
            <h3 class="quote-form-section-title">👤 Informations Client</h3>
            <div class="form-group-grid">
                <div class="form-group">
                    <label for="client_nom">Nom et Prénom <span class="required">*</span></label>
                    <input type="text" id="client_nom" name="client_nom" class="form-control" placeholder="Ex: Jean Koffi" required>
                </div>
                <div class="form-group">
                    <label for="client_entreprise">Entreprise</label>
                    <input type="text" id="client_entreprise" name="client_entreprise" class="form-control" placeholder="Ex: S.A.R.L ...">
                </div>
            </div>
            <div class="form-group-grid">
                <div class="form-group">
                    <label for="client_telephone">Téléphone <span class="required">*</span></label>
                    <input type="tel" id="client_telephone" name="client_telephone" class="form-control" placeholder="Ex: +225 0102030405" required>
                </div>
                <div class="form-group">
                    <label for="client_email">Adresse E-mail <span class="required">*</span></label>
                    <input type="email" id="client_email" name="client_email" class="form-control" placeholder="Ex: contact@entreprise.com" required>
                </div>
            </div>
            <div class="form-group-grid">
                <div class="form-group">
                    <label for="client_ville">Ville <span class="required">*</span></label>
                    <input type="text" id="client_ville" name="client_ville" class="form-control" placeholder="Ex: Abidjan" required>
                </div>
                <div class="form-group">
                    <label for="client_adresse">Adresse</label>
                    <input type="text" id="client_adresse" name="client_adresse" class="form-control" placeholder="Ex: Zone Industrielle, Rue 12">
                </div>
            </div>

            <!-- SECTION 2: PROJECT INFO -->
            <h3 class="quote-form-section-title">⚙️ Détails du Projet / Prestations</h3>
            <div class="form-group-grid">
                <div class="form-group">
                    <label for="proj_prestation">Type de Prestation <span class="required">*</span></label>
                    <select id="proj_prestation" name="proj_prestation" class="form-control" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="Sablage Industriel">Sablage Industriel</option>
                        <option value="Décapage">Décapage</option>
                        <option value="Préparation de Surface">Préparation de Surface</option>
                        <option value="Peinture Industrielle">Peinture Industrielle</option>
                        <option value="Traitement Anticorrosion">Traitement Anticorrosion</option>
                        <option value="Structures Métalliques">Structures Métalliques</option>
                        <option value="Entretien & Rénovation">Entretien & Rénovation</option>
                        <option value="Autre prestation">Autre / Prestation Technique</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="proj_surface_type">Type de surface à traiter</label>
                    <input type="text" id="proj_surface_type" name="proj_surface_type" class="form-control" placeholder="Ex: Métal oxydé, Acier galvanisé, Béton...">
                </div>
            </div>

            <div class="form-group-grid">
                <div class="form-group">
                    <label for="proj_surface_approx">Surface Approximative (m²)</label>
                    <input type="text" id="proj_surface_approx" name="proj_surface_approx" class="form-control" placeholder="Ex: 250 m²">
                </div>
                <div class="form-group">
                    <label for="proj_quantite">Quantité / Nombre d'équipements</label>
                    <input type="text" id="proj_quantite" name="proj_quantite" class="form-control" placeholder="Ex: 3 réservoirs">
                </div>
            </div>

            <div class="form-group-grid">
                <div class="form-group">
                    <label for="proj_localisation">Localisation du chantier <span class="required">*</span></label>
                    <input type="text" id="proj_localisation" name="proj_localisation" class="form-control" placeholder="Ex: Yopougon, Abidjan" required>
                </div>
                <div class="form-group">
                    <label for="proj_date_interv">Date souhaitée d'intervention</label>
                    <input type="date" id="proj_date_interv" name="proj_date_interv" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="proj_urgence">Niveau d'urgence <span class="required">*</span></label>
                <select id="proj_urgence" name="proj_urgence" class="form-control" required>
                    <option value="Normal">Normal (Sous 2-3 semaines)</option>
                    <option value="Moyen">Moyen (Sous 1 semaine)</option>
                    <option value="Urgent">Urgent (Prestation immédiate / Arrêt technique d'usine)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="proj_description">Description du projet <span class="required">*</span></label>
                <textarea id="proj_description" name="proj_description" class="form-control" placeholder="Décrivez en détail la nature de vos travaux, l'état actuel de la surface et vos exigences techniques..." required></textarea>
            </div>

            <!-- SECTION 3: ATTACHMENTS -->
            <h3 class="quote-form-section-title">📂 Pièces Jointes</h3>
            <div class="form-group" style="margin-bottom: 30px;">
                <label for="proj_files">Envoyez des plans, photos de la surface ou cahier des charges (Formats autorisés : JPG, PNG, PDF, DOCX - Max 5Mo)</label>
                <input type="file" id="proj_files" name="proj_files[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.docx">
            </div>

            <!-- OPT-IN CHECKBOX -->
            <div style="display:flex; gap:12px; align-items:flex-start; margin-bottom: 35px;">
                <input type="checkbox" id="quote_optin" name="quote_optin" style="margin-top: 4px;" required>
                <label for="quote_optin" style="font-size: 14px; color: var(--color-secondary); line-height: 1.5; font-weight:600; cursor:pointer;">J'accepte que mes informations soient collectées et utilisées par IVOIRE SABLAGE afin de traiter ma demande de devis conformément à la politique de confidentialité.</label>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="text-center">
                <button type="submit" id="is-quote-submit-btn" class="btn btn-primary btn-large" style="padding: 15px 45px; font-size:16px; width: 100%; max-width: 400px;">ENVOYER MA DEMANDE DE DEVIS</button>
            </div>
        </form>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('is-quote-request-form');
        const alertBox = document.getElementById('is-quote-alert');
        const submitBtn = document.getElementById('is-quote-submit-btn');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Set loading status
                submitBtn.disabled = true;
                submitBtn.innerText = 'ENVOI EN COURS...';
                alertBox.style.display = 'none';

                const formData = new FormData(form);
                formData.append('action', 'is_submit_quote_request');

                // Submit form via AJAX
                fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alertBox.className = 'alert-box alert-success';
                        alertBox.innerHTML = '<strong>Merci pour votre demande.</strong> Notre équipe technique va étudier votre projet et vous contacter dans les meilleurs délais avec un devis détaillé.';
                        alertBox.style.display = 'block';
                        form.reset();
                        // Scroll to alert
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        alertBox.className = 'alert-box alert-error';
                        alertBox.innerHTML = '<strong>Une erreur est survenue :</strong> ' + data.data;
                        alertBox.style.display = 'block';
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'ENVOYER MA DEMANDE DE DEVIS';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alertBox.className = 'alert-box alert-error';
                    alertBox.innerHTML = 'Une erreur de connexion est survenue. Veuillez réessayer ou nous contacter par téléphone.';
                    alertBox.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'ENVOYER MA DEMANDE DE DEVIS';
                });
            });
        }
    });
</script>

<?php get_footer(); ?>
