<?php
/**
 * Template Name: Nos Réalisations
 */

get_header(); ?>

<div style="background-color: var(--color-dark); color: #ffffff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">Nos Réalisations</h1>
        <p style="font-size: 18px; color: #cbd5e1;">Découvrez notre portfolio de projets industriels et de traitement de surfaces.</p>
    </div>
</div>

<main class="container" style="padding: 80px 20px;">
    <!-- Portfolio Filtering Nav -->
    <div class="portfolio-filters">
        <button class="filter-btn active" data-filter="all">Tous</button>
        <button class="filter-btn" data-filter="sablage">Sablage</button>
        <button class="filter-btn" data-filter="decapage">Décapage</button>
        <button class="filter-btn" data-filter="peinture">Peinture</button>
        <button class="filter-btn" data-filter="structures">Structures Métalliques</button>
        <button class="filter-btn" data-filter="anticorrosion">Traitement Anticorrosion</button>
    </div>

    <!-- Portfolio Grid Items -->
    <div class="portfolio-grid">
        <!-- Item 1 -->
        <div class="portfolio-item" data-categories="sablage anticorrosion">
            <div class="portfolio-item-image" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio1.webp'); ?>');"></div>
            <div class="portfolio-item-content">
                <span class="portfolio-item-cat">Sablage & Anticorrosion</span>
                <h4 class="portfolio-item-title">Sablage de cuve hydrocarbure</h4>
                <p style="color:var(--color-secondary); font-size:14px; margin-bottom:15px;">Nettoyage complet par projection abrasive de grenaille puis mise en oeuvre d'une couche barrière époxy anticorrosion.</p>
                <div class="portfolio-item-meta">
                    <span>📍 Abidjan (PetroCI)</span>
                    <span>📅 2026</span>
                </div>
            </div>
        </div>

        <!-- Item 2 -->
        <div class="portfolio-item" data-categories="decapage structures">
            <div class="portfolio-item-image" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio2.webp'); ?>');"></div>
            <div class="portfolio-item-content">
                <span class="portfolio-item-cat">Décapage & Structures</span>
                <h4 class="portfolio-item-title">Rénovation d'une charpente d'usine</h4>
                <p style="color:var(--color-secondary); font-size:14px; margin-bottom:15px;">Traitement d'une charpente métallique complexe d'usine de boisson sous contraintes sanitaires strictes.</p>
                <div class="portfolio-item-meta">
                    <span>📍 San Pédro (SOLIBRA)</span>
                    <span>📅 2025</span>
                </div>
            </div>
        </div>

        <!-- Item 3 -->
        <div class="portfolio-item" data-categories="peinture anticorrosion">
            <div class="portfolio-item-image" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio3.webp'); ?>');"></div>
            <div class="portfolio-item-content">
                <span class="portfolio-item-cat">Peinture & Anticorrosion</span>
                <h4 class="portfolio-item-title">Réservoir de distribution d'eau</h4>
                <p style="color:var(--color-secondary); font-size:14px; margin-bottom:15px;">Sablage de degré de propreté Sa 2.5 et mise en peinture alimentaire de châteaux d'eau métalliques régionaux.</p>
                <div class="portfolio-item-meta">
                    <span>📍 Yamoussoukro (SODECI)</span>
                    <span>📅 2026</span>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
