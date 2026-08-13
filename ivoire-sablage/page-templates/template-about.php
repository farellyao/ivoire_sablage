<?php
/**
 * Template Name: À Propos
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">À Propos d'Ivoire Sablage</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Découvrez notre histoire, notre vision, nos engagements et notre savoir-faire.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; margin-bottom: 70px;">
        <div class="about-text">
            <h2 style="font-size: 32px; color: var(--color-primary); margin-bottom: 25px; font-weight: 800;">Depuis 2016, au service de l'industrie</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">La société <strong>IVOIRE SABLAGE</strong> est une entreprise de droit ivoirien spécialisée dans le sablage, la peinture industrielle et bâtiment, le revêtement de sol et le traitement de surfaces de pointe.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Notre expérience technique éprouvée et nos installations mobiles nous permettent de réaliser de grands chantiers n'importe où en Côte d'Ivoire et dans la sous-région ouest-africaine. Nous répondons aux cahiers des charges les plus exigeants dans des secteurs hautement réglementés.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary);">Nous nous investissons quotidiennement dans la recherche de solutions techniques novatrices et durables pour protéger vos ouvrages d'art, structures métalliques complexes et équipements contre l'érosion et la corrosion.</p>
        </div>
        <div class="about-img">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-sub.webp' ); ?>" alt="Ivoire Sablage Opération" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; height: 380px; object-fit: cover;">
        </div>
    </div>

    <!-- Vision & Mission Box -->
    <div class="grid-2" style="gap: 40px; margin-bottom: 70px;">
        <div style="background-color: var(--color-light); padding: 40px; border-radius: 8px;">
            <span style="font-size: 40px; margin-bottom: 15px; display: inline-block;">👁️</span>
            <h3 style="font-size: 22px; font-weight: 700; color: var(--color-primary); margin-bottom: 15px;">NOTRE VISION</h3>
            <p style="font-size: 15px; line-height: 1.7; color: var(--color-secondary);">Être le premier Leader incontestable sur le marché du Sablage, de la peinture technique et des revêtements de surface en Côte d'Ivoire et en Afrique de l'Ouest, en combinant technologies modernes et rigueur professionnelle.</p>
        </div>
        <div style="background-color: var(--color-light); padding: 40px; border-radius: 8px;">
            <span style="font-size: 40px; margin-bottom: 15px; display: inline-block;">🚀</span>
            <h3 style="font-size: 22px; font-weight: 700; color: var(--color-primary); margin-bottom: 15px;">NOTRE MISSION</h3>
            <p style="font-size: 15px; line-height: 1.7; color: var(--color-secondary);">Assurer la qualité irréprochable de nos services dans des délais extrêmement brefs, satisfaire à 100% l'attente de nos partenaires industriels, et préserver scrupuleusement la santé de nos collaborateurs ainsi que l'écosystème local.</p>
        </div>
    </div>

    <!-- Key values grid -->
    <div style="text-center">
        <h2 style="font-size: 30px; text-align: center; color: var(--color-dark); font-weight: 800; margin-bottom: 50px;">Nos Valeurs Fondamentales</h2>
        <div class="grid-3" style="text-align: center;">
            <div style="padding: 20px;">
                <span style="font-size: 32px; color: var(--color-accent);">✔️</span>
                <h4 style="font-size: 18px; margin: 15px 0 10px;">EXCELLENCE TECHNIQUE</h4>
                <p style="color: var(--color-secondary); font-size:14px;">Utilisation de technologies d'abrasion modernes de dernière génération pour des traitements précis.</p>
            </div>
            <div style="padding: 20px;">
                <span style="font-size: 32px; color: var(--color-accent);">🌿</span>
                <h4 style="font-size: 18px; margin: 15px 0 10px;">ÉCO-RESPONSABILITÉ</h4>
                <p style="color: var(--color-secondary); font-size:14px;">Emploi d'abrasifs naturels biodégradables non toxiques et de peintures à faible émission de COV.</p>
            </div>
            <div style="padding: 20px;">
                <span style="font-size: 32px; color: var(--color-accent);">👷</span>
                <h4 style="font-size: 18px; margin: 15px 0 10px;">SÉCURITÉ STRICTE</h4>
                <p style="color: var(--color-secondary); font-size:14px;">Zéro accident comme objectif absolu. Équipements de protection intégrale certifiés pour nos équipes.</p>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
