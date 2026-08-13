<?php
/**
 * Template Name: Service Unique - Sablage
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Sablage Industriel</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Préparation et traitement professionnel de vos surfaces par projection d'abrasifs.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <div class="grid-2" style="align-items: center; gap: 50px;">
        <div>
            <h2 style="font-size: 28px; color: var(--color-primary); margin-bottom: 20px; font-weight: 800;">Une technique d'abrasion puissante et maîtrisée</h2>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Nous employons le <strong>sablage industriel</strong> comme procédé principal de décapage mécanique. Grâce à l'utilisation d'équipements de projection à haute pression constante, nous projetons des abrasifs adaptés sur les surfaces pour éliminer résidus, calamine et oxydes.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 20px;">Cette technique s'avère indispensable pour préparer de façon optimale les supports les plus robustes avant la mise en peinture ou l'application d'un système de revêtement technique protecteur.</p>
            <p style="font-size: 16px; line-height: 1.8; color: var(--color-secondary); margin-bottom: 30px;">Nous adaptons la granulométrie et le type de média d'abrasion (sable siliceux lavé, archifine, microbilles de verre, grenaille métallique) à la nature du support pour préserver son intégrité structurelle.</p>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-primary">Demander un devis gratuit</a>
        </div>
        <div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/service1.webp' ); ?>" alt="Sablage Industriel" style="border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width:100%; height:400px; object-fit:cover;">
        </div>
    </div>
</main>

<?php get_footer(); ?>
