<?php 
/**
 * Temats sidhuvud och navigation.
 * @package Nordvik_IT
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

    <head>
        <meta charset = "<?php bloginfo( 'charset' ); ?>">
        <meta name = "viewport" content = "width = device-width, initial-scale = 1.0">

        <?php if (! has_site_icon() ) : ?>
            <link rel = "icon" type = "image/svg+xml"
                href = "<?php echo esc_url ( get_template_directory_uri() . '/images/favicon.svg' ); ?>">
                <?php endif; ?>

                <?php wp_head(); ?>
    </head>

    <body <?php body_class();  ?>>
        <?php wp_body_open(); ?>

        <!-- Sidhuvud och navigation -->
        <header>
            <div class = "container header-content">

                <a href = "<?php echo esc_url( home_url( '/' ) ); ?>" class = "logo">
                    <img src = "<?php esc_url(get_template_directory_uri() . '/images/logo.svg' ); ?>"
                    alt = "<?php echo esc_attr(get_bloginfo( 'name' ) ); ?>">
                </a>

                <nav class = "main-nav" aria-label="Huvudmeny">
                    <?php 
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'fallback_cb'   => false,
                        )
                    ); 
                    ?>
                </nav>

            </div>
        </header>

    </body>

</html>