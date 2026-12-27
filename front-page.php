<?php 
/**
 * Mall för webbplatsens startsida.
 * 
 * @package Nordvik_IT
 */

get_header();
?>

<main>
    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>