<?php
/**
 * Template Name: Accueil
 */

get_header(); ?>

<!-- 1. CINEMATIC HERO SLIDER -->
<div class="hero-slider-container">
    <!-- Slide 1 -->
    <div class="hero-slide active">
        <div class="hero-slide-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/slide1.webp' ); ?>');"></div>
        <div class="hero-slide-overlay"></div>
        <div class="hero-slide-content">
            <h2>SABLAGE INDUSTRIEL</h2>
            <p>Préparation et traitement professionnel de vos surfaces robustes avec projection d'abrasifs sous haute pression constante.</p>
            <div class="hero-slide-buttons">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_services_id')) ); ?>" class="btn btn-accent">Découvrir nos services</a>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-outline">Demander un devis</a>
            </div>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide">
        <div class="hero-slide-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/slide2.webp' ); ?>');"></div>
        <div class="hero-slide-overlay"></div>
        <div class="hero-slide-content">
            <h2>DÉCAPAGE & PRÉPARATION</h2>
            <p>Une préparation minutieuse pour un résultat durable. Élimination totale des anciennes couches, rouilles et impuretés.</p>
            <div class="hero-slide-buttons">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_decapage_id')) ); ?>" class="btn btn-accent">En savoir plus</a>
            </div>
        </div>
    </div>

    <!-- Slide 3 -->
    <div class="hero-slide">
        <div class="hero-slide-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/slide3.webp' ); ?>');"></div>
        <div class="hero-slide-overlay"></div>
        <div class="hero-slide-content">
            <h2>PEINTURE INDUSTRIELLE</h2>
            <p>Protection anticorrosion et finition de haute qualité conformes aux normes environnementales.</p>
            <div class="hero-slide-buttons">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_peinture_id')) ); ?>" class="btn btn-accent">Nos prestations</a>
            </div>
        </div>
    </div>

    <!-- Slide 4 -->
    <div class="hero-slide">
        <div class="hero-slide-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/slide4.webp' ); ?>');"></div>
        <div class="hero-slide-overlay"></div>
        <div class="hero-slide-content">
            <h2>STRUCTURES MÉTALLIQUES</h2>
            <p>Protégez durablement vos équipements, charpentes et infrastructures contre les agressions chimiques et climatiques.</p>
            <div class="hero-slide-buttons">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_projects_id')) ); ?>" class="btn btn-outline">Voir nos réalisations</a>
            </div>
        </div>
    </div>

    <!-- Slide 5 -->
    <div class="hero-slide">
        <div class="hero-slide-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/slide5.webp' ); ?>');"></div>
        <div class="hero-slide-overlay"></div>
        <div class="hero-slide-content">
            <h2>VOTRE PROJET, NOTRE EXPERTISE</h2>
            <p>Des solutions techniques sur mesure adaptées aux exigences des chantiers les plus complexes en Côte d'Ivoire.</p>
            <div class="hero-slide-buttons">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-accent">Demander un devis</a>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <button class="hero-slider-nav hero-slider-prev">❮</button>
    <button class="hero-slider-nav hero-slider-next">❯</button>

    <!-- Dots -->
    <div class="hero-slider-dots">
        <button class="hero-slider-dot active"></button>
        <button class="hero-slider-dot"></button>
        <button class="hero-slider-dot"></button>
        <button class="hero-slider-dot"></button>
        <button class="hero-slider-dot"></button>
    </div>
</div>


