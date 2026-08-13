<?php
/**
 * Template Name: Service Unique - Structures Métalliques
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Traitement des Structures Métalliques</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Intervention technique de préservation de vos charpentes, réservoirs et infrastructures.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; gap: 50px;">
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); margin-bottom: 20px; font-weight: 800;">Garantir la longévité de vos infrastructures</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Les **structures métalliques** industrielles (charpentes de bâtiments, réservoirs de stockage de produits pétroliers ou alimentaires, passerelles techniques) sont soumises à de rudes épreuves climatiques et chimiques.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Nos équipes spécialisées de **IVOIRE SABLAGE** possèdent les habilitations requises pour intervenir en hauteur, en espaces confinés et dans des environnements industriels complexes pour sabler, décaper et protéger ces actifs indispensables.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 30px;">Nous collaborons étroitement avec vos responsables de maintenance et de sécurité afin de planifier nos interventions sans perturber le cycle de production de vos installations d'usine.</p>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-primary">Faire traiter mes structures</a>
        </div>
        <div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service6.webp' ); ?>" alt="Traitement Structures Métalliques" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width:100%; height:400px; object-fit:cover;">
        </div>
    </div>
</main>

<?php get_footer(); ?>
