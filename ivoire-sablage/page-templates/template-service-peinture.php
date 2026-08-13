<?php
/**
 * Template Name: Service Unique - Peinture Industrielle
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Peinture Industrielle</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Protection et finition haut de gamme de tous types d'équipements et surfaces.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; gap: 50px;">
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); margin-bottom: 20px; font-weight: 800;">Revêtement protecteur technique et esthétique</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Nous réalisons des travaux de <strong>peinture industrielle</strong> de haute qualité technique pour vos charpentes métalliques, équipements d'usine, pipelines et réservoirs de stockage.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Nous mettons en œuvre des systèmes de peinture certifiés ACQPA ou équivalents, incluant des primaires riches en zinc, des peintures intermédiaires époxy à haut extrait sec, et des finitions polyuréthanes ultra-résistantes aux rayons UV et agressions chimiques.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 30px;">Nos opérateurs certifiés appliquent les peintures à l'aide de pistolets pneumatiques Airless performants, garantissant des épaisseurs de film sec homogènes et parfaites (mesurées au micromètre).</p>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-primary">Demander un devis peinture</a>
        </div>
        <div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service3.webp' ); ?>" alt="Peinture Industrielle" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width:100%; height:400px; object-fit:cover;">
        </div>
    </div>
</main>

<?php get_footer(); ?>
