<?php
/**
 * Template Name: Nos Services
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Nos Services & Prestations</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Solutions haut de gamme en sablage, décapage, peinture industrielle et traitement anticorrosion.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-3">
        <!-- Service 1 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service1.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">SABLAGE INDUSTRIEL</h4>
                <p class="service-card-desc">Nettoyage, traitement et préparation minutieuse de vos surfaces par projection d'abrasifs écologiques sous haute pression constante.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_sablage_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service2.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">DÉCAPAGE TECHNIQUE</h4>
                <p class="service-card-desc">Élimination intégrale et soignée des anciennes couches de peinture, de calamine, de rouilles persistantes et d'impuretés.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_decapage_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service3.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">PREPARATION DES SURFACES</h4>
                <p class="service-card-desc">Création de profil d'ancrage optimal garantissant une adhérence parfaite et une durabilité accrue pour vos revêtements futurs.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_services_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>

        <!-- Service 4 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service4.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">PEINTURE INDUSTRIELLE</h4>
                <p class="service-card-desc">Application experte de systèmes de peinture protecteurs complexes (polyuréthane, époxy) conformes aux contraintes environnementales.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_peinture_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>

        <!-- Service 5 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service5.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">TRAITEMENT ANTICORROSION</h4>
                <p class="service-card-desc">Protection chimique et physique long terme de vos équipements, réservoirs métalliques et infrastructures contre la corrosion.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_anticorrosion_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>

        <!-- Service 6 -->
        <div class="service-card">
            <div class="service-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service6.webp'); ?>');"></div>
            <div class="service-card-body">
                <h4 class="service-card-title">STRUCTURES MÉTALLIQUES</h4>
                <p class="service-card-desc">Interventions et préservations spécialisées sur charpentes d'usines, ponts roulants, silos, bacs et réservoirs de stockage industriels.</p>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_structures_id')) ); ?>" class="btn btn-primary" style="margin-top:auto; font-size:12px; padding:10px 20px; text-align:center;">DÉCOUVRIR LE SERVICE</a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
