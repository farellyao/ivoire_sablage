<?php
/**
 * Footer template for the Ivoire Sablage theme.
 */
?>
<footer class="site-footer">
    <style>
        .site-footer {
            background-color: var(--color-dark);
            color: #d1d5db;
            padding: 70px 0 30px;
            font-size: 15px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 2fr;
            gap: 40px;
            margin-bottom: 50px;
        }
        .footer-logo img {
            max-height: 70px;
            width: auto;
            object-fit: contain;
            margin-bottom: 20px;
            background: #ffffff;
            padding: 5px;
            border-radius: 4px;
        }
        .footer-logo-fallback {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: block;
        }
        .footer-about-text {
            line-height: 1.7;
            margin-bottom: 25px;
        }
        .footer-title {
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background-color: var(--color-accent);
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links li {
            margin-bottom: 12px;
        }
        .footer-links a {
            color: #9ca3af;
            transition: var(--transition-fast);
            display: inline-block;
        }
        .footer-links a:hover {
            color: #ffffff;
            transform: translateX(5px);
        }
        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
        }
        .footer-contact-icon {
            font-size: 18px;
            color: var(--color-accent);
            flex-shrink: 0;
            margin-top: 3px;
        }
        .footer-contact-text a {
            color: #d1d5db;
        }
        .footer-contact-text a:hover {
            color: #ffffff;
        }
        .footer-socials {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            border-radius: 50%;
            font-size: 16px;
            transition: var(--transition-fast);
        }
        .social-link:hover {
            background-color: var(--color-primary);
            transform: translateY(-3px);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            color: #9ca3af;
            font-size: 14px;
        }
        .footer-bottom-links {
            display: flex;
            gap: 25px;
        }
        .footer-bottom-links a {
            color: #9ca3af;
        }
        .footer-bottom-links a:hover {
            color: #ffffff;
        }

        @media (max-width: 1024px) {
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            .footer-bottom-links {
                justify-content: center;
                flex-wrap: wrap;
            }
        }
    </style>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-column">
                <div class="footer-logo">
                    <?php
                    $custom_logo_id = get_theme_mod( 'custom_logo' );
                    if ( $custom_logo_id ) {
                        $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                        echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
                    } else {
                        $default_logo = get_template_directory_uri() . '/assets/images/logo.jpeg';
                        echo '<img src="' . esc_url( $default_logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">';
                        echo '<span class="footer-logo-fallback" style="display:none;">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
                    }
                    ?>
                </div>
                <div class="footer-about-text">
                    IVOIRE SABLAGE est le partenaire ivoirien d'excellence pour le sablage industriel, la préparation et le traitement des surfaces, ainsi que la protection anticorrosion et la peinture industrielle.
                </div>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Navigation</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>">Accueil</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_about_id')) ); ?>">À propos</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_services_id')) ); ?>">Services</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_projects_id')) ); ?>">Réalisations</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_devis_id')) ); ?>">Demande de devis</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_contact_id')) ); ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Services</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_sablage_id')) ); ?>">Sablage Industriel</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_decapage_id')) ); ?>">Décapage</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_peinture_id')) ); ?>">Peinture Industrielle</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_anticorrosion_id')) ); ?>">Traitement Anticorrosion</a></li>
                    <li><a href="<?php echo esc_url( get_permalink(get_option('is_page_srv_structures_id')) ); ?>">Structures Métalliques</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Contact</h3>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon">📍</span>
                    <div class="footer-contact-text">Zone Industrielle, Yopougon, Abidjan, Côte d'Ivoire</div>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon">📞</span>
                    <div class="footer-contact-text"><a href="tel:+2250103863920">+225 01 03 86 39 20</a></div>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon">💬</span>
                    <div class="footer-contact-text"><a href="https://wa.me/2250103863920" target="_blank">Discuter sur WhatsApp</a></div>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon">✉️</span>
                    <div class="footer-contact-text"><a href="mailto:ivoiresablage@gmail.com">ivoiresablage@gmail.com</a></div>
                </div>
                <div class="footer-contact-item">
                    <span class="footer-contact-icon">🕒</span>
                    <div class="footer-contact-text">Disponible 24h / 24 et 7j / 7</div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright-text">
                &copy; <?php echo date('Y'); ?> <strong>IVOIRE SABLAGE</strong> — Tous droits réservés.
            </div>
            <div class="footer-bottom-links">
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_legal_id')) ); ?>">Mentions légales</a>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_privacy_id')) ); ?>">Politique de confidentialité</a>
                <a href="<?php echo esc_url( get_permalink(get_option('is_page_terms_id')) ); ?>">Conditions générales</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // Header Scroll effect and Mobile Menu Hamburger
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.querySelector('.site-header');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.style.backgroundColor = '#ffffff';
                header.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
            } else {
                header.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });

        const mobileToggle = document.getElementById('mobile-menu-toggle');
        const navWrapper = document.getElementById('navigation-wrapper');

        if (mobileToggle && navWrapper) {
            mobileToggle.addEventListener('click', function() {
                mobileToggle.classList.toggle('active');
                navWrapper.classList.toggle('active');
                const expanded = mobileToggle.getAttribute('aria-expanded') === 'true' || false;
                mobileToggle.setAttribute('aria-expanded', !expanded);
            });
        }
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
