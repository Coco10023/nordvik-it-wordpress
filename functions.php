<?php
/**  
 * Funktioner för temat Nordvik IT.
*
* @package Nordvik_IT
*/

/** 
 * Laddar temats CSS filer
*/

function nordvik_it_enqueue_styles() {
    wp_enqueue_style( 'nordvik-it-theme', get_stylesheet_uri() );

    wp_enqueue_style(
        'nordvik-it-style',
        get_template_directory_uri() . '/css/style.css',
        array( 'nordvik-it-theme' )
    );
}

add_action( 'wp_enqueue_scripts', 'nordvik_it_enqueue_styles' );


/**
 * Registrerar temats grundläggande funktionalitet. 
 */
function nordvik_it_setup() {
    // Låter WordPress hantera sidtitlar.
    add_theme_support( 'title-tag' );


    // Aktiverar utvalda bilder för bland annat nyheter. 
    add_theme_support( 'post-thumbnails' );

    // Registrerar webbplatsens huvudmeny. 
    register_nav_menus(
        array(
            'primary' => 'Huvudmeny',
        )
    );

    // Aktiverar utdrag för undersidor.
    add_post_type_support( 'page', 'excerpt' );
}

add_action( 'after_setup_theme', 'nordvik_it_setup' );