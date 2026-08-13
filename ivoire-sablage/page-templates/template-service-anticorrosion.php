<?php
/**
 * Template Name: Service Unique - Traitement Anticorrosion
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Traitement Anticorrosion</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Protection durable de vos structures métalliques et équipements contre la rouille.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; gap: 50px;">
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); margin-bottom: 20px; font-weight: 800;">Combattre la dégradation des métaux</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">La corrosion est l'ennemi numéro un des métaux en environnement tropical humide comme celui de la Côte d'Ivoire. Notre service de <strong>traitement anticorrosion</strong> propose des barrières physiques et chimiques actives pour neutraliser la formation de rouille.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">En combinant un sablage soigné au degré de propreté requis avec des revêtements sacrificiels riches en zinc, nous offrons une protection cathodique performante qui prolonge considérablement la durée de vie de vos infrastructures.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 30px;">Nous intervenons sur tous types d'équipements : silos, ponts, bacs de stockage pétroliers, canalisations d'usines chimiques et structures portuaires.</p>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-primary">Faire traiter mes équipements</a>
        </div>
        <div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service5.webp' ); ?>" alt="Traitement Anticorrosion" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width:100%; height:400px; object-fit:cover;">
        </div>
    </div>
</main>

<?php get_footer(); ?>
