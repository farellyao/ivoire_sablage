<?php
/**
 * Template Name: Service Unique - Décapage
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Décapage Professionnel</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Élimination complète des anciennes peintures, rouilles, calamines et impuretés.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; gap: 50px;">
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); margin-bottom: 20px; font-weight: 800;">Élimination totale des polluants de surface</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Le <strong>décapage</strong> est une étape charnière pour restaurer l'état sain d'origine de vos supports métalliques ou maçonnés. Notre processus vise à enlever l'intégralité des couches de peintures écaillées, de corrosion profonde, d'huiles ou d'autres contaminants accumulés au fil des ans.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Grâce à nos dispositifs de décapage mécanique et pneumatique performants, nous réalisons un nettoyage à blanc (Sa 2.5 ou Sa 3 d'après les normes internationales de traitement de surfaces ISO 8501-1).</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 30px;">Nos équipes mobiles interviennent directement dans vos locaux d'usine, sur vos chantiers ou dans nos ateliers de préparation pour redonner une nouvelle jeunesse à vos équipements.</p>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-primary">Demander un devis de décapage</a>
        </div>
        <div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service2.webp' ); ?>" alt="Décapage Professionnel" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width:100%; height:400px; object-fit:cover;">
        </div>
    </div>
</main>

<?php get_footer(); ?>
