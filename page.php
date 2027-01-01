<?php 
/**
 * Standardmall för webbplatsens undersidor.
 * 
 * @package Nordvik_IT
 */

get_header();
?>

<main class = "container section-padding">

    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <article <?php post_class(); ?>>

            <h1><?php the_title(); ?></h1>

            <?php the_content(); ?>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>