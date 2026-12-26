<?php
/**
 * Temats huvudmall.
 * 
 * @package Nordvik_IT
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <h1>Välkommen till Nordvik IT</h1>
    <p>Vårt egenutvecklade WordPress-tema fungerar!</p>

    <?php wp_footer(); ?>
</body>
</html>