<!-- 2. PRESENTATION (QUI SOMMES-NOUS) -->
<section class="section-presentation" style="padding: 100px 0; background-color: #ffffff;">
    <style>
        .pres-image img {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-premium);
            width: 100%;
            height: 480px;
            object-fit: cover;
            transition: var(--transition-medium);
        }
        .pres-image img:hover {
            transform: scale(1.02);
        }
        .pres-features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }
        .pres-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            color: var(--color-dark);
            font-size: 15px;
        }
        .pres-feature-icon {
            color: var(--color-primary);
            font-size: 20px;
            width: 32px;
            height: 32px;
            background-color: rgba(30, 95, 148, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    <div class="container">
        <div class="grid-2" style="align-items: center;">
            <div class="pres-content">
                <span class="section-tag">Qui sommes-nous ?</span>
                <h2 class="section-title">IVOIRE SABLAGE, l'excellence industrielle en traitement de surfaces</h2>
                <p style="font-size: 16px; font-weight: 700; line-height: 1.8; color: var(--color-dark); margin-bottom: 20px;">IVOIRE SABLAGE est une entreprise spécialisée dans les travaux de sablage, de préparation et de traitement des surfaces ainsi que dans les solutions de peinture et de protection industrielle.</p>
                <p style="color: var(--color-text-light); margin-bottom: 30px; font-size: 15px;">Fondée en 2016, notre structure accompagne les industriels, les entreprises du BTP et les particuliers dans la préservation et la valorisation de leurs infrastructures métalliques, réservoirs de stockage et équipements de production.</p>

                <div class="pres-features">
                    <div class="pres-feature-item">
                        <span class="pres-feature-icon">🛡️</span> Expertise technique
                    </div>
                    <div class="pres-feature-item">
                        <span class="pres-feature-icon">💎</span> Travail de haute qualité
                    </div>
                    <div class="pres-feature-item">
                        <span class="pres-feature-icon">⚡</span> Réactivité & Délais respectés
                    </div>
                    <div class="pres-feature-item">
                        <span class="pres-feature-icon">🔒</span> Sécurité des chantiers
                    </div>
                </div>

                <a href="<?php echo esc_url( get_permalink(get_option('is_page_about_id')) ); ?>" class="btn btn-primary">En savoir plus sur Ivoire Sablage</a>
            </div>
            <div class="pres-image">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-home.webp' ); ?>" alt="Ivoire Sablage Atelier">
            </div>
        </div>
    </div>
</section>


<!-- 3. SERVICES GRID -->
<section class="section-services" style="padding: 100px 0; background-color: var(--color-light);">
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 60px;">
            <span class="section-tag">Nos prestations</span>
            <h2 class="section-title">Des Services Techniques Spécialisés</h2>
            <p class="section-desc">Nous offrons des solutions professionnelles de décapage, de préparation et d'application de revêtements de protection industrielle.</p>
        </div>

        <div class="grid-3" style="margin-bottom: 50px;">
            <!-- Service 1 -->
            <div class="premium-card">
                <div class="premium-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service1.webp'); ?>');"></div>
                <div class="premium-card-body">
                    <div class="premium-card-icon-container">⚙️</div>
                    <h4 class="premium-card-title">Sablage Industriel</h4>
                    <p class="premium-card-desc">Nettoyage, décalaminage et préparation optimale des surfaces par projection pneumatique d'abrasifs rigides.</p>
                    <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_sablage_id')) ); ?>" style="font-weight: 700; font-size: 13px; text-transform: uppercase; color: var(--color-primary); letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 5px;">En savoir plus ➔</a>
                </div>
            </div>
            <!-- Service 2 -->
            <div class="premium-card">
                <div class="premium-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service2.webp'); ?>');"></div>
                <div class="premium-card-body">
                    <div class="premium-card-icon-container">⚡</div>
                    <h4 class="premium-card-title">Décapage Professionnel</h4>
                    <p class="premium-card-desc">Élimination minutieuse des anciennes peintures, de la rouille corrosive et des oxydes d'origine sur métaux.</p>
                    <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_decapage_id')) ); ?>" style="font-weight: 700; font-size: 13px; text-transform: uppercase; color: var(--color-primary); letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 5px;">En savoir plus ➔</a>
                </div>
            </div>
            <!-- Service 3 -->
            <div class="premium-card">
                <div class="premium-card-img" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/service3.webp'); ?>');"></div>
                <div class="premium-card-body">
                    <div class="premium-card-icon-container">🎨</div>
                    <h4 class="premium-card-title">Peinture Industrielle</h4>
                    <p class="premium-card-desc">Application soignée de peintures de protection technique adaptées aux exigences des milieux industriels agressifs.</p>
                    <a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_peinture_id')) ); ?>" style="font-weight: 700; font-size: 13px; text-transform: uppercase; color: var(--color-primary); letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 5px;">En savoir plus ➔</a>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_services_id')) ); ?>" class="btn btn-primary">Voir tous nos services</a>
        </div>
    </div>
</section>


