<?php
/**
 * Template Name: Contact
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Contactez-nous</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Parlons ensemble de votre projet de traitement de surface.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="gap: 50px; align-items: start; margin-bottom: 70px;">
        <!-- Contact Information Column -->
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); font-weight:800; margin-bottom: 30px;">Nos Coordonnées</h2>

            <div style="margin-bottom: 35px;">
                <p style="font-size: 16px; color: var(--color-secondary); line-height: 1.8; margin-bottom: 25px;">N'hésitez pas à nous contacter pour prévoir une consultation technique gratuite sur votre chantier ou dans nos ateliers. Nos équipes se déplacent dans toute la Côte d'Ivoire et la sous-région.</p>

                <div style="display:flex; flex-direction:column; gap:20px;">
                    <div style="display:flex; gap:15px; align-items:flex-start;">
                        <span style="font-size: 24px; color: var(--color-accent);">📍</span>
                        <div>
                            <h4 style="font-weight:700; color:var(--color-dark); font-size:15px; margin-bottom:4px;">ZONES D'INTERVENTION</h4>
                            <p style="color:var(--color-secondary); font-size:14px;">Côte d'Ivoire (Abidjan, San Pédro, Yamoussoukro, Bouaké...) et pays de la sous-région.</p>
                        </div>
                    </div>

                    <div style="display:flex; gap:15px; align-items:flex-start;">
                        <span style="font-size: 24px; color: var(--color-accent);">📞</span>
                        <div>
                            <h4 style="font-weight:700; color:var(--color-dark); font-size:15px; margin-bottom:4px;">TÉLÉPHONE / WHATSAPP</h4>
                            <p style="font-size:16px; font-weight:bold; color:var(--color-primary);"><a href="tel:+2250103863920">+225 01 03 86 39 20</a></p>
                        </div>
                    </div>

                    <div style="display:flex; gap:15px; align-items:flex-start;">
                        <span style="font-size: 24px; color: var(--color-accent);">✉️</span>
                        <div>
                            <h4 style="font-weight:700; color:var(--color-dark); font-size:15px; margin-bottom:4px;">E-MAIL COMMERCIAL</h4>
                            <p style="font-size:15px; font-weight:bold;"><a href="mailto:ivoiresablage@gmail.com" style="color:var(--color-primary);">ivoiresablage@gmail.com</a></p>
                        </div>
                    </div>

                    <div style="display:flex; gap:15px; align-items:flex-start;">
                        <span style="font-size: 24px; color: var(--color-accent);">🕒</span>
                        <div>
                            <h4 style="font-weight:700; color:var(--color-dark); font-size:15px; margin-bottom:4px;">DISPONIBILITÉ</h4>
                            <p style="color:var(--color-secondary); font-size:14px;">Nos équipes d'intervention technique et d'urgence sont disponibles 24h / 24 et 7j / 7.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form Column -->
        <div style="background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border:1px solid #f3f4f6;">
            <h3 style="font-size: 20px; font-weight:700; color:var(--color-primary); text-transform:uppercase; margin-bottom:25px; border-bottom:2px solid var(--color-light); padding-bottom:10px;">Contactez-nous !</h3>

            <div id="is-contact-alert" class="alert-box"></div>

            <form id="is-contact-form" method="POST">
                <?php wp_nonce_field( 'is_contact_form_nonce', 'is_contact_nonce' ); ?>

                <div class="form-group">
                    <label for="contact_nom">Nom complet <span class="required">*</span></label>
                    <input type="text" id="contact_nom" name="contact_nom" class="form-control" required placeholder="Ex: Jean Kouassi">
                </div>

                <div class="form-group">
                    <label for="contact_email">E-mail de contact <span class="required">*</span></label>
                    <input type="email" id="contact_email" name="contact_email" class="form-control" required placeholder="Ex: jean@email.com">
                </div>

                <div class="form-group">
                    <label for="contact_phone">Téléphone</label>
                    <input type="tel" id="contact_phone" name="contact_phone" class="form-control" placeholder="Ex: +225 0506070809">
                </div>

                <div class="form-group">
                    <label for="contact_sujet">Sujet du message <span class="required">*</span></label>
                    <input type="text" id="contact_sujet" name="contact_sujet" class="form-control" required placeholder="Ex: Demande de tarifs, partenariat...">
                </div>

                <div class="form-group">
                    <label for="contact_message">Votre message <span class="required">*</span></label>
                    <textarea id="contact_message" name="contact_message" class="form-control" required placeholder="Saisissez votre message ici..."></textarea>
                </div>

                <button type="submit" id="is-contact-btn" class="btn btn-primary" style="width:100%; padding:14px;">ENVOYER</button>
            </form>
        </div>
    </div>
</main>

<!-- 10. GOOGLE MAPS SECTION -->
<section style="width:100%; height:450px; background-color:#e5e7eb;">
    <?php
    $gmaps = get_theme_mod( 'is_gmaps_iframe' );
    if ( $gmaps ) {
        echo $gmaps;
    } else {
        // Embed static beautiful OpenStreetMap or mock elegant Google Map container
        echo '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15891.037140884947!2d-4.08182042784869!3d5.351221711202302!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xffc1953907b22a5%3A0x334465df3fb4119e!2sZone%20Industrielle%2C%20Abidjan%2C%20C%C3%B4te%20d&#39;Ivoire!5e0!3m2!1sfr!2sfr!4v1700000000000!5m2!1sfr!2sfr" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }
    ?>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('is-contact-form');
        const alertBox = document.getElementById('is-contact-alert');
        const submitBtn = document.getElementById('is-contact-btn');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                submitBtn.disabled = true;
                submitBtn.innerText = 'ENVOI EN COURS...';
                alertBox.style.display = 'none';

                const formData = new FormData(form);
                formData.append('action', 'is_submit_contact_form');

                fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alertBox.className = 'alert-box alert-success';
                        alertBox.innerHTML = '<strong>Merci pour votre message !</strong> Notre équipe vous recontactera dans les plus brefs délais.';
                        alertBox.style.display = 'block';
                        form.reset();
                    } else {
                        alertBox.className = 'alert-box alert-error';
                        alertBox.innerHTML = 'Une erreur est survenue : ' + data.data;
                        alertBox.style.display = 'block';
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'ENVOYER';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alertBox.className = 'alert-box alert-error';
                    alertBox.innerHTML = 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer.';
                    alertBox.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'ENVOYER';
                });
            });
        }
    });
</script>

<?php get_footer(); ?>
