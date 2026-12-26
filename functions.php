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