<!-- 4. WHY CHOOSE US (POURQUOI NOUS CHOISIR) -->
<section class="section-why" style="padding: 100px 0; background-color: #ffffff;">
    <style>
        .why-premium-card {
            background-color: #ffffff;
            border-radius: var(--border-radius);
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 40px 30px;
            box-shadow: var(--shadow-soft);
            transition: var(--transition-medium);
            position: relative;
        }
        .why-premium-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-premium);
            border-color: rgba(30, 95, 148, 0.2);
        }
        .why-premium-icon {
            font-size: 36px;
            color: var(--color-primary);
            margin-bottom: 20px;
            display: inline-block;
        }
        .why-premium-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--color-dark);
            margin-bottom: 12px;
        }
        .why-premium-desc {
            font-size: 14px;
            color: var(--color-text-light);
            line-height: 1.7;
        }
    </style>
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 60px;">
            <span class="section-tag">Nos atouts</span>
            <h2 class="section-title">Pourquoi choisir Ivoire Sablage ?</h2>
            <p class="section-desc">Nous garantissons un haut niveau d'exigence technique et un accompagnement personnalisé à chaque étape de votre projet.</p>
        </div>

        <div class="grid-3">
            <div class="why-premium-card">
                <span class="why-premium-icon">🛠️</span>
                <h4 class="why-premium-title">Expertise technique</h4>
                <p class="why-premium-desc">Une équipe d'ingénieurs et d'opérateurs qualifiés maîtrisant parfaitement toutes les techniques de traitement.</p>
            </div>
            <div class="why-premium-card">
                <span class="why-premium-icon">🏆</span>
                <h4 class="why-premium-title">Travail de qualité</h4>
                <p class="why-premium-desc">Nous appliquons des processus rigoureux pour garantir un résultat final impeccable et hautement durable.</p>
            </div>
            <div class="why-premium-card">
                <span class="why-premium-icon">🛡️</span>
                <h4 class="why-premium-title">Normes de sécurité</h4>
                <p class="why-premium-desc">Respect strict des consignes de sécurité sur les chantiers et utilisation de produits éco-responsables.</p>
            </div>
            <div class="why-premium-card">
                <span class="why-premium-icon">📅</span>
                <h4 class="why-premium-title">Respect des délais</h4>
                <p class="why-premium-desc">Nous mobilisons nos équipes de jour comme de nuit afin de respecter scrupuleusement les plannings convenus.</p>
            </div>
            <div class="why-premium-card">
                <span class="why-premium-icon">🤝</span>
                <h4 class="why-premium-title">Accompagnement personnalisé</h4>
                <p class="why-premium-desc">Un conseiller unique pour définir votre cahier des charges et superviser le bon déroulement du chantier.</p>
            </div>
            <div class="why-premium-card">
                <span class="why-premium-icon">⚡</span>
                <h4 class="why-premium-title">Devis rapide & Gratuit</h4>
                <p class="why-premium-desc">Nous étudions vos plans techniques et formulons une offre tarifaire détaillée sous 48 heures ouvrées.</p>
            </div>
        </div>
    </div>
</section>


<!-- 5. INTERACTIVE BEFORE/AFTER (Avant/Après) -->
<section class="section-before-after" style="padding: 100px 0; background-color: var(--color-light);">
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 60px;">
            <span class="section-tag">Démonstration d'efficacité</span>
            <h2 class="section-title">L'Efficacité du Sablage en Image</h2>
            <p class="section-desc">Déplacez le curseur central de gauche à droite pour comparer l'état initial d'une structure métallique oxydée avec le résultat obtenu après notre traitement professionnel de sablage.</p>
        </div>

        <!-- Interactive Comparison Widget -->
        <div class="before-after-container">
            <!-- BEFORE Image (Background layer) -->
            <div class="ba-image ba-before" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/before.webp' ); ?>');"></div>
            <span class="ba-label ba-label-before">AVANT</span>

            <!-- AFTER Image (Foreground sliding layer) -->
            <div class="ba-image ba-after" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/after.webp' ); ?>');"></div>
            <span class="ba-label ba-label-after">APRÈS</span>

            <!-- Slider handle bar -->
            <div class="ba-handle">
                <div class="ba-handle-button">↔</div>
            </div>
        </div>
    </div>
</section>


<!-- 6. PORTFOLIO GALERIE -->
<section class="section-portfolio" style="padding: 100px 0; background-color: #ffffff;">
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 60px;">
            <span class="section-tag">Galerie de chantiers</span>
            <h2 class="section-title">Nos Réalisations Récentes</h2>
            <p class="section-desc">Découvrez notre savoir-faire en images à travers une sélection de projets industriels d'envergure menés en Côte d'Ivoire.</p>
        </div>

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
                    <p style="color:var(--color-text-light); font-size:14px;">Nettoyage et traitement anticorrosion des parois intérieures d'une cuve de stockage de carburant.</p>
                    <div class="portfolio-item-meta">
                        <span>📍 Abidjan</span>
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
                    <p style="color:var(--color-text-light); font-size:14px;">Décapage d'une charpente métallique par projection pneumatique puis application d'un primaire de zinc.</p>
                    <div class="portfolio-item-meta">
                        <span>📍 San Pédro</span>
                        <span>📅 2025</span>
                    </div>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="portfolio-item" data-categories="peinture anticorrosion">
                <div class="portfolio-item-image" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/portfolio3.webp'); ?>');"></div>
                <div class="portfolio-item-content">
                    <span class="portfolio-item-cat">Peinture & Anticorrosion</span>
                    <h4 class="portfolio-item-title">Mise en peinture de réservoir d'eau</h4>
                    <p style="color:var(--color-text-light); font-size:14px;">Système de peinture époxy de qualité alimentaire appliqué sur réservoir métallique de distribution d'eau potable.</p>
                    <div class="portfolio-item-meta">
                        <span>📍 Yamoussoukro</span>
                        <span>📅 2026</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- 7. SECTEURS D'ACTIVITÉ -->
