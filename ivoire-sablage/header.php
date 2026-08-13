<?php
/**
 * Header template for the Ivoire Sablage theme.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
    <style>
        /* Modern Header / Menu styling */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: var(--transition-medium);
        }
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 90px;
            padding: 0 20px;
            max-width: var(--container-width);
            margin: 0 auto;
        }
        .site-logo {
            display: flex;
            align-items: center;
        }
        .site-logo img {
            max-height: 60px;
            width: auto;
            object-fit: contain;
        }
        .logo-text {
            font-size: 22px;
            font-weight: 800;
            color: var(--color-primary);
            letter-spacing: 1px;
            margin-left: 10px;
            text-transform: uppercase;
        }
        .main-navigation-wrapper {
            display: flex;
            align-items: center;
        }
        .main-navigation ul {
            display: flex;
            list-style: none;
            gap: 20px;
            align-items: center;
        }
        .main-navigation a {
            color: var(--color-dark);
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            padding: 10px 5px;
            position: relative;
        }
        .main-navigation a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--color-primary);
            transition: var(--transition-fast);
        }
        .main-navigation a:hover::after,
        .main-navigation .current-menu-item a::after {
            width: 100%;
        }
        .main-navigation a:hover,
        .main-navigation .current-menu-item a {
            color: var(--color-primary);
        }
        .header-cta-btn {
            margin-left: 20px;
        }

        /* Mobile Menu */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            z-index: 1001;
        }
        .menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background-color: var(--color-dark);
            border-radius: 2px;
            transition: var(--transition-fast);
        }

        @media (max-width: 1024px) {
            .menu-toggle {
                display: flex;
            }
            .main-navigation-wrapper {
                position: fixed;
                top: 0;
                right: -100%;
                width: 300px;
                height: 100vh;
                background-color: #ffffff;
                box-shadow: -2px 0 10px rgba(0,0,0,0.1);
                flex-direction: column;
                justify-content: flex-start;
                align-items: flex-start;
                padding: 100px 30px 40px;
                transition: var(--transition-medium);
                z-index: 999;
            }
            .main-navigation-wrapper.active {
                right: 0;
            }
            .main-navigation ul {
                flex-direction: column;
                align-items: flex-start;
                gap: 25px;
                width: 100%;
            }
            .main-navigation a {
                font-size: 16px;
                display: block;
                width: 100%;
            }
            .header-cta-btn {
                margin-left: 0;
                margin-top: 30px;
                width: 100%;
                text-align: center;
            }
            /* Hamburger animation */
            .menu-toggle.active span:nth-child(1) {
                transform: translateY(9px) rotate(45deg);
                background-color: var(--color-primary);
            }
            .menu-toggle.active span:nth-child(2) {
                opacity: 0;
            }
            .menu-toggle.active span:nth-child(3) {
                transform: translateY(-9px) rotate(-45deg);
                background-color: var(--color-primary);
            }
        }

        /* Offset content below fixed header */
        .site-content-offset {
            margin-top: 90px;
        }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
            <?php
            $custom_logo_id = get_theme_mod( 'custom_logo' );
            if ( $custom_logo_id ) {
                $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
            } else {
                $default_logo = get_template_directory_uri() . '/assets/images/logo.jpeg';
                echo '<img src="' . esc_url( $default_logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" onerror="this.style.display=\'none\'; this.nextElementSibling.style.marginLeft=\'0\';">';
                echo '<span class="logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
            }
            ?>
        </a>

        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" id="mobile-menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="main-navigation-wrapper" id="navigation-wrapper">
            <nav id="site-navigation" class="main-navigation">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'menu-1',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => 'wp_page_menu',
                        'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    )
                );
                ?>
            </nav>
            <?php
            $devis_page_id = get_option( 'is_page_devis_id' );
            $devis_url = $devis_page_id ? get_permalink( $devis_page_id ) : home_url( '/demander-un-devis/' );
            ?>
            <a href="<?php echo esc_url( $devis_url ); ?>" class="btn btn-primary header-cta-btn">DEMANDER UN DEVIS</a>
        </div>
    </div>
</header>

<div class="site-content-offset"></div>