<section class="section-sectors" style="padding: 100px 0; background-color: var(--color-light);">
    <style>
        .sector-premium-card {
            background-color: #ffffff;
            border-radius: var(--border-radius);
            overflow: hidden;
            text-align: center;
            padding: 40px 24px;
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: var(--transition-medium);
            position: relative;
        }
        .sector-premium-card:hover {
            transform: scale(1.04);
            box-shadow: var(--shadow-premium);
            border-bottom: 4px solid var(--color-primary);
        }
        .sector-premium-icon {
            font-size: 42px;
            margin-bottom: 20px;
            display: inline-block;
        }
        .sector-premium-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--color-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 60px;">
            <span class="section-tag">Champs d'application</span>
            <h2 class="section-title">Secteurs d'Intervention</h2>
            <p class="section-desc">Nos procédés techniques haut de gamme répondent aux contraintes réglementaires et logistiques de nombreux secteurs clés.</p>
        </div>

        <div class="grid-4">
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🏭</span>
                <h4 class="sector-premium-title">Industrie Générale</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🏗️</span>
                <h4 class="sector-premium-title">BTP & Infrastructures</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">⛽</span>
                <h4 class="sector-premium-title">Pétrole & Gaz</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🔌</span>
                <h4 class="sector-premium-title">Énergie & Eau</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🚢</span>
                <h4 class="sector-premium-title">Maritime & Transports</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">⚙️</span>
                <h4 class="sector-premium-title">Maintenance Industrielle</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🏢</span>
                <h4 class="sector-premium-title">Collectivités & Bâtiment</h4>
            </div>
            <div class="sector-premium-card">
                <span class="sector-premium-icon">🍽️</span>
                <h4 class="sector-premium-title">Agroalimentaire</h4>
            </div>
        </div>
    </div>
</section>


<!-- 8. TEMOIGNAGES CLIENTS -->
<section class="section-testimonials" style="padding: 100px 0; background-color: #ffffff;">
    <div class="container">
        <div class="text-center" style="max-width: 750px; margin: 0 auto 40px;">
            <span class="section-tag">Avis clients</span>
            <h2 class="section-title">Ce que nos clients disent de nous</h2>
        </div>

        <!-- Slider -->
        <div class="testimonials-slider-container">
            <div class="testimonials-wrapper">
                <!-- Slide 1 -->
                <div class="testimonial-slide">
                    <div class="testimonial-quote-icon">“</div>
                    <div class="testimonial-rating">★★★★★</div>
                    <p class="testimonial-quote">"La société IVOIRE SABLAGE est intervenue sur notre site de stockage pour le sablage et la mise en peinture de nos cuves à hydrocarbures. Travail impeccable, respect absolu des consignes de sécurité SEVESO et délais tenus."</p>
                    <h4 class="testimonial-author-name">Jean-Marc Koffi</h4>
                    <span class="testimonial-author-company">Directeur Technique, PetroCI</span>
                </div>
                <!-- Slide 2 -->
                <div class="testimonial-slide">
                    <div class="testimonial-quote-icon">“</div>
                    <div class="testimonial-rating">★★★★★</div>
                    <p class="testimonial-quote">"Un professionnalisme exceptionnel. Notre charpente métallique d'atelier de production a été décapée à blanc et traitée avec un apprêt anticorrosion en un temps record de 72h pendant la fermeture technique."</p>
                    <h4 class="testimonial-author-name">Olivier Touré</h4>
                    <span class="testimonial-author-company">Responsable Maintenance, SOLIBRA</span>
                </div>
            </div>

            <div class="testimonials-dots">
                <button class="testimonial-dot active"></button>
                <button class="testimonial-dot"></button>
            </div>
        </div>
    </div>
</section>


<!-- 9. CALL TO ACTION (CTA) -->
<section class="section-cta" style="padding: 100px 0; background-color: var(--color-dark); color: #ffffff; text-align: center; position: relative;">
    <div class="container" style="max-width: 850px; position: relative; z-index: 2;">
        <h2 style="font-size: 42px; font-weight: 800; text-transform: uppercase; margin-bottom: 24px; letter-spacing: 1px; line-height: 1.25;">Vous avez un projet de sablage ou de peinture ?</h2>
        <p style="font-size: 18px; color: #cbd5e1; margin-bottom: 40px; line-height: 1.8;">Discutons ensemble de vos besoins techniques, de vos dimensions et de vos contraintes. Notre bureau d'études étudie vos plans et vous propose une solution adaptée.</p>
        <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>" class="btn btn-accent btn-large" style="padding: 16px 40px; font-size:14px;">DEMANDER UN DEVIS</a>
            <a href="<?php echo esc_url( get_permalink(get_option('is_page_contact_id')) ); ?>" class="btn btn-outline btn-large" style="padding: 16px 40px; font-size:14px;">NOUS CONTACTER</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
